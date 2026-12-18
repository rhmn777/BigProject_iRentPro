<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('iphone_models', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('storage', 30);
            $table->unsignedBigInteger('daily_price');
            $table->unsignedBigInteger('deposit')->default(0);
            $table->string('accessories', 255);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iphone_models');
    }
};