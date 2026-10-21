<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Item::insert([
            [
                'name' => 'Speed Boost',
                'type' => 'powerup',
                'description' => 'Temporarily increases movement speed.',
                'price' => 50,
                'tint' => null,
                'rarity' => 30,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Wall',
                'type' => 'item',
                'description' => 'Use ingame to place walls. Make or block ways, up to you.',
                'price' => 40,
                'tint' => null,
                'rarity' => 50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bomb',
                'type' => 'item',
                'description' => 'Use ingame to destroy walls or enemies.',
                'price' => 40,
                'tint' => null,
                'rarity' => 50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Golden Skin',
                'type' => 'skin',
                'description' => 'Shiny gold outfit for your character.',
                'price' => 500,
                'tint' => '#f5c542',
                'rarity' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            ['name' => 'Frost Skin', 'type' => 'skin', 'description' => 'Cold blue, for players who keep their cool.', 'price' => 300, 'tint' => '#8fd8ff', 'rarity' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Ember Skin', 'type' => 'skin', 'description' => 'Burnt orange that glows mid-dash.', 'price' => 300, 'tint' => '#ff8a5c', 'rarity' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Shadow Skin', 'type' => 'skin', 'description' => 'Nearly as dark as the walls you break.', 'price' => 400, 'tint' => '#6b6b78', 'rarity' => 10, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
