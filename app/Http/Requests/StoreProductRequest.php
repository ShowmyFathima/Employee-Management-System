<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_name' => ['required', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:100', 'unique:products,sku'],
            'unit_id' => ['required', 'integer', 'exists:units,id'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'business_locations' => ['required', 'array', 'min:1'],
            'business_locations.*' => ['integer', 'exists:business_locations,id'],
            'manage_stock' => ['nullable', 'boolean'],
            'alert_quantity' => [
                'nullable',
                'numeric',
                'min:0',
                Rule::requiredIf(fn () => ->boolean('manage_stock')),
            ],
            'product_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'description_enabled' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:2000'],
            'imei_or_serial_enabled' => ['nullable', 'boolean'],
            'imei_or_serial_number' => ['nullable', 'string', 'max:255'],
            'not_for_selling' => ['nullable', 'boolean'],
            'secondary_unit_id' => ['nullable', 'integer', 'exists:units,id'],
            'packaging_quantity' => ['nullable', 'numeric', 'min:0'],
            'applicable_tax_id' => ['nullable', 'integer', 'exists:taxes,id'],
            'selling_price_tax_type' => ['required', Rule::in(['exclusive', 'inclusive', 'Exclusive', 'Inclusive'])],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'retail_price' => ['required', 'numeric', 'min:0'],
            'max_retail_price' => ['nullable', 'numeric', 'min:0'],
            'tax_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'action' => ['nullable', 'string', Rule::in(['save', 'save_and_add_another', 'save_and_opening_stock'])],
        ];
    }

    public function messages(): array
    {
        return [
            'product_name.required' => 'The Product Name is required.',
            'unit_id.required' => 'Please select a Product Unit.',
            'unit_id.exists' => 'The selected Product Unit is invalid.',
            'category_id.required' => 'Please select a Main Category.',
            'category_id.exists' => 'The selected Main Category is invalid.',
            'business_locations.required' => 'At least one Business Location is required.',
            'business_locations.*.exists' => 'One or more selected Business Locations are invalid.',
            'sku.unique' => 'The Product SKU has already been taken.',
            'cost_price.required' => 'Cost Price is required.',
            'cost_price.min' => 'Cost Price must be a non-negative value.',
            'retail_price.required' => 'Retail Price is required.',
            'retail_price.min' => 'Retail Price must be a non-negative value.',
            'max_retail_price.min' => 'Max Retail Price must be a non-negative value.',
            'product_image.image' => 'The product image must be a valid image file.',
            'product_image.mimes' => 'The product image must be a file of type: jpeg, png, jpg, webp.',
            'product_image.max' => 'The product image may not be greater than 2048 kilobytes.',
            'alert_quantity.min' => 'Alert quantity must be at least 0.',
        ];
    }

    protected function prepareForValidation(): void
    {
        ->merge([
            'manage_stock' => ->has('manage_stock') ? (bool)->input('manage_stock') : false,
            'description_enabled' => ->has('description_enabled') ? (bool)->input('description_enabled') : false,
            'imei_or_serial_enabled' => ->has('imei_or_serial_enabled') ? (bool)->input('imei_or_serial_enabled') : false,
            'not_for_selling' => ->has('not_for_selling') ? (bool)->input('not_for_selling') : false,
            'selling_price_tax_type' => strtolower(->input('selling_price_tax_type', 'exclusive')),
        ]);
    }
}
