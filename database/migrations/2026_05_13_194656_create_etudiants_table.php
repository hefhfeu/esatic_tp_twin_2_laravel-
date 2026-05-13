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
        Schema::create('etudiants', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 45);
            $table->string('prenoms', 45);
            $table->enum('sexe', ['M', 'F'])->nullable();
            $table->string('email', 45)->unique();
            $table->string('contact', 20)->nullable();
            $table->string('quartier', 45)->nullable();
            $table->longText('presentation')->nullable();
            $table->string('photo', 100)->nullable();
            $table->foreignId('filiere_id')
                ->nullable()
                ->constrained('filieres')
                ->nullOnDelete();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etudiants');
    }
};
