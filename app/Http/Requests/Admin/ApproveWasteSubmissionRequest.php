<?php

namespace App\Http\Requests\Admin;

use App\Models\WasteSubmission;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApproveWasteSubmissionRequest extends FormRequest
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

        $rules = [
            'grade' => [$submission?->grade ? 'nullable' : 'required', Rule::in(WasteSubmission::GRADES)],
            'notes' => ['nullable', 'string', 'max:500'],
        ];

        if ($submission?->waste_type === WasteSubmission::TYPE_BOTOL) {
            $rules['quantity'] = ['nullable', 'integer', 'min:1', 'max:100000'];
        } else {
            $rules['weight_grams'] = ['nullable', 'integer', 'min:1', 'max:1000000'];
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
            'grade.required' => 'Grade (A, B, C, atau D) wajib ditentukan sebelum menyetujui setoran.',
            'grade.in' => 'Grade hanya boleh A, B, C, atau D.',
        ];
    }
}
