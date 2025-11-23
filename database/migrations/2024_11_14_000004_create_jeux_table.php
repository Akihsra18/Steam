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
        Schema::create('jeux', function (Blueprint $table) {
            $table->id();

            $table->foreignId('genre_id')->constrained('genres');
            $table->foreignId('created_by')->constrained('usagers');

            $table->string('nom', 100);
            $table->string('developpeur', 100);
            $table->string('photo', 2048);
            $table->string('showPhoto1', 2048);
            $table->string('showPhoto2', 2048);
            $table->string('showPhoto3', 2048);
            $table->string('showVideo', 2048);
            $table->string('description', 2048);
            $table->double('joueursSimultaneParM');
            $table->integer('rating');
            $table->double('size');
            $table->date('dateDeSortie')->format('Y-m-d');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jeux');
    }
};
