<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'start_time' => 'required|date_format:Y-m-d H:i:s|after:now',
            'end_time' => 'required|date_format:Y-m-d H:i:s|after:start_time',
            'venue_id' => 'nullable|exists:venues,id',
            'max_players' => 'required|integer|min:1',
            'image_url' => 'nullable|url',
            'sport_type' => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
        ];
    }
}
