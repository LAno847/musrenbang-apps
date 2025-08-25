<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUsulanRequest extends FormRequest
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
        return [
            'kecamatan_id' => 'required|exists:kecamatans,id',
            'kelurahan_id' => 'required|exists:kelurahans,id',
            'judul' => 'required|string|max:255',
            'fullname' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'rt' => 'required|string|max:10',
            'rw' => 'required|string|max:10',
            'description' => 'required|string',
            'type' => 'required|in:Infrastruktur,Pemberdayaan',
            'file' => 'required|file|mimes:png,jpg,jpeg|max:5120',
        ];
    }
}
