<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $productId = $this->route('product')->id;

        return [
            'supplier_id' => 'required|exists:suppliers,id',
            'name'        => 'required|string|max:255',
            'sku'         => 'required|string|unique:products,sku,' . $productId,
            'description' => 'nullable|string|max:1000',
            'price'       => 'required|numeric|min:0|max:999999.99',
            'category'    => 'required|string|max:100|in:Electronics,Office Supplies,Furniture,Machinery,Raw Materials,Packaging,Safety Equipment,Tools,Chemicals,Apparel',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'supplier_id.required' => 'Please select a supplier.',
            'supplier_id.exists'  => 'The selected supplier is invalid.',
            'name.required'       => 'Product name is required.',
            'name.max'           => 'Product name must not exceed 255 characters.',
            'sku.required'        => 'SKU is required.',
            'sku.unique'         => 'This SKU is already in use.',
            'price.required'      => 'Price is required.',
            'price.numeric'       => 'Price must be a valid number.',
            'price.min'          => 'Price must be at least 0.',
            'category.required'   => 'Please select a category.',
            'category.in'        => 'Please select a valid category.',
        ];
    }
}
