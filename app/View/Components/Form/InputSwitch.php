<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class InputSwitch extends Component
{
    public ?string $className;
    public ?bool $isChecked;
    public string $inputTitle;
    public string $inputName;
    /**
     * Create a new component instance.
     */
    public function __construct(
        string $inputTitle,
        string $inputName,
        ?string $className = null,
        ?bool $isChecked = false
    )
    {
        $this->inputTitle = $inputTitle;
        $this->inputName = $inputName;
        $this->className = $className;
        $this->isChecked = $isChecked;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.input-switch');
    }
}
