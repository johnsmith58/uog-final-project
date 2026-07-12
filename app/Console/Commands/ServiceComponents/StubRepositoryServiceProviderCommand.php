<?php

namespace App\Console\Commands\ServiceComponents;

use Illuminate\Console\Command;
use Illuminate\Support\Pluralizer;
use Illuminate\Filesystem\Filesystem;

class StubRepositoryServiceProviderCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:service-provider {name} {type} --path {path}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new service provider for binding a repository';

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
        return base_path('stubs/service-provider.stub');
    }

    /**
     * Map the stub variables present in the stub to their value.
     *
     * @return array
     */
    public function getStubVariables()
    {
        $type = $this->argument('type');
        $name = $this->argument('name');
        $namespace = $this->getNamespace($name);
        $className = $this->getClassName($name);
        $interfaceName = $className . 'Interface';
        $interfaceNamespace = 'App\\Http\\Interfaces\\' . $type . '\\' . str_replace('/', '\\', $name) . 'Interface';
        $repositoryNamespace = 'App\\Http\\' . $type . '\\' . str_replace('/', '\\', $name);
        $repositoryName = $className;

        return [
            'NAMESPACE' => $namespace,
            'CLASS_NAME' => $className,
            'INTERFACE_NAME' => $interfaceName,
            'INTERFACE_NAMESPACE' => $interfaceNamespace,
            'REPOSITORY_NAME' => $repositoryName,
            'REPOSITORY_NAMESPACE' => $repositoryNamespace,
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
            $contents = str_replace('$' . $search . '$', $replace, $contents);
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
        return base_path('app/Providers/') . $this->argument('path') . '/' . 'Bind' . $this->getClassName($name) . 'ServiceProvider.php';
    }

    /**
     * Extract the class name from the name argument.
     *
     * @param string $name
     * @return string
     */
    public function getClassName($name)
    {
        return ucwords(Pluralizer::singular(class_basename($name)));
    }

    /**
     * Extract the namespace from the name argument.
     *
     * @param string $name
     * @return string
     */
    public function getNamespace($name)
    {
        $name = str_replace('/', '\\', $name);
        $namespace = 'App\\Providers';

        // Check if name contains subdirectories
        // $subNamespace = trim(implode('\\', array_slice(explode('\\', $name), 0, -1)), '\\');
        // if (!empty($subNamespace)) {
        //     $namespace .= '\\' . $subNamespace;
        // }

        $namespace .= '\\' . $this->argument("path");

        return rtrim($namespace, '\\');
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
