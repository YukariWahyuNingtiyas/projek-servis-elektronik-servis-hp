<?php

namespace App\Http\Requests\Admin;

use App\Models\TipeHp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTipeHpRequest extends FormRequest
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
        /** @var TipeHp $tipeHp */
        $tipeHp = $this->route('tipe_hp');

        return [
            'nama' => [
                'required',
                'string',
                'max:120',
                Rule::unique('tipe_hps', 'nama')
                    ->where('merk_id', $tipeHp->merk_id)
                    ->ignore($tipeHp->id),
            ],
        ];
    }
}
