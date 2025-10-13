<?php

namespace App\Http\Requests\V1\Translation;

use Illuminate\Foundation\Http\FormRequest;

class TranslateStoreRequest extends FormRequest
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
            'source_text' => ['required', 'string'],
            'source_language' => ['required'],
            'target_language' => ['required']
        ];
    }
}
