<?php

namespace App\Http\Requests\Admin;

use App\Models\Size;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SizeRequest extends FormRequest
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
        $size = $this->route('size');
        $ignoreId = $size instanceof Size ? $size->id : $size;

        return [
            'name' => ['required', 'string', 'max:50', Rule::unique('sizes', 'name')->ignore($ignoreId)],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama ukuran wajib diisi.',
            'name.max' => 'Nama ukuran maksimal 50 karakter.',
            'name.unique' => 'Nama ukuran tersebut sudah ada.',
            'sort_order.required' => 'Urutan wajib diisi.',
            'sort_order.integer' => 'Urutan harus berupa angka bulat.',
            'sort_order.min' => 'Urutan tidak boleh negatif.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $sortOrder = $this->input('sort_order');

        $this->merge([
            'name' => trim((string) $this->input('name')),
            'sort_order' => $sortOrder === null || $sortOrder === '' ? 0 : $sortOrder,
        ]);
    }
}