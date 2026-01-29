@extends('layouts.app')

@section('title', 'Create Category - Admin Dashboard')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 animate-fade-scale">
            <div class="flex items-center space-x-4 mb-4">
                <a href="{{ route('admin.categories.index') }}" 
                   class="p-2 bg-gray-200 dark:bg-gray-700 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-all duration-300 transform hover:scale-110">
                    <svg class="w-6 h-6 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <div>
                    <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                        Create New Category
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-2">
                        Add a new category to organize your menu items
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Form Card -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 animate-slide-up">
            <form method="POST" action="{{ route('admin.categories.store') }}" x-data="{ loading: false }" @submit="loading = true">
                @csrf
                
                <!-- Category Name -->
                <div class="mb-6 animate-fade-scale">
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Category Name *
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14-7H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V6a2 2 0 00-2-2z"></path>
                            </svg>
                        </div>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}"
                               required
                               class="block w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 @error('name') border-red-500 @enderror"
                               placeholder="Enter category name (e.g., Appetizers, Main Courses)">
                    </div>
                    @error('name')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400 animate-fade-scale">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Parent Category -->
                <div class="mb-6 animate-fade-scale" style="animation-delay: 0.1s">
                    <label for="parent_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Parent Category
                        <span class="text-xs text-gray-500 dark:text-gray-400 font-normal">(Optional - leave empty for main category)</span>
                    </label>
                    <div class="relative">
                        <div class="absolute top-3 left-3 pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <select id="parent_id" 
                                name="parent_id"
                                class="block w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 @error('parent_id') border-red-500 @enderror">
                            <option value="">Main Category (No Parent)</option>
                            @foreach($parentCategories as $category)
                                <option value="{{ $category->id }}" {{ old('parent_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('parent_id')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400 animate-fade-scale">{{ $message }}</p>
                    @enderror
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                        💡 <strong>Main categories</strong> appear as primary sections. <strong>Subcategories</strong> appear under their parent.
                    </p>
                </div>
                
                <!-- Category Description -->
                <div class="mb-6 animate-fade-scale" style="animation-delay: 0.2s">
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Description
                    </label>
                    <div class="relative">
                        <div class="absolute top-3 left-3 pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                            </svg>
                        </div>
                        <textarea id="description" 
                                  name="description" 
                                  rows="4"
                                  x-ref="descInput"
                                  class="block w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 @error('description') border-red-500 @enderror"
                                  placeholder="Describe this category (optional)">{{ old('description') }}</textarea>
                    </div>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400 animate-fade-scale">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Sort Order -->
                <div class="mb-6 animate-fade-scale" style="animation-delay: 0.3s">
                    <label for="sort_order" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Sort Order
                        <span class="text-xs text-gray-500 dark:text-gray-400 font-normal">(Lower numbers appear first)</span>
                    </label>
                    <div class="relative">
                        <div class="absolute top-3 left-3 pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                            </svg>
                        </div>
                        <input type="number" 
                               id="sort_order" 
                               name="sort_order" 
                               min="0"
                               value="{{ old('sort_order', 0) }}"
                               class="block w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 @error('sort_order') border-red-500 @enderror"
                               placeholder="0">
                    </div>
                    @error('sort_order')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400 animate-fade-scale">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Preview Card -->
                <div class="mb-8 animate-fade-scale" style="animation-delay: 0.2s">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Preview</h3>
                    <div class="bg-gradient-to-r from-blue-500 to-purple-500 rounded-2xl p-6 text-white">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                                <span class="text-2xl">📂</span>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold" x-text="$refs.nameInput?.value || 'Category Name'">Category Name</h4>
                                <p class="text-blue-100" x-text="$refs.descInput?.value || 'Category description will appear here'">Category description will appear here</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex space-x-4 animate-fade-scale" style="animation-delay: 0.3s">
                    <a href="{{ route('admin.categories.index') }}" 
                       class="flex-1 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 py-3 px-6 rounded-xl font-semibold text-center hover:bg-gray-400 dark:hover:bg-gray-500 transition-all duration-300 transform hover:scale-105">
                        Cancel
                    </a>
                    <button type="submit" 
                            :disabled="loading"
                            :class="loading ? 'opacity-75 cursor-not-allowed' : 'hover:scale-105 animate-glow'"
                            class="flex-1 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white py-3 px-6 rounded-xl font-semibold transition-all duration-300 transform">
                        <span x-show="!loading" class="flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Create Category
                        </span>
                        <span x-show="loading" class="flex items-center justify-center">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Creating...
                        </span>
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Tips Card -->
        <div class="mt-8 bg-gradient-to-r from-yellow-50 to-orange-50 dark:from-yellow-900 dark:to-orange-900 rounded-2xl p-6 animate-fade-scale" style="animation-delay: 0.4s">
            <div class="flex items-start space-x-4">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-yellow-500 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-yellow-800 dark:text-yellow-200 mb-2">💡 Pro Tips</h3>
                    <ul class="text-yellow-700 dark:text-yellow-300 space-y-1">
                        <li>• Use clear, descriptive names like "Appetizers", "Main Courses", "Desserts"</li>
                        <li>• Keep descriptions concise but informative</li>
                        <li>• Categories help customers navigate your menu easily</li>
                        <li>• You can always edit or reorganize categories later</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Live preview functionality
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const descInput = document.getElementById('description');
    
    if (nameInput && descInput) {
        nameInput.setAttribute('x-ref', 'nameInput');
        descInput.setAttribute('x-ref', 'descInput');
    }
});
</script>
@endsection