<?php

namespace App\Http\Resources\API\Invoice;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\API\InvoiceInventory\InvoiceInvetoryCollection;

class InvoiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            'id' => $this['id'],
            'invoice_number' => $this['invoice_plato_number_prefix'] . $this['invoice_plato_number'],
            'date' => $this['date'],
            'total' => $this['total'],
            'inventories' => new InvoiceInvetoryCollection($this->whenLoaded('inventories')),
        ];
    }
}
