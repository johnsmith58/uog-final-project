<?php

namespace App\Console\Commands;

use App\Http\Services\Plato\PlatoService;
use Illuminate\Console\Command;

class InitialPlatoDataPull extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:initial-plato-data-pull';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get all of the initial data from plato';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $platoService = new PlatoService();

        $platoService->getOnlineApptBookingList();

        $platoService->getAppointmentCodes();

        $platoService->getProviders(); //practitioner list, patient detault folders list

    }
}
