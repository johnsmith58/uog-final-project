<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class InputSwitchWithAjax extends Component
{
    public string $id;
    public string $url;
    public bool $checked;
    public string $permission;

    /**
     * Create a new component instance.
     */
    public function __construct(string $id, string $url, bool $checked , string $permission)
    {
        $this->id = $id;
        $this->url = $url;
        $this->checked = $checked;
        $this->permission = $permission;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.input-switch-with-ajax');
    }
}
