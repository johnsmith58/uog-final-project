<?php

namespace App\Console\Commands\ServiceComponents;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Illuminate\Support\Pluralizer;
use Illuminate\Filesystem\Filesystem;

class StubController extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:web-controller {name} {model}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new web controller with a specified model';

    /**
     * Filesystem instance.
     *
     * @var Filesystem
     */
    protected $files;

    /**
     * Create a new command instance.
     *
     * @param Filesystem $files
     */
    public function __construct(Filesystem $files)
    {
        parent::__construct();

        $this->files = $files;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $path = $this->getSourceFilePath();

        $this->makeDirectory(dirname($path));

        $contents = $this->getSourceFile();

        if (!$this->files->exists($path)) {
            $this->files->put($path, $contents);
            $this->info("File : {$path} created");
        } else {
            $this->info("File : {$path} already exists");
        }
    }

    /**
     * Return the stub file path.
     *
     * @return string
     */
    public function getStubPath()
    {
        return base_path('stubs/web-controller.stub');
    }

    /**
     * Map the stub variables present in the stub to their value.
     *
     * @return array
     */
    public function getStubVariables()
    {
        $modelName = $this->argument('model');
        $modelNameCamelCase = Str::camel($modelName);
        $modelNamePlural = Str::plural(Str::snake($modelName, '-'));
        $modelNamePluralLowerCase = strtolower($modelNamePlural);

        return [
            'NAMESPACE' => 'App\\Http\\Controllers\\Admin',
            'CLASS_NAME' => $this->argument('name'),
            'MODEL_NAME' => $modelName,
            'MODEL_NAME_CAMEL_CASE' => $modelNameCamelCase,
            'MODEL_NAME_PLURAL' => $modelNamePlural,
            'MODEL_NAME_PLURAL_LOWER_CASE' => $modelNamePluralLowerCase,
        ];
    }

    /**
     * Get the stub path and the stub variables.
     *
     * @return string
     */
    public function getSourceFile()
    {
        return $this->getStubContents($this->getStubPath(), $this->getStubVariables());
    }

    /**
     * Replace the stub variables (key) with the desired value.
     *
     * @param string $stub
     * @param array $stubVariables
     * @return string
     */
    public function getStubContents($stub, $stubVariables = [])
    {
        $contents = file_get_contents($stub);

        foreach ($stubVariables as $search => $replace) {
            $contents = str_replace('{{' . $search . '}}', $replace, $contents);
        }

        return $contents;
    }

    /**
     * Get the full path of the generated class.
     *
     * @return string
     */
    public function getSourceFilePath()
    {
        $name = str_replace('\\', '/', $this->argument('name'));
        return base_path('app/Http/Controllers/Admin') . '/' . $name . '.php';
    }

    /**
     * Build the directory for the class if necessary.
     *
     * @param string $path
     * @return string
     */
    protected function makeDirectory($path)
    {
        if (!$this->files->isDirectory($path)) {
            $this->files->makeDirectory($path, 0777, true, true);
        }

        return $path;
    }
}
