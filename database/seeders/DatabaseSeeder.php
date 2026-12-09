<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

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

        Schema::disableForeignKeyConstraints();

        Product::create([
            'name' => 'Faucon Millenium',
            'description' => 'Set collector',
            'price' => 169.99,
            'theme_id' => 1,
            'category_id' => 1,
            'nb_pieces' => 1351,
            'nb_figurines' => 4,
            'lego_reference' => '75257',
            'weight' => 1.8,
            'pictures' => ['faucon1.jpg', 'faucon2.jpg'],
            'state' => 'neuf',
            'stock' => 10,
        ]);

        Product::create([
            'name' => 'Camion de pompiers',
            'description' => 'Camion avec échelle',
            'price' => 29.99,
            'theme_id' => 2,
            'category_id' => 2,
            'nb_pieces' => 234,
            'nb_figurines' => 2,
            'lego_reference' => '60374',
            'weight' => 0.5,
            'pictures' => ['pompiers1.jpg'],
            'state' => 'neuf',
            'stock' => 25,
        ]);

        Product::create([
            'name' => 'X-Wing Starfighter',
            'description' => 'Boîte ouverte, pièces complètes',
            'price' => 89.50,
            'theme_id' => 1,
            'category_id' => 1,
            'nb_pieces' => 731,
            'nb_figurines' => 1,
            'lego_reference' => '75355',
            'weight' => 0.9,
            'pictures' => [],
            'state' => 'occasion',
            'stock' => 3,
        ]);

        Schema::enableForeignKeyConstraints();
    }
}
