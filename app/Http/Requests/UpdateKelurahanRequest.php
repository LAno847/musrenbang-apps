<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKelurahanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $kelurahan = $this->route('kelurahan');
        $kelId = $kelurahan?->id;
        $kecamatanId = $kelurahan?->kecamatan_id;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kelurahans', 'name')
                    ->ignore($kelId)
                    ->where(fn($q) => $q->where('kecamatan_id', $kecamatanId)),
            ],
        ];
    }
}
