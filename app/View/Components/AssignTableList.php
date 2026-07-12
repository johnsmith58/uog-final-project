<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class AssignTableList extends Component
{
    public $lists;
    public $serviceId;
    public array $allPractitionerData;
    public string $routeName, $title;
    public array $listHeaders;
    public string $detailRoute;


    /**
     * Create a new component instance.
     */
    public function __construct(LengthAwarePaginator $lists,array $listHeaders, $serviceId  , $allPractitionerData ,string $detailRoute,string $routeName, string $title,)
    {
        $this->lists = $lists;
        $this->serviceId = $serviceId;
        $this->allPractitionerData = $allPractitionerData instanceof Collection 
            ? $allPractitionerData->toArray() 
            : (is_array($allPractitionerData) ? $allPractitionerData : []);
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
        return view('components.assign-table-list');
    }
}
