<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('reservations')->delete();
        DB::table('fields')->delete();

        Schema::table('fields', function (Blueprint $table) {
            $table->dropColumn(['location', 'description']);
            $table->text('facilities')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('fields', function (Blueprint $table) {
            $table->dropColumn('facilities');
            $table->string('location', 255);
            $table->text('description')->nullable();
        });
    }
};
