<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'                 => $this->id,
            'title'              => $this->title,
            'slug'               => $this->slug,
            'description'        => $this->description,
            'banner'             => $this->banner,
            'status'             => $this->status,
            'start_date'         => $this->start_date,
            'end_date'           => $this->end_date,
            'registration_open'  => $this->registration_open,
            'registration_close' => $this->registration_close,
            'entry_fee'          => $this->entry_fee,
            'venue'              => $this->whenLoaded('venue'),
            'categories'         => $this->whenLoaded('categories'),
            'schedules'          => $this->whenLoaded('schedules'),
            'sponsors'           => $this->whenLoaded('sponsors'),
        ];
    }
}
