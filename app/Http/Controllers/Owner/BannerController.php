<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    // Banner Listing
    public function index()
    {
        $ownerId = Auth::id();

        $banners = Banner::whereHas('branch', function ($query) use ($ownerId) {
            $query->where('owner_id', $ownerId);
        })->with('branch')->latest()->paginate(10);

        return view('owner.banners.index', compact('banners'));
    }

    // Add Banner Form
    public function create()
    {
        $branches = Branch::where('owner_id', Auth::id())
            ->where('is_active', 1)
            ->get();

        return view('owner.banners.create', compact('branches'));
    }

    // Store Banner
    public function store(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'redirect_type' => 'nullable|in:none,category,product,offer,url',
            'redirect_id' => 'nullable|integer',
            'redirect_url' => 'nullable|url|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        // Verify branch ownership
        $branch = Branch::where('id', $request->branch_id)
            ->where('owner_id', Auth::id())
            ->first();

        if (!$branch) {
            return back()
                ->withInput()
                ->withErrors(['branch_id' => 'Invalid branch selected.']);
        }

        $imagePath = $request->file('image')
            ->store('banners', 'public');

        Banner::create([
            'branch_id' => $branch->id,
            'title' => $request->title,
            'image' => $imagePath,
            'redirect_type' => $request->redirect_type,
            'redirect_id' => $request->redirect_id,
            'redirect_url' => $request->redirect_url,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => true,
        ]);

        return redirect()
            ->route('owner.banners.index')
            ->with('success', 'Banner added successfully!');
    }


    public function edit($id)
    {
        $banner = Banner::whereHas('branch', function ($query) {
            $query->where('owner_id', Auth::id());
        })->findOrFail($id);

        $branches = Branch::where('owner_id', Auth::id())
            ->where('is_active', 1)
            ->get();

        return view('owner.banners.edit', compact('banner', 'branches'));
    }

    public function update(Request $request, $id)
    {
        $banner = Banner::whereHas('branch', function ($query) {
            $query->where('owner_id', Auth::id());
        })->findOrFail($id);

        $request->validate([
            'branch_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'redirect_type' => 'nullable|in:none,category,product,offer,url',
            'redirect_id' => 'nullable|integer',
            'redirect_url' => 'nullable|url|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $branch = Branch::where('id', $request->branch_id)
            ->where('owner_id', Auth::id())
            ->firstOrFail();

        $data = $request->only([
            'title',
            'redirect_type',
            'redirect_id',
            'redirect_url',
            'start_date',
            'end_date',
            'sort_order',
        ]);

        $data['branch_id'] = $branch->id;

        if ($request->hasFile('image')) {
            if ($banner->image) {
                Storage::disk('public')->delete($banner->image);
            }

            $data['image'] = $request->file('image')
                ->store('banners', 'public');
        }

        $banner->update($data);

        return redirect()
            ->route('owner.banners.index')
            ->with('success', 'Banner updated successfully!');
    }

    public function destroy($id)
    {
        $banner = Banner::whereHas('branch', function ($query) {
            $query->where('owner_id', Auth::id());
        })->findOrFail($id);

        // Delete banner image from storage
        if ($banner->image) {
            Storage::disk('public')->delete($banner->image);
        }

        // Delete banner record
        $banner->delete();

        return redirect()->route('owner.banners.index')
            ->with('success', 'Banner deleted successfully!');
    }

}
