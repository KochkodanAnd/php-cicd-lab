<?php

declare(strict_types=1);

namespace App\Http\Requests\Product;

use Illuminate\Validation\Rule;

class UpdateProductRequest extends StoreProductRequest
{
    public function rules(): array
    {
        $rules = parent::rules();

        $product = $this->route('catalog') ?? $this->route('product');

        $rules['sku'] = [
            'required',
            'string',
            'max:100',
            Rule::unique('products', 'sku')->ignore($product->id),
        ];

        return $rules;
    }
}
