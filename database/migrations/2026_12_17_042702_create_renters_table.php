<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('renters', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('phone', 25);
            $table->enum('identity_type', ['KTP', 'SIM A', 'SIM C', 'KTM'])->default('KTP');
            $table->string('identity_number', 50);
            $table->string('address', 255);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('renters');
    }
};