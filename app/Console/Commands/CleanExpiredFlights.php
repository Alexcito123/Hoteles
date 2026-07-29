<?php

namespace App\Console\Commands;

use App\Models\Flight;
use Illuminate\Console\Command;

class CleanExpiredFlights extends Command
{
    protected $signature = 'flights:clean-expired';

    protected $description = 'Elimina vuelos cuya fecha de salida ya pasó';

    public function handle()
    {
        $deleted = Flight::whereDate('departure_date', '<', now())->delete();

        $this->info("Vuelos eliminados: {$deleted}");
    }
}
