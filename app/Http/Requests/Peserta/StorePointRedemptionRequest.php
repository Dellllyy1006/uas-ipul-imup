<?php

namespace App\Http\Requests\Peserta;

use App\Models\PointRedemption;
use Illuminate\Foundation\Http\FormRequest;

class StorePointRedemptionRequest extends FormRequest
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
            'points_spent' => [
                'required',
                'integer',
                'min:' . PointRedemption::MIN_POINTS,
                'multiple_of:' . PointRedemption::POINT_STEP,
            ],
            'reward_name' => ['nullable', 'string', 'max:100'],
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
            'points_spent.required' => 'Jumlah poin yang ditukar wajib diisi.',
            'points_spent.integer' => 'Jumlah poin harus berupa angka bulat.',
            'points_spent.min' => 'Penukaran minimal adalah ' . PointRedemption::MIN_POINTS . ' poin.',
            'points_spent.multiple_of' => 'Jumlah poin harus kelipatan ' . PointRedemption::POINT_STEP . ' (contoh: 10, 20, 30).',
        ];
    }
}
