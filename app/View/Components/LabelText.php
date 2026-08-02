<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class LabelText extends Component
{
    public string $title;
    public ?string $value;
    public ?bool $status;
    public ?bool $showStatus;
    public ?string $link;
    /**
     * Create a new component instance.
     */
    public function __construct(string $title, ?string $value = null, ?bool $status = null, ?bool $showStatus = null, ?string $link = null)
    {
        $this->title = $title;
        $this->value = $value;
        $this->status = $status;
        $this->showStatus = $showStatus;
        $this->link = $link;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.label-text');
    }
}
