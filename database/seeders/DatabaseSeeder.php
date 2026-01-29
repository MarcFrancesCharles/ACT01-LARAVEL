<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Task;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Sembrem dades a la base de dades
     * Crea usuaris fictícis amb tasques associades
     */
    public function run(): void
    {
        // Creem 5 usuaris amb la factory
        // Cada usuari tindrà 2 tasques associades mitjançant la relació 'has'
        User::factory(5)
            ->has(Task::factory()->count(2)) // Crea 2 tasques per a cada usuari
            ->create();
    }
}
