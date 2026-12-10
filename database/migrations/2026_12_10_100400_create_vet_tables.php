<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vet_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('clinic_name');
            $table->string('city');
            $table->string('address')->nullable();
            $table->string('phone', 32)->nullable();
            $table->string('opening_hours')->nullable();
            $table->text('bio')->nullable();
            $table->string('species_treated')->nullable();
            $table->timestamps();
        });

        Schema::create('vet_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vet_profile_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('description')->nullable();
            $table->unsignedInteger('price');
            $table->unsignedSmallInteger('duration_minutes')->default(30);
            $table->timestamps();
        });

        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vet_service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('pet_name');
            $table->string('pet_species');
            $table->date('preferred_date');
            $table->string('preferred_time', 16);
            $table->text('notes')->nullable();
            $table->string('status', 12)->default('pending')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('vet_services');
        Schema::dropIfExists('vet_profiles');
    }
};
