<?php

namespace App\Http\Requests;

use App\Enums\Priority;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Enum;

class StoreWishItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'product_url' => ['required', 'url', 'max:2000'],
            'store_name' => ['nullable', 'string', 'max:100'],
            'image_url' => ['nullable', 'url', 'max:2000'],
            'estimated_price' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'max:10'],
            'priority' => ['required', new Enum(Priority::class)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Custom messages for validation errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'El título o nombre del regalo es obligatorio.',
            'product_url.required' => 'Debes incluir el enlace (URL) del producto.',
            'product_url.url' => 'El enlace del producto debe tener un formato de URL válido.',
            'priority.required' => 'Debes seleccionar qué tanto te gustaría tenerlo.',
            'estimated_price.numeric' => 'El precio estimado debe ser un valor numérico.',
        ];
    }
}
