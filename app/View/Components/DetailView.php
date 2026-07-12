<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\View\Component;

class DetailView extends Component
{
    public string $formTitle, $editRoute, $id;
    public Model $model;
    public ?string $permission;
    public ?bool $allowSkipPermission;

    /**
     * Create a new component instance.
     */
    public function __construct(string $formTitle, $editRoute, $id, Model $model, ?string $permission = null, ?bool $allowSkipPermission = false)
    {
        $this->formTitle = $formTitle;
        $this->editRoute = $editRoute;
        $this->id = $id;
        $this->model = $model;
        $this->permission = $permission;
        $this->allowSkipPermission = $allowSkipPermission;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.detail-view');
    }
}
