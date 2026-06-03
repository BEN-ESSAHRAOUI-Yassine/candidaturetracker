<?php

namespace App\Http\Requests;

use App\Enums\CandidatureStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCandidatureRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'entreprise' => 'required|string|max:255',
            'poste' => 'required|string|max:255',
            'offre_url' => 'nullable|url',
            'statut' => ['required', 'string', Rule::enum(CandidatureStatus::class)],
            'priorite' => 'required',
            'notes' => 'nullable|string',
            'date_candidature' => 'required|date'
        ];
    }
}

