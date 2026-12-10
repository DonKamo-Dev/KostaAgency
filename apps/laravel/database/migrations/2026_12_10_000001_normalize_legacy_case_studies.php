<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            DB::table('case_studies')->where('categoria', 'social')->update(['categoria' => 'films']);

            $legacyOrder = [
                'Compulago' => 1,
                'Classy Cartagena' => 2,
                'Auto Clean Bridge' => 3,
                'Lux by LS' => 4,
                'CESD Plataform' => 5,
                'HB Mantenimiento' => 6,
                'Hi Custom Blinds' => 7,
                'SIT Plataform' => 8,
                'Cartagena English Speaking Dentist' => 9,
            ];

            foreach ($legacyOrder as $title => $position) {
                DB::table('case_studies')
                    ->where('titulo', 'like', "%{$title}%")
                    ->where('orden', '!=', $position)
                    ->update(['orden' => $position]);
            }
        });
    }

    public function down(): void
    {
        // The original category and order cannot be recovered from the normalized values.
    }
};
