<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DateFilter extends Component
{
    public ?string $fromDate;
    public ?string $toDate;
    public ?string $className;

    /**
     * Create a new component instance.
     */
    public function __construct(?string $fromDate = null, ?string $toDate = null, ?string $className = null)
    {
        $this->fromDate = $fromDate;
        $this->toDate = $toDate;
        $this->className = $className;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.date-filter');
    }
}
