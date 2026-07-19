<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\Component;
use Illuminate\Support\Facades\Auth;

class TableList extends Component
{
    public $list;
    public array $listHeaders;
    public string $routeName, $title;
    public ?string $permission;
    public ?bool $disableAction;
    public ?bool $disableSearch;
    public ?bool $disableAddNew;
    public ?string $modelName;
    public ?bool $isDisableBulkActions;
    public ?array $relations;
    public ?array $statuses;
    public ?bool $disableFilterStatus;
    public ?bool $disableDateFilter;
    public ?array $searchableColumns;

    public ?bool $disableImportExcel;
    public ?bool $disableExportExcel;
    public ?string $exportExcelTitle;
    public ?string $importExcelTitle;
    public ?array $createParam;
    public ?string $trStyle;

    public function __construct(LengthAwarePaginator $list, array $listHeaders, string $routeName, string $title, ?string $permission = null, ?bool $disableAction = true, ?bool $disableSearch = true, ?bool $disableAddNew = true, ?string $modelName = 'NULL', ?bool $isDisableBulkActions = false, ?array $relations = [], ?array $statuses = [], ?bool $disableFilterStatus = true, ?bool $disableDateFilter = true, ?array $searchableColumns = [], ?bool $disableImportExcel = false, ?bool $disableExportExcel = false, ?string $exportExcelTitle = null, ?string $importExcelTitle = null, ?array $createParam = [], ?string $trStyle = null)
    {
        $this->list = $list;
        $this->listHeaders = $listHeaders;
        $this->routeName = $routeName;
        $this->title = $title;
        $this->disableAction = $disableAction;
        $this->disableSearch = $disableSearch;
        $this->disableAddNew = $disableAddNew;
        $this->modelName = $modelName;
        $this->isDisableBulkActions = $isDisableBulkActions;
        $this->relations = $relations;
        $this->permission = $permission;
        $this->statuses = $statuses;
        $this->disableFilterStatus = $disableFilterStatus;
        $this->disableDateFilter = $disableDateFilter;
        $this->searchableColumns = $searchableColumns;
        $this->disableImportExcel = $disableImportExcel;
        $this->disableExportExcel = $disableExportExcel;

        $this->exportExcelTitle = $exportExcelTitle == null ? __('default.export_excel') : $exportExcelTitle;
        $this->importExcelTitle = $importExcelTitle == null ? __('default.import_excel') : $importExcelTitle;

        $this->createParam = $createParam;
        $this->trStyle = $trStyle;
    }

    public function render(): View|Closure|string
    {

        return view('components.table-list');
    }
}
