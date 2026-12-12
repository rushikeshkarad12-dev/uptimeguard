<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMonitorRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'url' => ['required', 'url:http,https', 'max:255', Rule::unique('monitors', 'url')->where('user_id', $this->user()->id)],
            'frequency_minutes' => 'sometimes|required|integer|min:1|max:1440',
            'is_active' => 'sometimes|required|boolean',
        ];
    }
}
