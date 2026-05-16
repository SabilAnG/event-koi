<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContestantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'name'              => ['required', 'string', 'max:120'],
            'breed'             => ['nullable', 'string', 'max:64'],
            'variety'           => ['nullable', 'string', 'max:64'],
            'bloodline'         => ['nullable', 'string', 'max:120'],
            'gender'            => ['nullable', 'in:male,female,unknown'],
            'size_cm'           => ['nullable', 'integer', 'min:0', 'max:200'],
            'birth_date'        => ['nullable', 'date'],
            'description'       => ['nullable', 'string', 'max:2000'],
            'owner_certificate' => ['nullable', 'string', 'max:120'],
            'photo'             => ['nullable', 'image', 'max:5120'],
        ];
    }
}
