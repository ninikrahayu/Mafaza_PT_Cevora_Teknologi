<?php

namespace App\Http\Requests\Admin;

use App\Models\Color;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ColorRequest extends FormRequest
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
        $color = $this->route('color');
        $ignoreId = $color instanceof Color ? $color->id : $color;

        return [
            'name' => ['required', 'string', 'max:80', Rule::unique('colors', 'name')->ignore($ignoreId)],
            'hex_code' => ['nullable', 'string', 'regex:/^#[0-9A-F]{6}$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama warna wajib diisi.',
            'name.max' => 'Nama warna maksimal 80 karakter.',
            'name.unique' => 'Nama warna tersebut sudah ada.',
            'hex_code.regex' => 'Kode warna harus berformat hex, contoh #C9A38E.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $hex = strtoupper(trim((string) $this->input('hex_code')));

        if ($hex !== '' && ! str_starts_with($hex, '#')) {
            $hex = '#'.$hex;
        }

        $this->merge([
            'name' => trim((string) $this->input('name')),
            'hex_code' => $hex !== '' ? $hex : null,
        ]);
    }
}