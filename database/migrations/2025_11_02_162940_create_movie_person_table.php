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
        Schema::create('movie_person', function (Blueprint $table) {
            $table->id();

            $table->foreignId('movie_id')->constrained()->onDelete('cascade');

            $table->foreignId('person_id')->constrained('people')->onDelete('cascade');

            $table->enum('role', ['director', 'screenwriter', 'actor', 'composer']);

            $table->timestamps();

            $table->unique(['movie_id', 'person_id', 'role']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movie_person');
    }
};
