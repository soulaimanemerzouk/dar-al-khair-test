<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */public function up()
{
    Schema::create('demandes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained();
        $table->integer('revenu');
        $table->integer('nb_personnes');
        $table->string('urgence');
        $table->integer('score')->nullable();
        $table->string('statut')->default('en attente');
        $table->timestamps();
    });
}

    public function down(){
        Schema::dropIfExists('demandes');
    }
};