<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVehicleReservationRequest extends FormRequest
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
            'vehicle_id' => 'required|exists:vehicles,id',
            'borrower_name' => 'required|string|max:255',
            'purpose' => 'required|string',
            'start_time' => 'required|date|after_or_equal:"-5 minutes"',
            'end_time' => 'nullable|date|after:start_time',
            'approval_status' => 'nullable|in:Menunggu,Disetujui,Ditolak,Selesai'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'vehicle_id.required' => 'Kendaraan wajib dipilih.',
            'borrower_name.required' => 'Nama peminjam wajib diisi.',
            'start_time.required' => 'Waktu mulai peminjaman wajib diisi.',
            'end_time.after' => 'Waktu kembali harus setelah waktu mulai.',
        ];
    }
}
