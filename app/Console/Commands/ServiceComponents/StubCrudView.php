<?php

namespace App\Console\Commands\ServiceComponents;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

class StubCrudView extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:crud-view {path}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create CRUD views (create, edit, form, index, show)';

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
        $views = ['create', 'edit', 'form', 'index', 'show'];

        foreach ($views as $view) {
            $path = $this->getSourceFilePath($view);
            $this->makeDirectory(dirname($path));

            $contents = $this->getSourceFile($view);

            if (!$this->files->exists($path)) {
                $this->files->put($path, $contents);
                $this->info("File : {$path} created");
            } else {
                $this->info("File : {$path} already exists");
            }
        }
    }

    /**
     * Return the stub file path.
     *
     * @return string
     */
    public function getStubPath($view)
    {
        return base_path("stubs/views/{$view}.stub");
    }

    /**
     * Map the stub variables present in the stub to their value.
     *
     * @return array
     */
    public function getStubVariables()
    {
        $pathParts = explode('/', $this->argument('path'));
        $name = array_pop($pathParts);
        $pluralName = Str::plural($name);
        $kebabPluralName = Str::kebab($pluralName);
        $path = implode('/', array_map('strtolower', $pathParts));

        return [
            'NAMESPACE' => implode('/', $pathParts),
            'NAME' => $name,
            'LOWER_NAME' => strtolower($name),
            'PLURAL_NAME' => $pluralName,
            'LOWER_PLURAL_NAME' => strtolower($pluralName),
            'KEBAB_PLURAL_NAME' => $kebabPluralName,
        ];
    }

    /**
     * Get the stub path and the stub variables.
     *
     * @return string
     */
    public function getSourceFile($view)
    {
        return $this->getStubContents($this->getStubPath($view), $this->getStubVariables());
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
     * Get the full path of the generated file.
     *
     * @return string
     */
    public function getSourceFilePath($view)
    {
        $pathParts = explode('/', $this->argument('path'));
        $name = array_pop($pathParts);
        $pluralName = Str::plural($name);
        $kebabPluralName = Str::kebab($pluralName);
        $path = implode('/', array_map('strtolower', $pathParts));
        return base_path("resources/views/{$path}/{$kebabPluralName}/{$view}.blade.php");
    }

    /**
     * Build the directory for the file if necessary.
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
