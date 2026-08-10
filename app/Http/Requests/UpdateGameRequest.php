<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'start_time' => 'sometimes|required|date_format:Y-m-d H:i:s',
            'end_time' => 'sometimes|required|date_format:Y-m-d H:i:s|after:start_time',
            'venue_id' => 'nullable|exists:venues,id',
            'max_players' => 'sometimes|required|integer|min:1',
            'image_url' => 'nullable|url',
            'sport_type' => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
        ];
    }
}
