<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePermitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize() { return auth()->user()->role === 'peserta'; }
    public function rules() {
        return [
            'tanggal' => 'required|date|after_or_equal:today',
            'jam_keluar' => 'required|date_format:H:i',
            'jam_kembali' => 'required|date_format:H:i|after:jam_keluar',
            'keperluan' => 'required|string|min:5',
        ];
    }
}
