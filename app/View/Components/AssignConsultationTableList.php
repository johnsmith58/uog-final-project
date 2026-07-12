<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class AssignConsultationTableList extends Component
{
    public $lists;
    public $serviceId;
    public string $routeName, $title;
    public array $listHeaders;
    public string $detailRoute;
    public array $allConsultationData;


    /**
     * Create a new component instance.
     */
    public function __construct(LengthAwarePaginator $lists,array $listHeaders, $serviceId , $allConsultationData  ,string $detailRoute,string $routeName, string $title,)
    {
        $this->lists = $lists;
        $this->serviceId = $serviceId;
        
        $this->allConsultationData = $allConsultationData instanceof Collection 
            ? $allConsultationData->toArray() 
            : (is_array($allConsultationData) ? $allConsultationData : []);
        $this->routeName = $routeName;
        $this->title = $title;
        $this->listHeaders =$listHeaders;
        $this->detailRoute = $detailRoute;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.assign-consultation-table-list');
    }
}
