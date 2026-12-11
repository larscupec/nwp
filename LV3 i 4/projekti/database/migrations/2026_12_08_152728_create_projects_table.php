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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            // Korisnik kojem projekt pripada
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Osnovni podaci o projektu
            $table->string('name');
            $table->text('description')->nullable();

            // Cijena projekta
            $table->decimal('price', 12, 2)->default(0);

            // Obavljeni poslovi
            $table->text('completed_tasks')->nullable();

            // Datumi projekta
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
