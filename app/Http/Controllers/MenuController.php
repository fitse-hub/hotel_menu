<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Food;

class MenuController extends Controller
{
    public function index()
    {
        // Get main categories with their foods and subcategories
        $categories = Category::with(['foods', 'children.foods'])
            ->mainCategories()
            ->active()
            ->orderBy('sort_order')
            ->get();
            
        return view('menu.index', compact('categories'));
    }

    public function getCategory($id)
    {
        $category = Category::with(['foods', 'children.foods', 'parent'])
            ->findOrFail($id);
        return response()->json($category);
    }
}
