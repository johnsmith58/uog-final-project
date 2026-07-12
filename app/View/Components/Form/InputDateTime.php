<?php

namespace App\View\Components\Form;

use Carbon\Carbon;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use DateTime;
use Illuminate\Support\Facades\Date;

class InputDateTime extends Component
{
    public string $inputTitle;
    public string $inputName;
    public ?string $className;
    public ?string $format;
    public ?string $inputValue;
    public ?string $minDateTime;
    public ?string $maxDateTime;
    /**
     * Create a new component instance.
     */
    public function __construct(
        string $inputTitle,
        string $inputName,
        ?string $className = null,
        ?string $format = null,
        ?string $inputValue = null,
        ?string $minDateTime = null,
        ?string $maxDateTime = null
    )
    {
        $this->inputTitle = $inputTitle;
        $this->inputName = $inputName;
        $this->className = $className;
        $this->format = $format ?? "Y/m/d H:i";
        $this->inputValue = $inputValue ?? Carbon::now();
        $this->minDateTime = $minDateTime ?? Carbon::now();
        $this->maxDateTime = $maxDateTime ?? Carbon::now()->addYear(10);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.input-date-time');
    }
}
