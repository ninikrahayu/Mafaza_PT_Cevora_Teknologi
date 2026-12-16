<?php

namespace App\Http\Requests\Admin;

use App\Models\Banner;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BannerRequest extends FormRequest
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
        $banner = $this->route('banner');
        $imageRules = $banner instanceof Banner ? ['nullable'] : ['required'];

        return [
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => [...$imageRules, 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'button_link' => ['nullable', 'string', 'max:255'],
            'placement' => ['required', 'string', Rule::in(['hero', 'promo'])],
            'is_active' => ['boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'image.required' => 'Gambar banner wajib diunggah.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Gambar harus berformat JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 4 MB.',
            'placement.required' => 'Penempatan banner wajib dipilih.',
            'placement.in' => 'Penempatan banner tidak valid.',
            'sort_order.required' => 'Urutan wajib diisi.',
            'sort_order.integer' => 'Urutan harus berupa angka bulat.',
            'sort_order.min' => 'Urutan tidak boleh negatif.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $sortOrder = $this->input('sort_order');

        $this->merge([
            'title' => $this->filled('title') ? trim((string) $this->input('title')) : null,
            'subtitle' => $this->filled('subtitle') ? trim((string) $this->input('subtitle')) : null,
            'button_text' => $this->filled('button_text') ? trim((string) $this->input('button_text')) : null,
            'button_link' => $this->filled('button_link') ? trim((string) $this->input('button_link')) : null,
            'sort_order' => $sortOrder === null || $sortOrder === '' ? 0 : $sortOrder,
        ]);
    }
}