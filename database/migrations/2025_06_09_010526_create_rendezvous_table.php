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
    // Table déjà existante, rien à faire ici
    // Schema::create('rendezvous', function (Blueprint $table) {
    //     $table->id();
    //     $table->string('titre');
    //     $table->date('date');
    //     $table->time('heure');
    //     $table->string('statut')->default('en attente');
    //     $table->text('description')->nullable();
    //     $table->unsignedBigInteger('utilisateur_id');
    //     $table->timestamps();
    // });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //Schema::dropIfExists('rendezvous');
    }
};
