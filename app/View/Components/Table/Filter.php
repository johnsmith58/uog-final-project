<?php

namespace App\View\Components\Table;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Filter extends Component
{
    public ?bool $disableDateFilter;
    public ?array $statuses;
    public ?bool $disableFilterStatus;
    /**
     * Create a new component instance.
     */
    public function __construct(?bool $disableDateFilter, ?array $statuses, ?bool $disableFilterStatus)
    {
        $this->disableDateFilter = $disableDateFilter;
        $this->statuses = $statuses;
        $this->disableFilterStatus = $disableFilterStatus;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.table.filter');
    }
}
