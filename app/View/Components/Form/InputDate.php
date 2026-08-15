<?php

namespace App\View\Components\Form;

use Closure;
use DateTime;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class InputDate extends Component
{
    public ?string $inputTitle;

    public string $inputName;

    public ?string $className;

    public ?string $format;

    public string $phpFormat;

    public ?string $minYear;

    public ?string $maxNextYear;

    public bool $allowFuture;

    public ?DateTime $inputValue;

    public ?bool $isRequired;

    /**
     * Create a new component instance.
     */
    public function __construct(
        ?string $inputTitle = null,
        string $inputName,
        ?string $minYear = null,
        ?string $className = null,
        ?string $maxNextYear = null,
        ?string $format = null,
        ?DateTime $inputValue = null,
        ?bool $isRequired = true,
        bool $allowFuture = false
    ) {
        $this->inputTitle = $inputTitle;
        $this->inputName = $inputName;
        $this->className = $className;
        $this->minYear = $minYear;
        $this->maxNextYear = $maxNextYear ?? 0;
        $this->format = $format ?? 'YYYY/MM/DD';
        $this->phpFormat = strtr($this->format, [
            'YYYY' => 'Y',
            'MM' => 'm',
            'DD' => 'd',
        ]);
        $this->inputValue = $inputValue;
        $this->isRequired = $isRequired;
        $this->allowFuture = $allowFuture;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.input-date');
    }
}
