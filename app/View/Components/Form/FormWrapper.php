<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormWrapper extends Component
{
    public string $formMode;
    public string|null $formTitle;
    public string|null $backRoute;
    public string|null $id;
    public bool|null $isBackBtnHide;
    public bool|null $isPreviewBtnHide;
    public bool|null $isDraftBtnHide;
    public string|null $customBadge;
    public bool|null $isSaveBtnHide;
    /**
     * Create a new component instance.
     */
    public function __construct(string $formMode, string|null $formTitle = null, string|null $backRoute = null, string|null $id = null, bool|null $isBackBtnHide = false, bool|null $isPreviewBtnHide = true, bool|null $isDraftBtnHide = true, string|null $customBadge = null, bool|null $isSaveBtnHide = false)
    {
        $this->formMode = $formMode;
        $this->backRoute = $backRoute;
        $this->formTitle = $formTitle;
        $this->id = $id;
        $this->isBackBtnHide = $isBackBtnHide;
        $this->isPreviewBtnHide = $isPreviewBtnHide;
        $this->isDraftBtnHide = $isDraftBtnHide;
        $this->customBadge = $customBadge;
        $this->isSaveBtnHide = $isSaveBtnHide;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.form-wrapper');
    }
}
