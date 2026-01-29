@extends('layouts.app')

@section('title', 'Add New Food - Admin Dashboard')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 animate-fade-scale">
            <div class="flex items-center space-x-4 mb-4">
                <a href="{{ route('admin.foods.index') }}" 
                   class="p-2 bg-gray-200 dark:bg-gray-700 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-all duration-300 transform hover:scale-110">
                    <svg class="w-6 h-6 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <div>
                    <h1 class="text-4xl font-bold bg-gradient-to-r from-green-600 to-teal-600 bg-clip-text text-transparent">
                        Add New Food Item
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-2">
                        Create a delicious new menu item
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Form Card -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 animate-slide-up">
            <form method="POST" action="{{ route('admin.foods.store') }}" enctype="multipart/form-data" x-data="{ loading: false, imagePreview: null }" @submit="loading = true">
                @csrf
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Left Column -->
                    <div class="space-y-6">
                        <!-- Food Name -->
                        <div class="animate-fade-scale">
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Food Name *
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name') }}"
                                       required
                                       x-ref="nameInput"
                                       class="block w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300 @error('name') border-red-500 @enderror"
                                       placeholder="Enter food name (e.g., Grilled Salmon)">
                            </div>
                            @error('name')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400 animate-fade-scale">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Category -->
                        <div class="animate-fade-scale" style="animation-delay: 0.1s">
                            <label for="category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Category *
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14-7H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V6a2 2 0 00-2-2z"></path>
                                    </svg>
                                </div>
                                <select id="category_id" 
                                        name="category_id" 
                                        required
                                        class="block w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300 @error('category_id') border-red-500 @enderror">
                                    <option value="">Select a category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', request('category')) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('category_id')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400 animate-fade-scale">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Price -->
                        <div class="animate-fade-scale" style="animation-delay: 0.2s">
                            <label for="price" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Price ($) *
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                    </svg>
                                </div>
                                <input type="number" 
                                       id="price" 
                                       name="price" 
                                       value="{{ old('price') }}"
                                       step="0.01"
                                       min="0"
                                       required
                                       x-ref="priceInput"
                                       class="block w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300 @error('price') border-red-500 @enderror"
                                       placeholder="0.00">
                            </div>
                            @error('price')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400 animate-fade-scale">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Image Upload -->
                        <div class="animate-fade-scale" style="animation-delay: 0.3s">
                            <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Food Image
                                <span class="text-xs text-gray-500 dark:text-gray-400 font-normal">(Auto-optimized)</span>
                            </label>
                            
                            <!-- Image Optimization Info -->
                            <div class="mb-3 p-3 bg-blue-50 dark:bg-blue-900 rounded-lg border border-blue-200 dark:border-blue-700">
                                <div class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <div class="text-sm text-blue-800 dark:text-blue-200">
                                        <p class="font-semibold mb-1">🚀 Smart Image Optimization</p>
                                        <ul class="space-y-1 text-xs">
                                            <li>• Max size: {{ $imageSettings['max_width'] }}×{{ $imageSettings['max_height'] }}px</li>
                                            <li>• Max file size: {{ $imageSettings['max_file_size'] }}KB</li>
                                            <li>• Formats: {{ implode(', ', $imageSettings['allowed_formats']) }}</li>
                                            <li>• Auto-compressed to {{ $imageSettings['quality'] }}% quality</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="relative">
                                <input type="file" 
                                       id="image" 
                                       name="image" 
                                       accept="image/jpeg,image/png,image/jpg,image/webp"
                                       @change="
                                           const file = $event.target.files[0];
                                           if (file) {
                                               const reader = new FileReader();
                                               reader.onload = (e) => imagePreview = e.target.result;
                                               reader.readAsDataURL(file);
                                           }
                                       "
                                       class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100 dark:file:bg-green-900 dark:file:text-green-300 dark:hover:file:bg-green-800 transition-all duration-300 @error('image') border-red-500 @enderror">
                            </div>
                            @error('image')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400 animate-fade-scale">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Availability Toggle -->
                        <div class="animate-fade-scale" style="animation-delay: 0.4s">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Availability Status
                            </label>
                            <div class="flex items-center space-x-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                                <div class="flex items-center">
                                    <input type="radio" 
                                           id="available" 
                                           name="is_available" 
                                           value="1" 
                                           {{ old('is_available', '1') == '1' ? 'checked' : '' }}
                                           class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 dark:border-gray-600">
                                    <label for="available" class="ml-2 flex items-center text-sm font-medium text-green-700 dark:text-green-400">
                                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Available
                                    </label>
                                </div>
                                <div class="flex items-center">
                                    <input type="radio" 
                                           id="not_available" 
                                           name="is_available" 
                                           value="0" 
                                           {{ old('is_available') == '0' ? 'checked' : '' }}
                                           class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 dark:border-gray-600">
                                    <label for="not_available" class="ml-2 flex items-center text-sm font-medium text-red-700 dark:text-red-400">
                                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Not Available
                                    </label>
                                </div>
                            </div>
                            @error('is_available')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400 animate-fade-scale">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- Right Column -->
                    <div class="space-y-6">
                        <!-- Description -->
                        <div class="animate-fade-scale" style="animation-delay: 0.4s">
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Description *
                            </label>
                            <div class="relative">
                                <div class="absolute top-3 left-3 pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                                    </svg>
                                </div>
                                <textarea id="description" 
                                          name="description" 
                                          rows="6"
                                          required
                                          x-ref="descInput"
                                          class="block w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300 @error('description') border-red-500 @enderror"
                                          placeholder="Describe this delicious food item...">{{ old('description') }}</textarea>
                            </div>
                            @error('description')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400 animate-fade-scale">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Image Preview -->
                        <div class="animate-fade-scale" style="animation-delay: 0.5s">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Image Preview
                            </label>
                            <div class="w-full h-48 bg-gradient-to-br from-green-200 to-teal-200 dark:from-green-800 dark:to-teal-800 rounded-xl flex items-center justify-center overflow-hidden">
                                <img x-show="imagePreview" 
                                     :src="imagePreview" 
                                     alt="Preview" 
                                     class="w-full h-full object-cover">
                                <div x-show="!imagePreview" class="text-center">
                                    <span class="text-6xl animate-float">🍽️</span>
                                    <p class="text-gray-600 dark:text-gray-400 mt-2">Upload an image to see preview</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Preview Card -->
                <div class="mt-8 animate-fade-scale" style="animation-delay: 0.6s" x-data="{ name: '', price: '', description: '' }">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Live Preview</h3>
                    <div class="bg-gradient-to-r from-green-500 to-teal-500 rounded-2xl p-6 text-white">
                        <div class="flex items-start space-x-4">
                            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-xl flex items-center justify-center flex-shrink-0">
                                <span class="text-2xl">🍽️</span>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-xl font-bold mb-2" x-text="$refs.nameInput?.value || 'Food Name'">Food Name</h4>
                                <p class="text-green-100 mb-2" x-text="$refs.descInput?.value || 'Food description will appear here'">Food description will appear here</p>
                                <div class="flex items-center justify-between">
                                    <span class="text-2xl font-bold" x-text="'$' + ($refs.priceInput?.value || '0.00')">$0.00</span>
                                    <span class="bg-white bg-opacity-20 px-3 py-1 rounded-full text-sm">Category</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex space-x-4 mt-8 animate-fade-scale" style="animation-delay: 0.7s">
                    <a href="{{ route('admin.foods.index') }}" 
                       class="flex-1 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 py-3 px-6 rounded-xl font-semibold text-center hover:bg-gray-400 dark:hover:bg-gray-500 transition-all duration-300 transform hover:scale-105">
                        Cancel
                    </a>
                    <button type="submit" 
                            :disabled="loading"
                            :class="loading ? 'opacity-75 cursor-not-allowed' : 'hover:scale-105 animate-glow'"
                            class="flex-1 bg-gradient-to-r from-green-600 to-teal-600 hover:from-green-700 hover:to-teal-700 text-white py-3 px-6 rounded-xl font-semibold transition-all duration-300 transform">
                        <span x-show="!loading" class="flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Create Food Item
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
        <div class="mt-8 bg-gradient-to-r from-green-50 to-teal-50 dark:from-green-900 dark:to-teal-900 rounded-2xl p-6 animate-fade-scale" style="animation-delay: 0.8s">
            <div class="flex items-start space-x-4">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-green-800 dark:text-green-200 mb-2">💡 Pro Tips</h3>
                    <ul class="text-green-700 dark:text-green-300 space-y-1">
                        <li>• Use appetizing, descriptive names that make customers hungry</li>
                        <li>• Write detailed descriptions highlighting key ingredients and cooking methods</li>
                        <li>• Upload high-quality images (recommended: 800x600px or larger)</li>
                        <li>• Price competitively based on your target market</li>
                        <li>• Choose the most appropriate category for easy navigation</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection