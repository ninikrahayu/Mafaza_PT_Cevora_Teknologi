<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreSettingRequest extends FormRequest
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
        return [
            'store_name' => ['required', 'string', 'max:150'],
            'store_description' => ['nullable', 'string', 'max:2000'],
            'whatsapp_number' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'address' => ['nullable', 'string', 'max:500'],
            'instagram' => ['nullable', 'string', 'max:150'],
            'facebook' => ['nullable', 'string', 'max:150'],
            'tiktok' => ['nullable', 'string', 'max:150'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'store_name.required' => 'Nama toko wajib diisi.',
            'store_name.max' => 'Nama toko maksimal 150 karakter.',
            'store_description.max' => 'Deskripsi toko maksimal 2000 karakter.',
            'whatsapp_number.max' => 'Nomor WhatsApp maksimal 30 karakter.',
            'whatsapp_number.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, tanda hubung, kurung, atau tanda plus.',
            'email.email' => 'Format email tidak valid.',
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, tanda hubung, kurung, atau tanda plus.',
            'address.max' => 'Alamat maksimal 500 karakter.',
            'instagram.max' => 'Nama akun Instagram maksimal 150 karakter.',
            'facebook.max' => 'Nama akun Facebook maksimal 150 karakter.',
            'tiktok.max' => 'Nama akun TikTok maksimal 150 karakter.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $fields = ['store_name', 'store_description', 'whatsapp_number', 'email', 'phone', 'address', 'instagram', 'facebook', 'tiktok'];
        $data = [];

        foreach ($fields as $field) {
            $value = $this->input($field);
            $data[$field] = is_string($value) ? trim($value) : $value;
        }

        $this->merge($data);
    }
}