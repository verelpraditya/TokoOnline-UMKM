<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $variants = collect($this->input('variants', []))
            ->map(fn ($variant, $index) => [
                'id' => $variant['id'] ?? null,
                'variant_label' => $variant['variant_label'] ?? null,
                'sku' => $variant['sku'] ?? null,
                'barcode' => $variant['barcode'] ?? null,
                'price_amount' => $variant['price_amount'] ?? null,
                'compare_at_amount' => $variant['compare_at_amount'] ?? null,
                'is_default' => filter_var($variant['is_default'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'is_in_stock' => filter_var($variant['is_in_stock'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'is_active' => filter_var($variant['is_active'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'sort_order' => $variant['sort_order'] ?? $index,
            ])
            ->values()
            ->all();

        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'remove_image' => $this->boolean('remove_image'),
            'sort_order' => $this->input('sort_order', 0),
            'variants' => $variants,
        ]);
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        $rules = [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('products', 'slug')->ignore($productId)],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['nullable', 'boolean'],
            'variants' => ['required', 'array', 'min:1'],
        ];

        foreach ($this->input('variants', []) as $index => $variant) {
            $variantId = $variant['id'] ?? null;

            $rules["variants.$index.id"] = ['nullable', 'integer'];
            $rules["variants.$index.variant_label"] = ['nullable', 'string', 'max:100'];
            $rules["variants.$index.sku"] = [
                'required',
                'string',
                'max:80',
                'distinct:ignore_case',
                Rule::unique('product_variants', 'sku')->ignore($variantId),
            ];
            $rules["variants.$index.barcode"] = [
                'nullable',
                'string',
                'max:80',
                'distinct:ignore_case',
                Rule::unique('product_variants', 'barcode')->ignore($variantId),
            ];
            $rules["variants.$index.price_amount"] = ['required', 'integer', 'min:0'];
            $rules["variants.$index.compare_at_amount"] = ['nullable', 'integer', 'min:0'];
            $rules["variants.$index.is_default"] = ['nullable', 'boolean'];
            $rules["variants.$index.is_in_stock"] = ['nullable', 'boolean'];
            $rules["variants.$index.is_active"] = ['nullable', 'boolean'];
            $rules["variants.$index.sort_order"] = ['nullable', 'integer', 'min:0', 'max:65535'];
        }

        return $rules;
    }

    public function after(): array
    {
        return [function ($validator): void {
            $variants = collect($this->input('variants', []));

            if ($variants->isEmpty()) {
                return;
            }

            $hasDefault = $variants->contains(fn ($variant) => ! empty($variant['is_default']));

            if (! $hasDefault) {
                $validator->errors()->add('variants', 'Minimal satu varian harus ditandai sebagai default.');
            }
        }];
    }
}
