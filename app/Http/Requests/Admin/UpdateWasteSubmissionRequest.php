<?php

namespace App\Http\Requests\Admin;

use App\Models\WasteSubmission;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWasteSubmissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var WasteSubmission|null $submission */
        $submission = $this->route('submission');
        $isBotol = $submission?->waste_type === WasteSubmission::TYPE_BOTOL;

        $rules = [
            'grade' => ['required', Rule::in(WasteSubmission::GRADES)],
            'notes' => ['nullable', 'string', 'max:500'],
        ];

        if ($isBotol) {
            $rules['quantity'] = ['required', 'integer', 'min:1', 'max:100000'];
        } else {
            $rules['weight_grams'] = ['required', 'integer', 'min:1', 'max:1000000'];
        }

        return $rules;
    }

    /**
     * Get custom validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'grade.required' => 'Grade wajib dipilih (A, B, C, atau D).',
            'grade.in' => 'Grade hanya boleh A, B, C, atau D.',
            'quantity.required' => 'Jumlah botol aktual (pcs) wajib diisi.',
            'quantity.integer' => 'Jumlah botol aktual harus berupa angka bulat.',
            'quantity.min' => 'Jumlah botol aktual minimal 1 pcs.',
            'weight_grams.required' => 'Berat aktual (gram) wajib diisi.',
            'weight_grams.integer' => 'Berat aktual harus berupa angka bulat.',
            'weight_grams.min' => 'Berat aktual minimal 1 gram.',
        ];
    }
}
