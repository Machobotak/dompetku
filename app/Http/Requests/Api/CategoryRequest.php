<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    /**
     * Saat mengubah, kategori harus milik user. Dicek di sini karena berjalan
     * sebelum validasi, sehingga data milik orang lain selalu dibalas 403.
     */
    public function authorize(): bool
    {
        $category = $this->route('category');

        return $category === null || $this->user()->can('update', $category);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['income', 'expense'])],
            'color' => ['required', 'string', 'regex:/\A#[0-9A-Fa-f]{6}\z/'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama kategori wajib diisi',
            'name.string' => 'Nama kategori harus berupa teks',
            'name.max' => 'Nama kategori maksimal 255 karakter',
            'type.required' => 'Tipe wajib dipilih',
            'type.in' => 'Tipe harus income atau expense',
            'color.required' => 'Warna wajib diisi',
            'color.regex' => 'Warna harus berformat hex, misalnya #22C55E',
        ];
    }
}
