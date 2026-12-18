<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->string('rental_code', 30)->unique();
            $table->foreignId('renter_id')
                  ->constrained('renters')
                  ->restrictOnDelete();
            $table->foreignId('iphone_unit_id')
                  ->constrained('iphone_units')
                  ->restrictOnDelete();
            $table->date('start_date');
            $table->date('due_date');
            $table->unsignedInteger('rental_days')->default(1);
            $table->unsignedBigInteger('daily_rate_snapshot');
            $table->unsignedBigInteger('total_amount');
            $table->unsignedBigInteger('late_fee')->default(0);
            $table->enum('status', ['sedang_disewa', 'terlambat', 'selesai'])->default('sedang_disewa');
            $table->string('notes', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};