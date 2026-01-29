@extends('layouts.app')

@section('title', $category->name . ' - Category Details')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 animate-fade-scale">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.categories.index') }}" 
                       class="p-2 bg-gray-200 dark:bg-gray-700 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-all duration-300 transform hover:scale-110">
                        <svg class="w-6 h-6 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-4xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                            {{ $category->name }}
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400 mt-2">
                            Category details and food items
                        </p>
                    </div>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.categories.edit', $category) }}" 
                       class="bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-600 hover:to-orange-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                        Edit Category
                    </a>
                    <a href="{{ route('admin.foods.create') }}?category={{ $category->id }}" 
                       class="bg-gradient-to-r from-green-500 to-teal-500 hover:from-green-600 hover:to-teal-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 animate-glow">
                        Add Food Item
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Category Info Card -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 mb-8 animate-slide-up">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Category Details -->
                <div class="lg:col-span-2">
                    <div class="bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl p-6 text-white mb-6">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center animate-float">
                                <span class="text-3xl">📂</span>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">{{ $category->name }}</h2>
                                <p class="text-purple-100 mt-1">
                                    {{ $category->description ?: 'No description provided' }}
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    @if($category->description)
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Description</h3>
                        <p class="text-gray-600 dark:text-gray-400 leading-relaxed">{{ $category->description }}</p>
                    </div>
                    @endif
                </div>
                
                <!-- Statistics -->
                <div class="space-y-6">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl p-6 text-white text-center animate-glow">
                        <div class="text-3xl font-bold">{{ $category->foods->count() }}</div>
                        <div class="text-blue-100">Food Items</div>
                    </div>
                    
                    <div class="bg-gradient-to-r from-green-500 to-teal-500 rounded-xl p-6 text-white text-center animate-glow" style="animation-delay: 0.2s">
                        <div class="text-3xl font-bold">${{ number_format($category->foods->avg('price') ?? 0, 2) }}</div>
                        <div class="text-green-100">Average Price</div>
                    </div>
                    
                    <div class="bg-gradient-to-r from-yellow-500 to-orange-500 rounded-xl p-6 text-white text-center animate-glow" style="animation-delay: 0.4s">
                        <div class="text-3xl font-bold">${{ number_format($category->foods->sum('price') ?? 0, 2) }}</div>
                        <div class="text-yellow-100">Total Value</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Food Items -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 animate-fade-scale" style="animation-delay: 0.3s">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white">Food Items</h3>
                @if($category->foods->count() > 0)
                <span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 px-3 py-1 rounded-full text-sm font-semibold">
                    {{ $category->foods->count() }} {{ Str::plural('item', $category->foods->count()) }}
                </span>
                @endif
            </div>
            
            @if($category->foods->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($category->foods as $food)
                <div class="group bg-gray-50 dark:bg-gray-700 rounded-2xl p-6 hover:bg-gray-100 dark:hover:bg-gray-600 transition-all duration-500 transform hover:-translate-y-2 hover:shadow-xl animate-fade-scale"
                     style="animation-delay: {{ $loop->index * 0.1 }}s">
                    
                    <!-- Food Image Placeholder -->
                    <div class="w-full h-32 bg-gradient-to-br from-purple-200 to-pink-200 dark:from-purple-800 dark:to-pink-800 rounded-xl mb-4 flex items-center justify-center group-hover:scale-105 transition-transform duration-300">
                        @if($food->image)
                            <img src="{{ asset('storage/' . $food->image) }}" alt="{{ $food->name }}" 
                                 class="w-full h-full object-cover rounded-xl">
                        @else
                            <span class="text-4xl animate-float">🍽️</span>
                        @endif
                    </div>
                    
                    <!-- Food Details -->
                    <div class="space-y-3">
                        <div class="flex items-start justify-between">
                            <h4 class="text-lg font-bold text-gray-900 dark:text-white group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors duration-300">
                                {{ $food->name }}
                            </h4>
                            <span class="bg-gradient-to-r from-green-500 to-teal-500 text-white px-2 py-1 rounded-lg text-sm font-bold">
                                ${{ number_format($food->price, 2) }}
                            </span>
                        </div>
                        
                        @if($food->description)
                        <p class="text-gray-600 dark:text-gray-400 text-sm line-clamp-3">
                            {{ $food->description }}
                        </p>
                        @endif
                        
                        <!-- Action Buttons -->
                        <div class="flex space-x-2 pt-2">
                            <a href="{{ route('admin.foods.show', $food) }}" 
                               class="flex-1 bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 py-2 px-3 rounded-lg text-center text-sm font-semibold hover:bg-blue-200 dark:hover:bg-blue-800 transition-all duration-300">
                                View
                            </a>
                            <a href="{{ route('admin.foods.edit', $food) }}" 
                               class="flex-1 bg-yellow-100 dark:bg-yellow-900 text-yellow-700 dark:text-yellow-300 py-2 px-3 rounded-lg text-center text-sm font-semibold hover:bg-yellow-200 dark:hover:bg-yellow-800 transition-all duration-300">
                                Edit
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <div class="animate-float mb-6">
                    <div class="w-24 h-24 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center mx-auto animate-glow">
                        <span class="text-4xl">🍽️</span>
                    </div>
                </div>
                <h4 class="text-xl font-bold text-gray-600 dark:text-gray-400 mb-2">No Food Items Yet</h4>
                <p class="text-gray-500 dark:text-gray-500 mb-6">
                    Start adding delicious food items to this category
                </p>
                <a href="{{ route('admin.foods.create') }}?category={{ $category->id }}" 
                   class="bg-gradient-to-r from-green-500 to-teal-500 hover:from-green-600 hover:to-teal-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 animate-glow">
                    Add First Food Item
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection