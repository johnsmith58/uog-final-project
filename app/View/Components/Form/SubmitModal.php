<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SubmitModal extends Component
{
    public string $title;
    public string $btnTxt;
    public string $submitBtnTxt = 'Submit';
    public string $formUrl;
    /**
     * Create a new component instance.
     */
    public function __construct(
        string $title = 'Submit Request',
        string $btnTxt = 'Submit',
        string $submitBtnTxt = 'Submit',
        string $formUrl = '#'
    )
    {
        $this->title = $title;
        $this->btnTxt = $btnTxt;
        $this->submitBtnTxt = $submitBtnTxt;
        $this->formUrl = $formUrl;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.submit-modal');
    }
}
