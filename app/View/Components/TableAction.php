<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class TableAction extends Component
{
    public string $id;
    public string $routeName;
    public string $permission;
    public ?bool $disableEdit;
    public ?bool $disableDelete;
    public ?bool $disableView;
    public ?bool $disableReview;

    public function __construct( string $id, string $routeName,string $permission, ?bool $disableEdit = true, ?bool $disableDelete = true, ?bool $disableView = false, ?bool $disableReview = false)
    {
        $this->id = $id;
        $this->routeName = $routeName;
        $this->permission = $permission;
        $this->disableEdit = $disableEdit;
        $this->disableDelete = $disableDelete;
        $this->disableView = $disableView;
        $this->disableReview = $disableReview;
    }

    public function render(): View
    {
        return view('components.table-action');
    }
}
