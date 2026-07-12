<?php

namespace App\View\Components\Table;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AssignConsultaionBtn extends Component
{
    public $allData;
    public ?string $dataName;
    public ?string $serviceId;
    public ?string $routeName;


    public function __construct($allData = [], $dataName ,$serviceId ,$routeName)
    {
        $this->allData = $allData;
        $this->dataName  = $dataName;
        $this->serviceId =$serviceId;
        $this->routeName =$routeName;
    }
    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.table.assign-consultaion-btn');
    }
}
