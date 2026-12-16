<?php

namespace App\Http\Requests\Admin;

use App\Models\ProductVariant;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductVariantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $variant = $this->route('variant');
        $ignoreId = $variant instanceof ProductVariant ? $variant->id : $variant;

        return [
            'color_id' => ['nullable', 'integer', 'exists:colors,id'],
            'size_id' => ['nullable', 'integer', 'exists:sizes,id'],
            'sku' => ['nullable', 'string', 'max:100', Rule::unique('product_variants', 'sku')->ignore($ignoreId)],
            'price' => ['required', 'integer', 'min:0', 'max:999999999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'color_id.exists' => 'Warna yang dipilih tidak tersedia.',
            'size_id.exists' => 'Ukuran yang dipilih tidak tersedia.',
            'sku.max' => 'SKU maksimal 100 karakter.',
            'sku.unique' => 'SKU tersebut sudah digunakan varian lain.',
            'price.required' => 'Harga wajib diisi.',
            'price.integer' => 'Harga harus berupa angka bulat.',
            'price.min' => 'Harga tidak boleh negatif.',
            'stock.required' => 'Stok wajib diisi.',
            'stock.integer' => 'Stok harus berupa angka bulat.',
            'stock.min' => 'Stok tidak boleh negatif.',
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $productId = $this->route('product')->id;
                $variant = $this->route('variant');
                $key = $productId.':'.($this->input('color_id') ?: 'none').':'.($this->input('size_id') ?: 'none');

                $duplicate = ProductVariant::query()
                    ->where('variant_key', $key)
                    ->when($variant instanceof ProductVariant, fn ($query) => $query->whereKeyNot($variant->id))
                    ->exists();

                if ($duplicate) {
                    $validator->errors()->add('color_id', 'Kombinasi warna dan ukuran tersebut sudah ada untuk produk ini.');
                }
            },
        ];
    }

    protected function prepareForValidation(): void
    {
        $sku = trim((string) $this->input('sku'));

        $this->merge([
            'color_id' => $this->filled('color_id') ? $this->input('color_id') : null,
            'size_id' => $this->filled('size_id') ? $this->input('size_id') : null,
            'sku' => $sku !== '' ? $sku : null,
        ]);
    }
}