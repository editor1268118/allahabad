<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\BusinessCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = BusinessCategory::withCount('listings')->orderBy('name')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'seo_keywords' => 'nullable|string',
        ]);

        $slug = Str::slug($request->name);
        if (BusinessCategory::where('slug', $slug)->exists()) {
            $slug = $slug . '-' . time();
        }

        BusinessCategory::create([
            'name' => $request->name,
            'slug' => $slug,
            'seo_title' => $request->seo_title,
            'seo_description' => $request->seo_description,
            'seo_keywords' => $request->seo_keywords,
        ]);

        return redirect('admin/categories')->with('success', 'Category created successfully.');
    }

    public function edit($id)
    {
        $category = BusinessCategory::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = BusinessCategory::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:business_categories,slug,' . $category->id,
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'seo_keywords' => 'nullable|string',
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->slug),
            'seo_title' => $request->seo_title,
            'seo_description' => $request->seo_description,
            'seo_keywords' => $request->seo_keywords,
        ]);

        return redirect('admin/categories')->with('success', 'Category updated successfully.');
    }

    public function destroy($id)
    {
        $category = BusinessCategory::findOrFail($id);
        
        if ($category->listings()->count() > 0) {
            return redirect('admin/categories')->with('error', 'Cannot delete category because it has active listings.');
        }

        $category->delete();
        return redirect('admin/categories')->with('success', 'Category deleted successfully.');
    }
}
