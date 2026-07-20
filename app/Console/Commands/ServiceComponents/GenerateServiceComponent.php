<?php

namespace App\Console\Commands\ServiceComponents;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class GenerateServiceComponent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:service-component {name} --path {path}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $path = $this->argument('path');

        $model = explode('/', $name)[1];

        Artisan::call("make:model " . $model . " -m");
        Artisan::call("make:factory " . $model . "Factory");
        Artisan::call("make:interface " . 'Repositories/' . $name . 'Repository');
        Artisan::call("make:repository $name " . $path);
        Artisan::call("make:interface " . 'Services/' . $name . 'Service');
        Artisan::call("make:service $name");
        // Artisan::call("make:service-provider " . $name . 'Repository Repositories ' . $path);
        // Artisan::call("make:service-provider " . $name . 'Service Services ' . $path);
        Artisan::call("make:web-controller " . $model . "Controller " . $model);
        Artisan::call("make:crud-view " . $name);
    }
}
