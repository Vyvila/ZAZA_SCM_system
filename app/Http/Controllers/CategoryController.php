<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index() { return view('categories.index', ['categories' => Category::withCount('products')->orderBy('category_name')->paginate(15)]); }
    public function create() { return view('categories.create'); }
    public function store(Request $request) { Category::create($this->validated($request)); return redirect()->route('categories.index')->with('success', 'Category created successfully.'); }
    public function edit(Category $category) { return view('categories.edit', compact('category')); }
    public function update(Request $request, Category $category) { $category->update($this->validated($request)); return redirect()->route('categories.index')->with('success', 'Category updated successfully.'); }
    public function destroy(Category $category) { if ($category->products()->exists()) return back()->withErrors(['category' => 'A category with products cannot be deleted.']); $category->delete(); return redirect()->route('categories.index')->with('success', 'Category deleted successfully.'); }
    private function validated(Request $request): array { return $request->validate(['category_name' => ['required', 'string', 'max:255']]); }
}
