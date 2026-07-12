<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class InputMediaLibrary extends Component
{
    public string $inputTitle;
    public string $inputName;
    public ?string $inputValue;

    /**
     * Create a new component instance.
     */
    public function __construct(string $inputTitle, string $inputName, ?string $inputValue = null)
    {
        $this->inputTitle = $inputTitle;
        $this->inputName = $inputName;
        $this->inputValue = $inputValue;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.input-media-library');
    }
}
