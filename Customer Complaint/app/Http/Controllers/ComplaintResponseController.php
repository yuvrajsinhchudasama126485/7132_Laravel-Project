<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreComplaintResponseRequest;
use App\Http\Requests\UpdateComplaintResponseRequest;
use App\Models\Complaint;
use App\Models\ComplaintResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class ComplaintResponseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $responses = ComplaintResponse::query()
            ->with(['complaint.customer', 'complaint.category'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('response_message', 'like', "%{$search}%")
                        ->orWhere('responded_by', 'like', "%{$search}%")
                        ->orWhereHas('complaint', function ($cq) use ($search) {
                            $cq->where('complaint_number', 'like', "%{$search}%")
                                ->orWhere('subject', 'like', "%{$search}%");
                        });
                });
            })
            ->latest('response_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('responses.index', compact('responses', 'search'));
    }

    public function create(Request $request): View
    {
        $complaints = Complaint::with('customer')
            ->latest('complaint_date')
            ->latest('id')
            ->get();

        $selectedComplaintId = $request->query('complaint_id');
        $statuses = $request->user()->isAdmin()
            ? Complaint::STATUSES
            : ['Pending', 'In Progress', 'Resolved'];

        return view('responses.create', compact('complaints', 'selectedComplaintId', 'statuses'));
    }

    public function store(StoreComplaintResponseRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();

            $complaint = DB::transaction(function () use ($request, $data) {
                $complaint = Complaint::findOrFail($data['complaint_id']);

                ComplaintResponse::create([
                    'complaint_id' => $complaint->id,
                    'response_message' => $data['response_message'],
                    'responded_by' => trim((string) ($data['responded_by'] ?? '')) !== ''
                        ? trim((string) $data['responded_by'])
                        : $request->user()->name,
                    'response_date' => ! empty($data['response_date'])
                        ? $data['response_date']
                        : now(),
                ]);

                if (! empty($data['new_status'])) {
                    $updates = ['status' => $data['new_status']];

                    if ($data['new_status'] === 'Resolved' && ! $complaint->resolution_date) {
                        $updates['resolution_date'] = now()->toDateString();
                    }

                    $complaint->update($updates);
                }

                return $complaint;
            });

            if (($data['redirect_to'] ?? 'complaint') === 'index') {
                return redirect()
                    ->route('responses.index')
                    ->with('success', "Response logged for complaint {$complaint->complaint_number}.");
            }

            return redirect()
                ->route('complaints.show', $complaint)
                ->with('success', 'Response added successfully.');
        } catch (Throwable $e) {
            Log::error('Failed to store response', ['error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->with('error', 'Unable to save response right now. Please try again.');
        }
    }

    public function show(ComplaintResponse $response): View
    {
        $response->load(['complaint.customer', 'complaint.category']);

        return view('responses.show', compact('response'));
    }

    public function edit(ComplaintResponse $response): View
    {
        $response->load(['complaint.customer']);

        return view('responses.edit', compact('response'));
    }

    public function update(UpdateComplaintResponseRequest $request, ComplaintResponse $response): RedirectResponse
    {
        try {
            $response->update($request->validated());

            return redirect()
                ->route('complaints.show', $response->complaint_id)
                ->with('success', 'Response updated successfully.');
        } catch (Throwable $e) {
            Log::error('Failed to update response', ['id' => $response->id, 'error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->with('error', 'Unable to update response right now. Please try again.');
        }
    }

    public function destroy(ComplaintResponse $response): RedirectResponse
    {
        try {
            $complaintId = $response->complaint_id;
            $response->delete();

            return redirect()
                ->route('complaints.show', $complaintId)
                ->with('success', 'Response deleted successfully.');
        } catch (Throwable $e) {
            Log::error('Failed to delete response', ['id' => $response->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Unable to delete response right now. Please try again.');
        }
    }
}
