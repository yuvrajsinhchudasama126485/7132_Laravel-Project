<?php

namespace App\Http\Requests;

use App\Models\Complaint;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreComplaintResponseRequest extends FormRequest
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
        $allowedStatuses = $this->user()?->isAdmin()
            ? Complaint::STATUSES
            : ['Pending', 'In Progress', 'Resolved'];

        return [
            'complaint_id' => ['required', 'exists:complaints,id'],
            'response_message' => ['required', 'string', 'max:5000'],
            'responded_by' => ['nullable', 'string', 'max:150'],
            'response_date' => ['nullable', 'date'],
            'new_status' => ['nullable', Rule::in($allowedStatuses)],
            'redirect_to' => ['nullable', Rule::in(['complaint', 'index'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'new_status.in' => 'Only Administrators can set a complaint status to Rejected.',
        ];
    }
}
