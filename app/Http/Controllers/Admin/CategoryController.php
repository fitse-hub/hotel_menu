<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        // Get all categories with hierarchical structure for admin management
        $categories = Category::with(['children.foods', 'parent', 'foods'])
            ->withCount('foods')
            ->mainCategories()
            ->orderBy('sort_order')
            ->get();
            
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        // Get all main categories for parent selection
        $parentCategories = Category::mainCategories()->active()->get();
        return view('admin.categories.create', compact('parentCategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:10',
            'parent_id' => 'nullable|exists:categories,id',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data = $request->only(['name', 'description', 'icon', 'parent_id', 'sort_order']);
        
        // Set default values
        $data['is_active'] = true; // Always active for now
        
        // Set default sort order if not provided
        if (!isset($data['sort_order'])) {
            $maxOrder = Category::where('parent_id', $data['parent_id'] ?? null)->max('sort_order') ?? 0;
            $data['sort_order'] = $maxOrder + 1;
        }

        Category::create($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully');
    }

    public function edit(Category $category)
    {
        // Get potential parent categories (excluding self and descendants to prevent loops)
        $parentCategories = Category::mainCategories()
            ->active()
            ->where('id', '!=', $category->id)
            ->get()
            ->filter(function ($cat) use ($category) {
                // Prevent selecting descendants as parent
                return !$this->isDescendant($category, $cat);
            });
            
        return view('admin.categories.edit', compact('category', 'parentCategories'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:10',
            'parent_id' => 'nullable|exists:categories,id|not_in:' . $category->id,
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data = $request->only(['name', 'description', 'icon', 'parent_id', 'sort_order']);
        
        // Set default values
        $data['is_active'] = true; // Always active for now
        
        // Set default sort order if not provided
        if (!isset($data['sort_order'])) {
            $maxOrder = Category::where('parent_id', $data['parent_id'] ?? null)->max('sort_order') ?? 0;
            $data['sort_order'] = $maxOrder + 1;
        }
        
        // Prevent circular references
        if (isset($data['parent_id']) && $this->wouldCreateCircularReference($category, $data['parent_id'])) {
            return back()->withErrors(['parent_id' => 'Cannot set this category as parent - it would create a circular reference.']);
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully');
    }

    public function show(Category $category)
    {
        $category->load(['foods', 'children.foods', 'parent']);
        
        // Get all foods including from subcategories
        $allFoods = $category->getAllFoods();
        
        return view('admin.categories.show', compact('category', 'allFoods'));
    }

    public function destroy(Category $category)
    {
        // Check if category has children
        if ($category->hasChildren()) {
            return back()->withErrors(['error' => 'Cannot delete category that has subcategories. Please delete or move subcategories first.']);
        }
        
        // Check if category has foods
        if ($category->foods()->count() > 0) {
            return back()->withErrors(['error' => 'Cannot delete category that has food items. Please move or delete food items first.']);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully');
    }
    
    // Helper method to check if a category is a descendant of another
    private function isDescendant(Category $ancestor, Category $potential_descendant)
    {
        $parent = $potential_descendant->parent;
        
        while ($parent) {
            if ($parent->id === $ancestor->id) {
                return true;
            }
            $parent = $parent->parent;
        }
        
        return false;
    }
    
    // Helper method to check for circular references
    private function wouldCreateCircularReference(Category $category, $newParentId)
    {
        if (!$newParentId) {
            return false;
        }
        
        $newParent = Category::find($newParentId);
        return $this->isDescendant($category, $newParent);
    }
}
