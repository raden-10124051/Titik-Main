<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class FieldController extends Controller
{
    
    public function index(): View
    {
        $fields = Field::with('category')->latest()->get();

        if (auth()->user()->role === 'admin') {
            return view('fields.index', compact('fields'));
        }

        return view('fields.player-index', compact('fields'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('fields.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:100'],
            'facilities' => ['nullable', 'string'],
            'price_per_hour' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['available', 'unavailable'])],
        ]);

        Field::create($validated);

        return redirect()->route('fields.index')
            ->with('success', 'Lapangan berhasil ditambahkan.');
    }

    public function edit(Field $field): View
    {
        $categories = Category::orderBy('name')->get();

        return view('fields.edit', compact('field', 'categories'));
    }

    public function update(Request $request, Field $field): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:100'],
            'facilities' => ['nullable', 'string'],
            'price_per_hour' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['available', 'unavailable'])],
        ]);

        $field->update($validated);

        return redirect()->route('fields.index')
            ->with('success', 'Lapangan berhasil diperbarui.');
    }

    public function destroy(Field $field): RedirectResponse
    {
        $field->delete();

        return redirect()->route('fields.index')
            ->with('success', 'Lapangan berhasil dihapus.');
    }
}
