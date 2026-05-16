<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'items'                       => ['required', 'array', 'min:1'],
            'items.*.contestant_id'       => ['required', 'integer', 'exists:contestants,id'],
            'items.*.event_category_id'   => ['nullable', 'integer', 'exists:event_categories,id'],
            'items.*.contestant_class_id' => ['nullable', 'integer', 'exists:contestant_classes,id'],
            'items.*.fee'                 => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
