<?php

namespace App\Http\Requests\Admin;

use App\Enums\JenisMutasiStok;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMutasiStokRequest extends FormRequest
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
            'jenis' => ['required', Rule::in([JenisMutasiStok::Masuk->value, JenisMutasiStok::Koreksi->value])],
            'jumlah' => ['required', 'integer', 'not_in:0'],
            'catatan' => ['required', 'string', 'max:500'],
        ];
    }
}
