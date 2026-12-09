<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CollectionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Web routes are behind `auth`, API routes behind `auth:sanctum`;
        // authorization beyond authentication is not role-scoped in this app.
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'title' => ['required', 'string', 'max:255'],
            'creator' => ['required', 'string', 'max:255'],
            'price_eth' => ['required', 'numeric', 'min:0'],
            'collection' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => [
                $isUpdate ? 'nullable' : 'required',
                'image',
                'mimes:jpeg,png,jpg,gif,svg',
                'max:2048',
            ],
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // price_eth arrives as a localized string from some clients; normalize commas.
        if ($this->has('price_eth') && is_string($this->input('price_eth'))) {
            $this->merge([
                'price_eth' => str_replace(',', '.', $this->input('price_eth')),
            ]);
        }
    }
}
