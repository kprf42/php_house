<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_in_time' => ['required', 'date_format:H:i'], 
            'check_out' => ['required', 'date', 'after:check_in'],
            'check_out_time' => ['required', 'date_format:H:i'], 
            'guests' => ['required', 'integer', 'min:1', 'max:50'],
            'customer_comment' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $house = $this->route('house');
            if ($house && (int) $this->input('guests') > (int) $house->capacity) {
                $validator->errors()->add('guests', 'Количество гостей превышает вместимость домика.');
            }
        });
    }
}
