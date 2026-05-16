<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RegistrationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'             => $this->id,
            'invoice_number' => $this->invoice_number,
            'status'         => $this->status,
            'payment_status' => $this->payment_status,
            'total_amount'   => $this->total_amount,
            'paid_amount'    => $this->paid_amount,
            'registered_at'  => $this->registered_at,
            'event'          => $this->whenLoaded('event'),
            'items'          => $this->whenLoaded('items'),
            'invoice'        => $this->whenLoaded('invoice'),
        ];
    }
}
