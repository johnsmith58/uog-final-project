<?php

namespace App\View\Components\Table;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Sorting extends Component
{
    public ?bool $disableDateFilter;
    public ?array $dataListHeaders;
    public ?string $routeNameLink;

    /**
     * Create a new component instance.
     */
    public function __construct(?bool $disableDateFilter, ?array $dataListHeaders , ?string $routeNameLink)
    {
        $this->disableDateFilter = $disableDateFilter;
        $this->dataListHeaders = $dataListHeaders;
        $this->routeNameLink = $routeNameLink;
    }

    // ($dataListHeaders);
    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.table.sorting');
    }
}

