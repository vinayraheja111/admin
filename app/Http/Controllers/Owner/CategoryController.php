<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('branch')
            ->whereHas('branch', function ($query) {
                $query->where('owner_id', Auth::id());
            })
            ->latest()
            ->paginate(10);

        return view('owner.categories.index', compact('categories'));
    }

    public function create()
    {
        $branches = Branch::where('owner_id', Auth::id())
            ->where('is_active', 1)
            ->get();

        return view('owner.categories.create', compact('branches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'required|integer',
            'category_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        $branch = Branch::where('id', $validated['branch_id'])
            ->where('owner_id', Auth::id())
            ->where('is_active', 1)
            ->firstOrFail();

        $image = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('categories', 'public');
        }

        Category::create([
            'branch_id' => $branch->id,
            'category_name' => $validated['category_name'],
            'description' => $validated['description'] ?? null,
            'image' => $image,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('owner.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        abort_unless(
            $category->branch()->where('owner_id', Auth::id())->exists(),
            403
        );

        $branches = Branch::where('owner_id', Auth::id())
            ->where('is_active', 1)
            ->get();

        return view('owner.categories.edit', compact('category', 'branches'));
    }

    public function update(Request $request, Category $category)
    {
        abort_unless(
            $category->branch()->where('owner_id', Auth::id())->exists(),
            403
        );

        $validated = $request->validate([
            'branch_id' => 'required|integer',
            'category_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        $branch = Branch::where('id', $validated['branch_id'])
            ->where('owner_id', Auth::id())
            ->where('is_active', 1)
            ->firstOrFail();

        $image = $category->image;

        if ($request->hasFile('image')) {
            if ($image) {
                Storage::disk('public')->delete($image);
            }

            $image = $request->file('image')->store('categories', 'public');
        }

        $category->update([
            'branch_id' => $branch->id,
            'category_name' => $validated['category_name'],
            'description' => $validated['description'] ?? null,
            'image' => $image,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('owner.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        abort_unless(
            $category->branch()->where('owner_id', Auth::id())->exists(),
            403
        );

        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()->route('owner.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
