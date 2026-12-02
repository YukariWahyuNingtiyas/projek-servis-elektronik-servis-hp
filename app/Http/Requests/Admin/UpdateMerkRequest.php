<?php

namespace App\Http\Requests\Admin;

use App\Models\Merk;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMerkRequest extends FormRequest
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
        /** @var Merk $merk */
        $merk = $this->route('merk');

        return [
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('merks', 'nama')
                    ->where('platform_id', $merk->platform_id)
                    ->ignore($merk->id),
            ],
        ];
    }
}
