<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'book_id'         => ['sometimes', 'required', 'integer', 'exists:books,id'],
            'tanggal_pinjam'  => ['sometimes', 'required', 'date_format:Y-m-d'],
            'tanggal_kembali' => ['nullable', 'date_format:Y-m-d'],
            'status'          => ['sometimes', 'required', 'in:Dipinjam,Dikembalikan'],
        ];
    }
}
