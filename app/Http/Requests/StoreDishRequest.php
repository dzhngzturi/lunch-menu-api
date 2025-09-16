<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDishRequest extends FormRequest
{
    public function authorize(): bool { return true; }

     public function rules(): array
    {
            return [
            'category_id' => ['required','integer','exists:categories,id'],
            'name'        => ['required','string','max:120'],
            'description' => ['nullable','string'],
            'price'       => ['required','numeric','min:0'],
            'menu_type'   => ['required','in:lunch,regular,both'],
            'station'     => ['required','in:kitchen,bar'],
            'image'           => ['nullable','image','max:4096'],
            'image_existing'  => ['nullable','string'],   // << позволяваме стар път
        ];
    }
}
