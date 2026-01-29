<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Crea la taula de tasques amb els seus camps
     */
    public function up(): void
    {
        // Creem la taula 'tasks' per emmagatzemar les tasques dels usuaris
        Schema::create('tasks', function (Blueprint $table) {
            // Identificador únic de la tasca
            $table->id();

            // Títol de la tasca (text curt)
            $table->string('title');

            // Descripció de la tasca (text llarg)
            $table->text('description');

            // Estat de la tasca: completada (true) o pendent (false)
            $table->boolean('completed')->default(false);

            // Clau estrangera que vincula la tasca a un usuari
            // Si s'elimina l'usuari, es borra la tasca en cascada
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Campos de timestamp: created_at i updated_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     * Elimina la taula de tasques
     */
    public function down(): void
    {
        // Esborrem la taula 'tasks' si existeix (per fer rollback de la migració)
        Schema::dropIfExists('tasks');
    }
};
