<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TranslationRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'text' => 'required|string|max:5000|min:1',
            'target_languages' => 'array|min:1|max:5',
            'target_languages.*' => 'string|in:es,fr,de,pt,it',
            'gender' => 'string|in:male,female',
            'pitch' => 'numeric|between:-20,20',
            'speaking_rate' => 'numeric|between:0.25,4.0'
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'text.required' => 'Text is required',
            'text.max' => 'Text cannot exceed 5000 characters',
            'text.min' => 'Text must be at least 1 character long',
            'target_languages.array' => 'Target languages must be an array',
            'target_languages.min' => 'Please select at least one target language',
            'target_languages.max' => 'Cannot select more than 5 languages',
            'target_languages.*.in' => 'Invalid target language selected',
            'gender.in' => 'Gender must be either male or female',
            'pitch.between' => 'Pitch must be between -20 and 20',
            'speaking_rate.between' => 'Speaking rate must be between 0.25 and 4.0'
        ];
    }
}
