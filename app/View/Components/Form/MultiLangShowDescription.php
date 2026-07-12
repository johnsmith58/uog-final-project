<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;

class MultiLangShowDescription extends Component
{
    public Model $model;
    public string $inputName;
    public string $inputTitle;
    /**
     * Create a new component instance.
     */
    public function __construct(Model $model, string $inputName, string $inputTitle)
    {
        $this->model = $model;
        $this->inputName = $inputName;
        $this->inputTitle = $inputTitle;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.multi-lang-show-description');
    }
}
