<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreComplaintRequest;
use App\Http\Requests\UpdateComplaintRequest;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'status' => (string) $request->query('status', ''),
            'category_id' => (string) $request->query('category_id', ''),
            'priority' => (string) $request->query('priority', ''),
            'complaint_date' => (string) $request->query('complaint_date', ''),
        ];

        $complaints = Complaint::query()
            ->with(['customer', 'category'])
            ->withCount('responses')
            ->when($filters['search'] !== '', function ($query) use ($filters) {
                $search = $filters['search'];
                $query->where(function ($q) use ($search) {
                    $q->where('complaint_number', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($customerQuery) use ($search) {
                            $customerQuery->where('customer_name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($filters['status'] !== '' && in_array($filters['status'], Complaint::STATUSES, true), function ($query) use ($filters) {
                $query->where('status', $filters['status']);
            })
            ->when($filters['category_id'] !== '', function ($query) use ($filters) {
                $query->where('category_id', $filters['category_id']);
            })
            ->when($filters['priority'] !== '' && in_array($filters['priority'], Complaint::PRIORITIES, true), function ($query) use ($filters) {
                $query->where('priority', $filters['priority']);
            })
            ->when($filters['complaint_date'] !== '', function ($query) use ($filters) {
                $query->whereDate('complaint_date', $filters['complaint_date']);
            })
            ->latest('complaint_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $categories = ComplaintCategory::orderBy('category_name')->get();
        $priorities = Complaint::PRIORITIES;
        $statuses = Complaint::STATUSES;

        return view('complaints.index', compact(
            'complaints',
            'categories',
            'priorities',
            'statuses',
            'filters',
        ));
    }

    public function create(Request $request): View
    {
        $complaintNumber = Complaint::generateComplaintNumber();
        $customers = Customer::orderBy('customer_name')->get();
        $categories = ComplaintCategory::orderBy('category_name')->get();
        $priorities = Complaint::PRIORITIES;
        $statuses = $request->user()->isAdmin()
            ? Complaint::STATUSES
            : ['Pending', 'In Progress', 'Resolved'];
        $selectedCustomerId = $request->query('customer_id');

        return view('complaints.create', compact(
            'complaintNumber',
            'customers',
            'categories',
            'priorities',
            'statuses',
            'selectedCustomerId',
        ));
    }

    public function store(StoreComplaintRequest $request): RedirectResponse
    {
        try {
            $complaint = DB::transaction(function () use ($request) {
                $data = $request->validated();
                $category = ComplaintCategory::findOrFail($data['category_id']);

                $data['complaint_type'] = trim((string) ($data['complaint_type'] ?? '')) !== ''
                    ? trim((string) $data['complaint_type'])
                    : $category->category_name;

                $data['status'] = $data['status'] ?? 'Pending';

                if ($data['status'] === 'Resolved' && empty($data['resolution_date'])) {
                    $data['resolution_date'] = now()->toDateString();
                }

                return Complaint::create($data);
            });

            return redirect()
                ->route('complaints.show', $complaint)
                ->with('success', "Complaint {$complaint->complaint_number} created successfully.");
        } catch (Throwable $e) {
            Log::error('Failed to create complaint', ['error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->with('error', 'Unable to save complaint right now. Please try again.');
        }
    }

    public function show(Request $request, Complaint $complaint): View
    {
        $complaint->load(['customer', 'category', 'responses']);
        $statuses = $request->user()->isAdmin()
            ? Complaint::STATUSES
            : ['Pending', 'In Progress', 'Resolved'];
        $priorities = Complaint::PRIORITIES;

        return view('complaints.show', compact('complaint', 'statuses', 'priorities'));
    }

    public function edit(Request $request, Complaint $complaint): View
    {
        $customers = Customer::orderBy('customer_name')->get();
        $categories = ComplaintCategory::orderBy('category_name')->get();
        $priorities = Complaint::PRIORITIES;
        $statuses = $request->user()->isAdmin()
            ? Complaint::STATUSES
            : ['Pending', 'In Progress', 'Resolved'];

        // Preserve current status if a complaint is already Rejected so validation/display stays clear
        if (! $request->user()->isAdmin() && $complaint->status === 'Rejected' && ! in_array('Rejected', $statuses, true)) {
            $statuses[] = 'Rejected';
        }

        return view('complaints.edit', compact(
            'complaint',
            'customers',
            'categories',
            'priorities',
            'statuses',
        ));
    }

    public function update(UpdateComplaintRequest $request, Complaint $complaint): RedirectResponse
    {
        try {
            DB::transaction(function () use ($request, $complaint) {
                $data = $request->validated();
                $category = ComplaintCategory::findOrFail($data['category_id']);

                $data['complaint_type'] = trim((string) ($data['complaint_type'] ?? '')) !== ''
                    ? trim((string) $data['complaint_type'])
                    : $category->category_name;

                if ($data['status'] === 'Resolved' && empty($data['resolution_date'])) {
                    $data['resolution_date'] = now()->toDateString();
                }

                $complaint->update($data);
            });

            return redirect()
                ->route('complaints.show', $complaint)
                ->with('success', "Complaint {$complaint->complaint_number} updated successfully.");
        } catch (Throwable $e) {
            Log::error('Failed to update complaint', ['id' => $complaint->id, 'error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->with('error', 'Unable to update complaint right now. Please try again.');
        }
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'status' => (string) $request->query('status', ''),
            'category_id' => (string) $request->query('category_id', ''),
            'priority' => (string) $request->query('priority', ''),
            'complaint_date' => (string) $request->query('complaint_date', ''),
        ];

        $complaints = Complaint::query()
            ->with(['customer', 'category'])
            ->when($filters['search'] !== '', function ($query) use ($filters) {
                $search = $filters['search'];
                $query->where(function ($q) use ($search) {
                    $q->where('complaint_number', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($cq) use ($search) {
                            $cq->where('customer_name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($filters['status'] !== '' && in_array($filters['status'], Complaint::STATUSES, true), fn ($q) => $q->where('status', $filters['status']))
            ->when($filters['category_id'] !== '', fn ($q) => $q->where('category_id', $filters['category_id']))
            ->when($filters['priority'] !== '' && in_array($filters['priority'], Complaint::PRIORITIES, true), fn ($q) => $q->where('priority', $filters['priority']))
            ->when($filters['complaint_date'] !== '', fn ($q) => $q->whereDate('complaint_date', $filters['complaint_date']))
            ->latest('complaint_date')
            ->latest('id')
            ->get();

        $filename = 'complaints-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($complaints) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Complaint #',
                'Customer Name',
                'Customer Email',
                'Category',
                'Complaint Type',
                'Subject',
                'Priority',
                'Status',
                'Complaint Date',
                'Resolution Date',
                'Remarks',
            ]);

            foreach ($complaints as $complaint) {
                fputcsv($handle, [
                    $complaint->complaint_number,
                    $complaint->customer->customer_name,
                    $complaint->customer->email,
                    $complaint->category->category_name,
                    $complaint->complaint_type,
                    $complaint->subject,
                    $complaint->priority,
                    $complaint->status,
                    $complaint->complaint_date->toDateString(),
                    $complaint->resolution_date?->toDateString() ?? '',
                    $complaint->remarks ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function destroy(Complaint $complaint): RedirectResponse
    {
        try {
            $number = $complaint->complaint_number;
            $complaint->delete();

            return redirect()
                ->route('complaints.index')
                ->with('success', "Complaint {$number} deleted successfully.");
        } catch (Throwable $e) {
            Log::error('Failed to delete complaint', ['id' => $complaint->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Unable to delete complaint right now. Please try again.');
        }
    }
}
