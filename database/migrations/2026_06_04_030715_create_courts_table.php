<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // database/migrations/xxxx_create_courts_table.php
        Schema::create('courts', function (Blueprint $table) {
            $table->id();
            $table->string('name');              // e.g. "Court A", "Court B"
            $table->string('type')->default('indoor'); // indoor / outdoor
            $table->decimal('rate_per_hour', 8, 2);
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('court');
    }
};
