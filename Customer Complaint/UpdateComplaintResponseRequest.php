<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateComplaintResponseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'response_message' => ['required', 'string', 'max:5000'],
            'responded_by' => ['required', 'string', 'max:150'],
            'response_date' => ['required', 'date'],
        ];
    }
}
