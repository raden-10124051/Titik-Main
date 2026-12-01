<?php

namespace App\Http\Controllers;

use App\Models\Field;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(): View
    {
        $this->syncStatuses();

        $query = Reservation::with(['user', 'field.category'])->latest();

        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->id());
        }

        $reservations = $query->get();

        return view('reservations.index', compact('reservations'));
    }

    public function create(): View
    {
        $fields = Field::where('status', 'available')
            ->with('category')
            ->orderBy('name')
            ->get();

        return view('reservations.create', compact('fields'));
    }

    public function schedule(Request $request)
    {
        $validated = $request->validate([
            'field_id' => ['required', 'exists:fields,id'],
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $this->syncStatuses();

        $reservations = Reservation::where('field_id', $validated['field_id'])
            ->whereDate('reservation_date', $validated['reservation_date'])
            ->whereIn('status', ['pending', 'active'])
            ->get([
                'start_time',
                'end_time',
                'status',
                'payment_expires_at',
            ]);

        $slots = [];

        for ($hour = 6; $hour < 24; $hour++) {
            $slotStart = $hour * 60;
            $slotEnd = ($hour + 1) * 60;

            $isBooked = $reservations->contains(function ($reservation) use ($slotStart, $slotEnd) {
                if (
                    $reservation->status === 'pending' &&
                    (
                        !$reservation->payment_expires_at ||
                        $reservation->payment_expires_at->isPast()
                    )
                ) {
                    return false;
                }

                $start = $this->timeToMinutes($reservation->start_time);
                $end = $this->endTimeToMinutes($reservation->end_time);

                return $slotStart < $end && $slotEnd > $start;
            });

            $slots[] = [
                'start' => sprintf('%02d:00', $hour),
                'end' => $hour === 23
                    ? '00:00'
                    : sprintf('%02d:00', $hour + 1),
                'status' => $isBooked ? 'active' : 'available',
            ];
        }

        return response()->json($slots);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'field_id' => ['required', 'exists:fields,id'],
            'customer_name' => ['required', 'string', 'max:150'],
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'payment_method' => [
                'required',
                Rule::in(['qris', 'virtual_account']),
            ],
        ]);

        $duration = $this->validateSchedule(
            $validated['reservation_date'],
            $validated['start_time'],
            $validated['end_time']
        );

        $reservation = DB::transaction(function () use ($validated, $duration) {
            $field = Field::whereKey($validated['field_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($field->status !== 'available') {
                throw ValidationException::withMessages([
                    'field_id' => 'Lapangan sedang tidak tersedia.',
                ]);
            }

            $this->ensureNoConflict(
                $field->id,
                $validated['reservation_date'],
                $validated['start_time'],
                $validated['end_time']
            );

            return Reservation::create([
                'user_id' => auth()->id(),
                'field_id' => $field->id,
                'customer_name' => $validated['customer_name'],
                'reservation_date' => $validated['reservation_date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'total_price' => $field->price_per_hour * $duration,
                'status' => 'pending',
                'payment_method' => $validated['payment_method'],
                'payment_expires_at' => now()->addSeconds(90),
            ]);
        });

        return redirect()
            ->route('reservations.payment', $reservation)
            ->with('success', 'Reservasi berhasil dibuat. Silakan selesaikan pembayaran.');
    }

    public function payment(Reservation $reservation): View|RedirectResponse
    {
        $this->authorizeReservation($reservation);

        $this->syncStatuses();

        $reservation->refresh();

        if ($reservation->status !== 'pending') {
            return redirect()
                ->route('reservations.index')
                ->with('error', 'Reservasi ini tidak lagi menunggu pembayaran.');
        }

        return view('reservations.payment', compact('reservation'));
    }

    public function paySuccess(Reservation $reservation): RedirectResponse
    {
        $this->authorizeReservation($reservation);

        $this->syncStatuses();

        DB::transaction(function () use ($reservation) {
            $reservation = Reservation::whereKey($reservation->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $reservation->status !== 'pending' ||
                !$reservation->payment_expires_at ||
                $reservation->payment_expires_at->isPast()
            ) {
                throw ValidationException::withMessages([
                    'payment' => 'Waktu pembayaran telah berakhir atau reservasi tidak aktif.',
                ]);
            }

            $reservation->update([
                'status' => 'active',
                'paid_at' => now(),
            ]);
        });

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Pembayaran berhasil. Reservasi sekarang aktif.');
    }

    public function payFailed(Reservation $reservation): RedirectResponse
    {
        $this->authorizeReservation($reservation);

        $this->syncStatuses();

        $result = DB::transaction(function () use ($reservation) {
            $reservation = Reservation::whereKey($reservation->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $reservation->status !== 'pending' ||
                !$reservation->payment_expires_at ||
                $reservation->payment_expires_at->isPast()
            ) {
                return false;
            }

            $reservation->update([
                'status' => 'cancelled',
            ]);

            return true;
        });

        if (!$result) {
            return redirect()
                ->route('reservations.index')
                ->with('error', 'Pembayaran sudah berakhir atau reservasi tidak lagi menunggu pembayaran.');
        }

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Pembayaran gagal. Reservasi dibatalkan.');
    }

    public function cancel(Reservation $reservation): RedirectResponse
    {
        $this->authorizeReservation($reservation);

        $this->syncStatuses();

        $result = DB::transaction(function () use ($reservation) {
            $reservation = Reservation::whereKey($reservation->id)
                ->lockForUpdate()
                ->firstOrFail();

            $start = $this->reservationDateTime(
                $reservation->reservation_date->format('Y-m-d'),
                $reservation->start_time
            );

            if ($start->isPast()) {
                return 'started';
            }

            if (!in_array($reservation->status, ['pending', 'active'])) {
                return 'invalid';
            }

            $reservation->update([
                'status' => 'cancelled',
            ]);

            return 'cancelled';
        });

        if ($result === 'started') {
            return back()->with(
                'error',
                'Reservasi yang sudah dimulai tidak dapat dibatalkan.'
            );
        }

        if ($result === 'invalid') {
            return back()->with(
                'error',
                'Reservasi ini tidak dapat dibatalkan.'
            );
        }

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Reservasi berhasil dibatalkan.');
    }

    public function edit(Reservation $reservation): View
    {
        $fields = Field::with('category')
            ->orderBy('name')
            ->get();

        return view('reservations.edit', compact('reservation', 'fields'));
    }

    public function update(Request $request, Reservation $reservation): RedirectResponse
    {
        $validated = $request->validate([
            'field_id' => ['required', 'exists:fields,id'],
            'customer_name' => ['required', 'string', 'max:150'],
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'status' => [
                'required',
                Rule::in(['pending', 'active', 'cancelled', 'completed']),
            ],
        ]);

        $duration = $this->validateSchedule(
            $validated['reservation_date'],
            $validated['start_time'],
            $validated['end_time']
        );

        DB::transaction(function () use ($validated, $duration, $reservation) {
            $field = Field::whereKey($validated['field_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($field->status !== 'available') {
                throw ValidationException::withMessages([
                    'field_id' => 'Lapangan sedang tidak tersedia.',
                ]);
            }

            $currentReservation = Reservation::whereKey($reservation->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($validated['status'], ['pending', 'active'])) {
                $this->ensureNoConflict(
                    $field->id,
                    $validated['reservation_date'],
                    $validated['start_time'],
                    $validated['end_time'],
                    $currentReservation->id
                );
            }

            $data = [
                'field_id' => $field->id,
                'customer_name' => $validated['customer_name'],
                'reservation_date' => $validated['reservation_date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'total_price' => $field->price_per_hour * $duration,
                'status' => $validated['status'],
            ];

            if ($validated['status'] === 'pending') {
                $data['payment_expires_at'] = now()->addSeconds(90);
                $data['paid_at'] = null;
            } elseif ($validated['status'] === 'active') {
                $data['payment_expires_at'] = null;

                if (!$currentReservation->paid_at) {
                    $data['paid_at'] = now();
                }
            } else {
                $data['payment_expires_at'] = null;
            }

            $currentReservation->update($data);
        });

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Reservasi berhasil diperbarui.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reservation->delete();

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Reservasi berhasil dihapus.');
    }

    private function validateSchedule(
        string $date,
        string $startTime,
        string $endTime
    ): int {
        [$startHour, $startMinute] = array_map('intval', explode(':', $startTime));
        [$endHour, $endMinute] = array_map('intval', explode(':', $endTime));

        $start = ($startHour * 60) + $startMinute;
        $end = ($endHour * 60) + $endMinute;

        if ($start < 360 || $start > 1380 || $startMinute !== 0) {
            throw ValidationException::withMessages([
                'start_time' => 'Jam mulai harus berada pada interval satu jam antara 06.00 sampai 23.00.',
            ]);
        }

        if ($endTime === '00:00') {
            $end = 1440;
        }

        if (
            $end <= $start ||
            ($end - $start) % 60 !== 0 ||
            $end > 1440
        ) {
            throw ValidationException::withMessages([
                'end_time' => 'Jam selesai harus setelah jam mulai, dalam durasi kelipatan satu jam, dan maksimal pukul 24.00.',
            ]);
        }

        $startDateTime = Carbon::parse($date)
            ->startOfDay()
            ->addMinutes($start);

        $endDateTime = Carbon::parse($date)
            ->startOfDay()
            ->addMinutes($end);

        if ($startDateTime->isPast()) {
            throw ValidationException::withMessages([
                'start_time' => 'Jam mulai harus berada di masa depan.',
            ]);
        }

        if ($endDateTime->isPast()) {
            throw ValidationException::withMessages([
                'end_time' => 'Waktu selesai harus berada di masa depan.',
            ]);
        }

        return (int) (($end - $start) / 60);
    }

    private function ensureNoConflict(
        int $fieldId,
        string $date,
        string $startTime,
        string $endTime,
        ?int $exceptId = null
    ): void {
        $start = $this->timeToMinutes($startTime);
        $end = $this->endTimeToMinutes($endTime);

        $reservations = Reservation::where('field_id', $fieldId)
            ->whereDate('reservation_date', $date)
            ->whereIn('status', ['pending', 'active'])
            ->when(
                $exceptId,
                fn ($query) => $query->where('id', '!=', $exceptId)
            )
            ->get();

        foreach ($reservations as $existing) {
            if (
                $existing->status === 'pending' &&
                (
                    !$existing->payment_expires_at ||
                    $existing->payment_expires_at->isPast()
                )
            ) {
                continue;
            }

            $existingStart = $this->timeToMinutes($existing->start_time);
            $existingEnd = $this->endTimeToMinutes($existing->end_time);

            if ($start < $existingEnd && $end > $existingStart) {
                throw ValidationException::withMessages([
                    'start_time' => 'Jadwal lapangan sudah dipesan pada waktu tersebut.',
                ]);
            }
        }
    }

    private function timeToMinutes(string $time): int
    {
        [$hour, $minute] = array_map(
            'intval',
            explode(':', substr($time, 0, 5))
        );

        return ($hour * 60) + $minute;
    }

    private function endTimeToMinutes(string $time): int
    {
        if (substr($time, 0, 5) === '00:00') {
            return 1440;
        }

        return $this->timeToMinutes($time);
    }

    private function reservationDateTime(string $date, string $time): Carbon
    {
        $minutes = $this->endTimeToMinutes($time);

        return Carbon::parse($date)
            ->startOfDay()
            ->addMinutes($minutes);
    }

    private function authorizeReservation(Reservation $reservation): void
    {
        if (
            auth()->user()->role !== 'admin' &&
            $reservation->user_id !== auth()->id()
        ) {
            abort(403);
        }
    }

    private function syncStatuses(): void
    {
        Reservation::where('status', 'pending')
            ->where(function ($query) {
                $query->whereNull('payment_expires_at')
                    ->orWhere('payment_expires_at', '<=', now());
            })
            ->update([
                'status' => 'cancelled',
            ]);

        $activeReservations = Reservation::where('status', 'active')->get();

        foreach ($activeReservations as $reservation) {
            $end = $this->reservationDateTime(
                $reservation->reservation_date->format('Y-m-d'),
                $reservation->end_time
            );

            if ($end->isPast()) {
                $reservation->update([
                    'status' => 'completed',
                ]);
            }
        }
    }
}
