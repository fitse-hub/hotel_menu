<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Food;
use App\Models\Category;
use App\Services\ImageOptimizationService;
use Illuminate\Support\Facades\Storage;

class FoodController extends Controller
{
    private ImageOptimizationService $imageService;
    
    public function __construct(ImageOptimizationService $imageService)
    {
        $this->imageService = $imageService;
    }

    public function index()
    {
        $foods = Food::with('category')->latest()->get();
        $categories = Category::all();
        $imageSettings = ImageOptimizationService::getSettings();
        return view('admin.foods.index', compact('foods', 'categories', 'imageSettings'));
    }

    public function create()
    {
        $categories = Category::all();
        $imageSettings = ImageOptimizationService::getSettings();
        return view('admin.foods.create', compact('categories', 'imageSettings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_available' => 'required|boolean',
        ]);

        $data = $request->all();

        // Handle image upload with optimization
        if ($request->hasFile('image')) {
            $result = $this->imageService->optimizeImage($request->file('image'));
            
            if (!$result['success']) {
                return back()->withErrors(['image' => $result['message']])->withInput();
            }
            
            $data['image'] = $result['path'];
            
            // Add success message with optimization details
            $compressionInfo = "Image optimized successfully! ";
            $compressionInfo .= "Original: {$result['original_size']['width']}x{$result['original_size']['height']} ";
            $compressionInfo .= "(" . round($result['original_size']['file_size'] / 1024, 2) . "KB) → ";
            $compressionInfo .= "Optimized: {$result['optimized_size']['width']}x{$result['optimized_size']['height']} ";
            $compressionInfo .= "(" . round($result['optimized_size']['file_size'] / 1024, 2) . "KB). ";
            $compressionInfo .= "Compression: {$result['compression_ratio']}%";
            
            session()->flash('image_optimization', $compressionInfo);
        }

        Food::create($data);

        return redirect()->route('admin.foods.index')
            ->with('success', 'Food item created successfully');
    }

    public function edit(Food $food)
    {
        $categories = Category::all();
        $imageSettings = ImageOptimizationService::getSettings();
        return view('admin.foods.edit', compact('food', 'categories', 'imageSettings'));
    }

    public function update(Request $request, Food $food)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_available' => 'required|boolean',
        ]);

        $data = $request->all();

        // Handle image upload with optimization
        if ($request->hasFile('image')) {
            $result = $this->imageService->optimizeImage($request->file('image'));
            
            if (!$result['success']) {
                return back()->withErrors(['image' => $result['message']])->withInput();
            }
            
            // Delete old image if exists
            if ($food->image) {
                $this->imageService->deleteImage($food->image);
            }
            
            $data['image'] = $result['path'];
            
            // Add success message with optimization details
            $compressionInfo = "Image optimized successfully! ";
            $compressionInfo .= "Original: {$result['original_size']['width']}x{$result['original_size']['height']} ";
            $compressionInfo .= "(" . round($result['original_size']['file_size'] / 1024, 2) . "KB) → ";
            $compressionInfo .= "Optimized: {$result['optimized_size']['width']}x{$result['optimized_size']['height']} ";
            $compressionInfo .= "(" . round($result['optimized_size']['file_size'] / 1024, 2) . "KB). ";
            $compressionInfo .= "Compression: {$result['compression_ratio']}%";
            
            session()->flash('image_optimization', $compressionInfo);
        }

        $food->update($data);

        return redirect()->route('admin.foods.index')
            ->with('success', 'Food item updated successfully');
    }

    public function show(Food $food)
    {
        $food->load('category');
        return view('admin.foods.show', compact('food'));
    }

    public function destroy(Food $food)
    {
        // Delete image if exists
        if ($food->image) {
            $this->imageService->deleteImage($food->image);
        }

        $food->delete();

        return redirect()->route('admin.foods.index')
            ->with('success', 'Food item deleted successfully');
    }

    public function toggleAvailability(Food $food)
    {
        $food->update([
            'is_available' => !$food->is_available
        ]);

        $status = $food->is_available ? 'available' : 'unavailable';
        
        return redirect()->route('admin.foods.index')
            ->with('success', "Food item marked as {$status} successfully");
    }
}
