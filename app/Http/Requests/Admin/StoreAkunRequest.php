<?php

namespace App\Http\Requests\Admin;

use App\Enums\JabatanTeknisi;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAkunRequest extends FormRequest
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
            'role' => ['required', Rule::in(['teknisi', 'pelanggan'])],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'whatsapp' => [
                Rule::requiredIf(fn () => $this->input('role') === 'pelanggan'),
                'nullable',
                'string',
                'max:30',
                'regex:/^[0-9+\-\s()]{8,20}$/',
            ],
            'jabatan' => [
                Rule::requiredIf(fn () => $this->input('role') === 'teknisi'),
                'nullable',
                Rule::enum(JabatanTeknisi::class),
            ],
            'password' => ['required', 'string', 'min:8'],
        ];
    }
}
