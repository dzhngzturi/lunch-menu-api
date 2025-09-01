<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDishRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'category_id' => ['sometimes','integer','exists:categories,id'],
            'name'        => ['sometimes','string','max:255'],
            'description' => ['sometimes','nullable','string'],
            'price'       => ['sometimes','numeric','min:0'],
            'image'       => ['sometimes','nullable','file','image','max:4096'],
            'menu_type'   => ['sometimes','in:regular,lunch,both'],
            'station'     => ['sometimes','in:kitchen,bar'], // ← важно
        ];
    }
}
