<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormButton extends Component
{
    public string $formMode, $formTitle, $backRoute;
    /**
     * Create a new component instance.
     */
    public function __construct(string $formMode, string $formTitle, string $backRoute)
    {
        $this->formMode = $formMode;
        $this->formTitle = $formTitle;
        $this->backRoute = $backRoute;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.form-button');
    }
}
