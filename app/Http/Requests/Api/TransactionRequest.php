<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransactionRequest extends FormRequest
{
    /**
     * Saat mengubah, transaksi harus milik user. Dicek di sini karena berjalan
     * sebelum validasi, sehingga data milik orang lain selalu dibalas 403.
     */
    public function authorize(): bool
    {
        $transaction = $this->route('transaction');

        return $transaction === null || $this->user()->can('update', $transaction);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('user_id', $this->user()->id),
            ],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999999.99', 'decimal:0,2'],
            'date' => ['required', 'date_format:Y-m-d'],
            'note' => ['nullable', 'string', 'max:255'],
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
            'category_id.required' => 'Kategori wajib dipilih',
            'category_id.integer' => 'Kategori tidak valid',
            'category_id.exists' => 'Kategori tidak ditemukan',
            'amount.required' => 'Nominal wajib diisi',
            'amount.numeric' => 'Nominal harus berupa angka',
            'amount.gt' => 'Nominal harus lebih dari 0',
            'amount.max' => 'Nominal terlalu besar',
            'amount.decimal' => 'Nominal maksimal 2 angka di belakang koma',
            'date.required' => 'Tanggal wajib diisi',
            'date.date_format' => 'Tanggal harus berformat YYYY-MM-DD, misalnya 2026-12-25',
            'note.string' => 'Catatan harus berupa teks',
            'note.max' => 'Catatan maksimal 255 karakter',
        ];
    }
}
