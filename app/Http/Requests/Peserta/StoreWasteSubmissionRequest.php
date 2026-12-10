<?php

namespace App\Http\Requests\Peserta;

use App\Models\WasteSubmission;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWasteSubmissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isPeserta() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'waste_type' => ['required', Rule::in([WasteSubmission::TYPE_BOTOL, WasteSubmission::TYPE_KALENG])],
            'quantity' => ['required_if:waste_type,botol', 'nullable', 'integer', 'min:1', 'max:100000'],
            'weight_grams' => ['required_if:waste_type,kaleng', 'nullable', 'integer', 'min:1', 'max:1000000'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Get custom validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'waste_type.required' => 'Jenis limbah wajib dipilih.',
            'waste_type.in' => 'Jenis limbah hanya boleh Botol atau Kaleng.',
            'quantity.required_if' => 'Jumlah (pcs) wajib diisi untuk limbah Botol.',
            'quantity.integer' => 'Jumlah (pcs) harus berupa angka bulat.',
            'quantity.min' => 'Jumlah (pcs) minimal 1.',
            'weight_grams.required_if' => 'Estimasi berat (gram) wajib diisi untuk limbah Kaleng.',
            'weight_grams.integer' => 'Estimasi berat (gram) harus berupa angka bulat.',
            'weight_grams.min' => 'Estimasi berat (gram) minimal 1 gram.',
        ];
    }
}
