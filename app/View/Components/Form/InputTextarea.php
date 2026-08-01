<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class InputTextarea extends Component
{
    public string $inputTitle;
    public string $inputName;
    public string $inputType;
    public ?string $className;
    public ?string $inputValue;
    public ?bool $inputActive;
    public ?bool $isRequired;

    /**
     * Create a new component instance.
     */
    public function __construct(string $inputTitle, string $inputName, string $inputType, ?string $className = null, ?string $inputValue = null , ?bool $inputActive = true, ?bool $isRequired = true)
    {
        $this->inputTitle = $inputTitle;
        $this->inputName = $inputName;
        $this->className = $className;
        $this->inputType = $inputType;
        $this->inputValue = $inputValue;
        $this->inputActive = $inputActive;
        $this->isRequired = $isRequired;

    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.input-textarea');
    }
}
