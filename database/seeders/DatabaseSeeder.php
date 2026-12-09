<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Comptes de dev (mot de passe : "password").
     * Un admin ne peut pas être créé via l'API, seulement ici.
     */
    public function run(): void
    {
        User::factory()->admin()->create(['email' => 'admin@brickplus.test']);
        User::factory()->create(['email' => 'client@brickplus.test']);
    }
}
