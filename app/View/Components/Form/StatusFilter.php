<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StatusFilter extends Component
{
    public string $filterName;
    public ?string $selectedStatus;
    public array $statuses;
    public ?string $className;

    /**
     * Create a new component instance.
     */
    public function __construct(string $filterName, ?string $selectedStatus, array $statuses, ?string $className = null)
    {
        $this->filterName = $filterName;
        $this->selectedStatus = $selectedStatus;
        $this->statuses = $statuses;
        $this->className = $className;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.status-filter');
    }
}
