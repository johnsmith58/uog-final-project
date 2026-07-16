<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class InputSelect extends Component
{
    public string $inputTitle, $inputName;
    public ?string $className;
    public array $options;
    public ?string $inputValue;
    public ?bool $isPlainText;
    public ?string $optionKey;
    public ?bool $isRequired;
    /**
     * Create a new component instance.
     */
    public function __construct(string $inputTitle, $inputName, ?string $className = null, array $options, ?string $inputValue = null, ?bool $isPlainText = false, ?string $optionKey = 'name', ?bool $isRequired = true)
    {
        $this->inputTitle = $inputTitle;
        $this->inputName = $inputName;
        $this->className = $className;
        $this->options = $options;
        $this->inputValue = $inputValue;
        $this->isPlainText = $isPlainText;
        $this->optionKey = $optionKey;
        $this->isRequired = $isRequired;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.input-select');
    }
}
