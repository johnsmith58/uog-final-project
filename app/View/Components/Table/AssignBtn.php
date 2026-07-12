<?php

namespace App\View\Components\Table;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AssignBtn extends Component
{
    public $allData;
    public ?string $dataName;
    public ?string $serviceId;
    public ?string $routeName;

    
    public function __construct($allData, $dataName ,$serviceId ,$routeName)
    {
        $this->allData = $allData;
        $this->dataName  = $dataName;
        $this->serviceId =$serviceId;
        $this->routeName =$routeName;
    }

    public function render()
    {
        return view('components.table.assign-btn');
    }
}
