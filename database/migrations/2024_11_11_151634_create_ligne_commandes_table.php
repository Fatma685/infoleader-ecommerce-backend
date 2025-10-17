<?php

use App\Models\Article;
use App\Models\Commande;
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
        Schema::create('ligne_commandes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('articleID');
            $table->foreign('articleID')
                ->references('id')
                ->on('articles')
                ->onDelete('restrict');
            $table->unsignedBigInteger('commandeID');
            $table->foreign('commandeID')
                ->references('id')
                ->on('commandes')
                ->onDelete('restrict');
            $table->double('prix');
            $table->tinyInteger('qty');
            $table->double('total');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ligne_commandes');
    }
};
