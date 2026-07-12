<?php

namespace App\Http\Resources\API\Booking;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\API\Service\PractitionersResource;
use App\Http\Resources\API\Service\ConsultationMethodsResource;
use App\Http\Resources\API\Service\ServiceResource;
use Carbon\Carbon;

class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'booking_sequence' => "#" . $this->booking_sequence,
            'appt_date' => Carbon::parse($this->appt_date->format('Y-m-d H:i:s'), 'UTC')->toISOString(),
            'start_time' => Carbon::parse($this->start_time->format('Y-m-d H:i:s'), 'UTC')->toISOString(),
            'end_time' => Carbon::parse($this->end_time->format('Y-m-d H:i:s'), 'UTC')->toISOString(),
            'previous_booking_id' => $this->previous_booking_id,
            'status' => __($this->status->getMultiLang()),
            'is_follow_up' => $this->is_follow_up,
            'is_ready_prescription' => $this->is_ready_prescription,
            'is_collected_prescription' => $this->is_collected_prescription,
            'created_at' => Carbon::parse($this->created_at->format('Y-m-d H:i:s'), 'UTC')->toISOString(),

            'service' => new ServiceResource($this->whenLoaded("service")),
            'practitioner' => new PractitionersResource($this->whenLoaded("practitioner")),
            'consultation_method' => new ConsultationMethodsResource($this->whenLoaded("consultationMethod"))
        ];
    }
}
