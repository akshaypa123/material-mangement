<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * DISPLAY: show list of all categories.
     */
    public function index()
    {
        // Fetch all categories, latest first
        $categories = Category::orderBy('id', 'desc')->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * ADD: store a new category record.
     */
    public function store(Request $request)
    {
        // Validate: name is required, alpha-numeric/text, and unique in categories table
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ]);

        // Create the category. status defaults to active (1).
        Category::create([
            'name' => $validated['name'],
            'status' => 1,
        ]);

        return redirect()->route('categories.index')->with('success', 'Category added successfully.');
    }

    /**
     * UPDATE: update an existing category's name/status.
     */
    public function update(Request $request, Category $category)
    {
        // Validate: unique rule ignores the current category's own id
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
            'status' => 'nullable|boolean',
        ]);

        $category->update([
            'name' => $validated['name'],
            'status' => $request->has('status') ? 1 : 0,
        ]);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    /**
     * DELETE: remove a category.
     * Blocked if materials are still linked to this category, to protect data integrity.
     */
    public function destroy(Category $category)
    {
        if ($category->materials()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Cannot delete category: materials are linked to it.');
        }

        $category->delete(); // hard delete - category has no soft-delete requirement in the spec

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }
}
