<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('iphone_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('iphone_model_id')
                  ->constrained('iphone_models')
                  ->restrictOnDelete();
            $table->string('unit_code', 30)->unique();
            $table->string('color', 50);
            $table->string('imei', 30)->unique();
            $table->unsignedTinyInteger('battery_health')->default(100);
            $table->enum('status', ['tersedia', 'disewa', 'perawatan'])->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iphone_units');
    }
};