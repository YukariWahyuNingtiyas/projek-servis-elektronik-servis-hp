<?php

namespace App\Http\Requests\Teknisi;

use App\Models\Servis;
use Illuminate\Foundation\Http\FormRequest;

class StorePartTambahanRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Servis|null $servis */
        $servis = $this->route('servis');

        return $servis !== null && ($this->user()?->can('perbaikan', $servis) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'alasan' => ['required', 'string', 'min:5', 'max:500'],
        ];
    }
}
