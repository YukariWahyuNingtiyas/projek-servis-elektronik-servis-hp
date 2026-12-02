<?php

namespace App\Http\Requests\Teknisi;

use App\Enums\HasilQc;
use App\Models\Servis;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreQcRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Servis|null $servis */
        $servis = $this->route('servis');

        return $servis !== null && ($this->user()?->can('qc', $servis) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'hasil' => ['required', Rule::enum(HasilQc::class)],
            'catatan' => ['required_if:hasil,gagal', 'nullable', 'string', 'max:1000'],
        ];
    }
}
