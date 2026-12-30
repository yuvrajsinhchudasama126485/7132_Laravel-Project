<?php

namespace App\Http\Requests;

use App\Models\Complaint;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateComplaintRequest extends FormRequest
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
        $complaint = $this->route('complaint');
        $allowedStatuses = $this->user()?->isAdmin()
            ? Complaint::STATUSES
            : ['Pending', 'In Progress', 'Resolved'];

        // Allow Staff to keep an already-Rejected ticket unchanged while updating other fields
        if (! $this->user()?->isAdmin() && $complaint instanceof Complaint && $complaint->status === 'Rejected') {
            $allowedStatuses[] = 'Rejected';
        }

        return [
            'complaint_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('complaints', 'complaint_number')->ignore($complaint),
            ],
            'customer_id' => ['required', 'exists:customers,id'],
            'category_id' => ['required', 'exists:complaint_categories,id'],
            'subject' => ['required', 'string', 'max:255'],
            'complaint_type' => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
            'priority' => ['required', Rule::in(Complaint::PRIORITIES)],
            'status' => ['required', Rule::in($allowedStatuses)],
            'complaint_date' => ['required', 'date'],
            'resolution_date' => ['nullable', 'date', 'after_or_equal:complaint_date'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'complaint_number.unique' => 'This complaint number is already in use.',
            'customer_id.required' => 'Please select a customer.',
            'category_id.required' => 'Please select a complaint category.',
            'subject.required' => 'Complaint subject is required.',
            'description.required' => 'Complaint description is required.',
            'priority.in' => 'Priority must be Low, Medium, High, or Urgent.',
            'status.in' => $this->user()?->isAdmin()
                ? 'Status must be Pending, In Progress, Resolved, or Rejected.'
                : 'Only Administrators can reject a complaint. Staff may select Pending, In Progress, or Resolved.',
            'resolution_date.after_or_equal' => 'Resolution date cannot be earlier than the complaint date.',
        ];
    }
}
