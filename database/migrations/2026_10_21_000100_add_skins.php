<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Skins: a tint colour per skin item, and the skin each player has equipped.
return new class extends Migration
{
    private array $skins = [
        ['name' => 'Frost Skin', 'description' => 'Cold blue, for players who keep their cool.', 'price' => 300, 'tint' => '#8fd8ff'],
        ['name' => 'Ember Skin', 'description' => 'Burnt orange that glows mid-dash.', 'price' => 300, 'tint' => '#ff8a5c'],
        ['name' => 'Shadow Skin', 'description' => 'Nearly as dark as the walls you break.', 'price' => 400, 'tint' => '#6b6b78'],
    ];

    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->string('tint', 7)->nullable()->after('price');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('skin_item_id')->nullable()->after('avatar')->constrained('items')->nullOnDelete();
        });

        // Existing installs get the new skins here. A fresh install has no items
        // yet; ItemSeeder adds them after Wall and Bomb so their ids (2, 3) stay put.
        if (DB::table('items')->exists()) {
            DB::table('items')->where('type', 'skin')->where('name', 'Golden Skin')->update(['tint' => '#f5c542']);
            foreach ($this->skins as $skin) {
                DB::table('items')->insert($skin + ['type' => 'skin', 'created_at' => now(), 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        DB::table('items')->whereIn('name', array_column($this->skins, 'name'))->delete();
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('skin_item_id');
        });
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn('tint');
        });
    }
};
