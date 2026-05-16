<?php

namespace App\Http\Requests;

use App\Enums\EventStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['super-admin', 'eo-admin']) ?? false;
    }

    public function rules(): array
    {
        return [
            'title'              => ['required', 'string', 'max:200'],
            'description'        => ['nullable', 'string'],
            'venue_id'           => ['nullable', 'integer', Rule::exists('venues', 'id')],
            'status'             => ['nullable', new Enum(EventStatus::class)],
            'start_date'         => ['nullable', 'date'],
            'end_date'           => ['nullable', 'date', 'after_or_equal:start_date'],
            'registration_open'  => ['nullable', 'date'],
            'registration_close' => ['nullable', 'date', 'after_or_equal:registration_open'],
            'max_contestants'    => ['nullable', 'integer', 'min:0'],
            'entry_fee'          => ['nullable', 'numeric', 'min:0'],
            'is_featured'        => ['nullable', 'boolean'],
            'rules'              => ['nullable', 'array'],
        ];
    }
}
