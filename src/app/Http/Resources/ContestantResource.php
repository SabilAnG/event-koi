<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ContestantResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'        => $this->id,
            'name'      => $this->name,
            'breed'     => $this->breed,
            'variety'   => $this->variety,
            'gender'    => $this->gender,
            'size_cm'   => $this->size_cm,
            'birth_date'=> $this->birth_date,
            'photo'     => $this->photo,
            'photos'    => $this->whenLoaded('photos'),
            'histories' => $this->whenLoaded('histories'),
        ];
    }
}
