<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTipeHpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'merk_id' => ['required', 'integer', 'exists:merks,id'],
            'nama' => [
                'required',
                'string',
                'max:120',
                Rule::unique('tipe_hps', 'nama')->where('merk_id', $this->input('merk_id')),
            ],
        ];
    }
}
