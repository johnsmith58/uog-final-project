<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class VerifyBadge extends Component
{
    public string|null $isVerify;
    /**
     * Create a new component instance.
     */
    public function __construct(string|null $isVerify)
    {
        $this->isVerify = $isVerify == null;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.verify-badge');
    }
}
