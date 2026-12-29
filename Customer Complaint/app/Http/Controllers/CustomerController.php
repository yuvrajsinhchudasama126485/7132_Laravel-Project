<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $customers = Customer::query()
            ->withCount('complaints')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('customer_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('customers.index', compact('customers', 'search'));
    }

    public function create(): View
    {
        return view('customers.create');
    }

    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        try {
            $customer = Customer::create($request->validated());

            return redirect()
                ->route('customers.index')
                ->with('success', "Customer \"{$customer->customer_name}\" added successfully.");
        } catch (Throwable $e) {
            Log::error('Failed to create customer', ['error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->with('error', 'Unable to save customer right now. Please try again.');
        }
    }

    public function show(Customer $customer): View
    {
        $customer->loadCount('complaints');
        $complaints = $customer->complaints()
            ->with('category')
            ->latest('complaint_date')
            ->latest('id')
            ->paginate(10);

        return view('customers.show', compact('customer', 'complaints'));
    }

    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(UpdateCustomerRequest $request, Customer $customer): RedirectResponse
    {
        try {
            $customer->update($request->validated());

            return redirect()
                ->route('customers.index')
                ->with('success', "Customer \"{$customer->customer_name}\" updated successfully.");
        } catch (Throwable $e) {
            Log::error('Failed to update customer', ['id' => $customer->id, 'error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->with('error', 'Unable to update customer right now. Please try again.');
        }
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        try {
            $name = $customer->customer_name;
            $customer->delete();

            return redirect()
                ->route('customers.index')
                ->with('success', "Customer \"{$name}\" and associated complaints were deleted.");
        } catch (Throwable $e) {
            Log::error('Failed to delete customer', ['id' => $customer->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Unable to delete customer right now. Please try again.');
        }
    }
}
