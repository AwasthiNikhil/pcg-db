<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// S (83) becomes the dash-down key, so place-wall-below moves to Q (81).
// Also adds the dash keys to saved bindings that predate them.
return new class extends Migration
{
    public function up(): void
    {
        $this->remap(function (array $b) {
            if (($b['place_wall_below'] ?? null) === 83) {
                $b['place_wall_below'] = 81;
            }
            return $b + ['dash' => 16, 'dash_down' => 83];
        });
    }

    public function down(): void
    {
        $this->remap(function (array $b) {
            if (($b['place_wall_below'] ?? null) === 81) {
                $b['place_wall_below'] = 83;
            }
            unset($b['dash'], $b['dash_down']);
            return $b;
        });
    }

    private function remap(callable $change): void
    {
        DB::table('user_settings')->orderBy('id')->each(function ($row) use ($change) {
            $bindings = json_decode($row->keyboard_bindings ?? '', true);
            if (!is_array($bindings)) {
                return;
            }
            DB::table('user_settings')->where('id', $row->id)
                ->update(['keyboard_bindings' => json_encode($change($bindings))]);
        });
    }
};
