<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\ComplaintCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class ComplaintCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $categories = ComplaintCategory::query()
            ->withCount('complaints')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('category_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->orderBy('category_name')
            ->paginate(10)
            ->withQueryString();

        return view('categories.index', compact('categories', 'search'));
    }

    public function create(): View
    {
        return view('categories.create');
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        try {
            $category = ComplaintCategory::create($request->validated());

            return redirect()
                ->route('categories.index')
                ->with('success', "Category \"{$category->category_name}\" created successfully.");
        } catch (Throwable $e) {
            Log::error('Failed to create category', ['error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->with('error', 'Unable to create category right now. Please try again.');
        }
    }

    public function show(ComplaintCategory $category): View
    {
        $category->loadCount('complaints');
        $complaints = $category->complaints()
            ->with('customer')
            ->latest('complaint_date')
            ->latest('id')
            ->paginate(10);

        return view('categories.show', compact('category', 'complaints'));
    }

    public function edit(ComplaintCategory $category): View
    {
        return view('categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, ComplaintCategory $category): RedirectResponse
    {
        try {
            $category->update($request->validated());

            return redirect()
                ->route('categories.index')
                ->with('success', "Category \"{$category->category_name}\" updated successfully.");
        } catch (Throwable $e) {
            Log::error('Failed to update category', ['id' => $category->id, 'error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->with('error', 'Unable to update category right now. Please try again.');
        }
    }

    public function destroy(ComplaintCategory $category): RedirectResponse
    {
        if ($category->complaints()->exists()) {
            return back()->with(
                'error',
                "Cannot delete \"{$category->category_name}\" because complaints are assigned to it. Reassign or remove those complaints first."
            );
        }

        try {
            $name = $category->category_name;
            $category->delete();

            return redirect()
                ->route('categories.index')
                ->with('success', "Category \"{$name}\" deleted successfully.");
        } catch (Throwable $e) {
            Log::error('Failed to delete category', ['id' => $category->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Unable to delete category right now. Please try again.');
        }
    }
}
