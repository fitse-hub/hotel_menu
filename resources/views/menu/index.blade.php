@extends('layouts.app')

@section('title', 'Our Delicious Menu - Premium Restaurant Experience')

@section('content')
<div x-data="menuApp()" x-init="init()" class="min-h-screen">
    <!-- Hero Section -->
    <section class="relative h-screen flex items-center justify-center overflow-hidden">
        <!-- Animated Background -->
        <div class="absolute inset-0 bg-gradient-to-br from-red-600 via-orange-500 to-pink-600 dark:from-gray-900 dark:via-red-900 dark:to-orange-900"></div>
        <div class="absolute inset-0 bg-black bg-opacity-20"></div>
        
        <!-- Floating Elements -->
        <div class="absolute top-20 left-10 animate-float" style="animation-delay: 0s;">
            <div class="w-20 h-20 bg-white bg-opacity-10 rounded-full blur-xl"></div>
        </div>
        <div class="absolute top-40 right-20 animate-float" style="animation-delay: 2s;">
            <div class="w-32 h-32 bg-orange-300 bg-opacity-20 rounded-full blur-2xl"></div>
        </div>
        <div class="absolute bottom-20 left-1/4 animate-float" style="animation-delay: 4s;">
            <div class="w-24 h-24 bg-red-300 bg-opacity-15 rounded-full blur-xl"></div>
        </div>
        
        <!-- Hero Content -->
        <div class="relative z-10 text-center text-white px-4">
            <h1 class="text-6xl md:text-8xl font-bold mb-6 animate-slide-up">
                <span class="bg-gradient-to-r from-yellow-300 via-orange-300 to-red-300 bg-clip-text text-transparent">
                    Delicious
                </span>
            </h1>
            <p class="text-xl md:text-2xl mb-8 animate-slide-up opacity-90" style="animation-delay: 0.3s;">
                Experience Culinary Excellence Like Never Before
            </p>
            <button @click="scrollToMenu()" class="bg-gradient-to-r from-red-500 to-orange-500 hover:from-red-600 hover:to-orange-600 text-white px-8 py-4 rounded-full text-lg font-semibold transition-all duration-300 transform hover:scale-105 animate-glow animate-slide-up" style="animation-delay: 0.6s;">
                Explore Our Menu
            </button>
        </div>
        
        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </section>



    <!-- Menu Section -->
    <section id="menu" class="py-20 px-4">
        <div class="max-w-7xl mx-auto">
            <!-- Section Header -->
            <div class="text-center mb-16 animate-fade-scale">
                <h2 class="text-5xl font-bold mb-4 bg-gradient-to-r from-red-600 to-orange-600 bg-clip-text text-transparent">
                    Our Exquisite Menu
                </h2>
                <p class="text-xl text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                    Discover a world of flavors crafted with passion and served with love
                </p>
            </div>
            
            <!-- Search Bar -->
            <div class="max-w-3xl mx-auto mb-8 animate-fade-scale">
                <div class="flex items-center gap-4 bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-2 border-2 border-gray-200 dark:border-gray-700 hover:border-red-300 dark:hover:border-red-600 transition-all duration-300">
                    <!-- Search Icon -->
                    <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-r from-red-500 to-orange-500 rounded-xl flex items-center justify-center animate-glow">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    
                    <!-- Search Input -->
                    <div class="flex-1 relative">
                        <input type="text" 
                               x-model="searchQuery"
                               @input="searchFoods()"
                               class="block w-full px-4 py-3 text-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:bg-white dark:focus:bg-gray-600 rounded-lg border border-gray-200 dark:border-gray-600 focus:border-red-300 dark:focus:border-red-500 transition-all duration-300"
                               placeholder="Search for delicious food items...">
                    </div>
                    
                    <!-- Clear Search Button -->
                    <button x-show="searchQuery.length > 0" 
                            @click="clearSearch()"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            class="flex-shrink-0 w-10 h-10 bg-gray-100 dark:bg-gray-700 hover:bg-red-100 dark:hover:bg-red-900 rounded-lg flex items-center justify-center text-gray-400 hover:text-red-500 transition-all duration-200 transform hover:scale-105">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <!-- Quick Search Filters -->
                <div x-show="searchQuery.length === 0" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 transform translate-y-2"
                     x-transition:enter-end="opacity-100 transform translate-y-0"
                     class="flex flex-wrap justify-center gap-3 mt-4">
                    <button @click="searchQuery = 'available:true'; searchFoods()" 
                            class="px-4 py-2 bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 rounded-full text-sm font-medium hover:bg-green-200 dark:hover:bg-green-800 transition-all duration-200 transform hover:scale-105">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Available Only
                    </button>
                    <button @click="searchQuery = 'unavailable:true'; searchFoods()" 
                            class="px-4 py-2 bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 rounded-full text-sm font-medium hover:bg-red-200 dark:hover:bg-red-800 transition-all duration-200 transform hover:scale-105">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18 12M6 6l12 12"></path>
                        </svg>
                        Unavailable Items
                    </button>
                </div>
                
                <!-- Search Results Info -->
                <div x-show="searchQuery.length > 0" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 transform translate-y-2"
                     x-transition:enter-end="opacity-100 transform translate-y-0"
                     class="mt-4 text-center">
                    <p class="text-gray-600 dark:text-gray-400">
                        <span x-show="searchResults.length > 0">
                            <span x-show="searchQuery === 'available:true'">
                                Found <span x-text="searchResults.length" class="font-bold text-green-600"></span> 
                                available item<span x-show="searchResults.length !== 1">s</span>
                            </span>
                            <span x-show="searchQuery === 'unavailable:true'">
                                Found <span x-text="searchResults.length" class="font-bold text-red-600"></span> 
                                unavailable item<span x-show="searchResults.length !== 1">s</span>
                            </span>
                            <span x-show="searchQuery !== 'available:true' && searchQuery !== 'unavailable:true'">
                                Found <span x-text="searchResults.length" class="font-bold text-red-600"></span> 
                                result<span x-show="searchResults.length !== 1">s</span> for 
                                "<span x-text="searchQuery" class="font-semibold text-gray-900 dark:text-white"></span>"
                            </span>
                        </span>
                        <span x-show="searchResults.length === 0">
                            <span x-show="searchQuery === 'available:true'">
                                No available items found
                            </span>
                            <span x-show="searchQuery === 'unavailable:true'">
                                No unavailable items found
                            </span>
                            <span x-show="searchQuery !== 'available:true' && searchQuery !== 'unavailable:true'">
                                No results found for "<span x-text="searchQuery" class="font-semibold text-gray-900 dark:text-white"></span>"
                            </span>
                        </span>
                    </p>
                </div>
            </div>
            
            <!-- Category Filter -->
            <div class="mb-12">
                <!-- Main Categories -->
                <div class="flex flex-wrap justify-center gap-4 mb-6">
                    <button @click="selectedCategory = null; selectedSubCategory = null; clearSearch()" 
                            :class="selectedCategory === null && searchQuery.length === 0 ? 'bg-gradient-to-r from-red-500 to-orange-500 text-white animate-glow' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700'"
                            class="px-6 py-3 rounded-full font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">
                        🍽️ All Items
                    </button>
                    @foreach($categories as $category)
                    <button @click="selectedCategory = {{ $category->id }}; selectedSubCategory = null; clearSearch()" 
                            :class="selectedCategory === {{ $category->id }} && searchQuery.length === 0 ? 'bg-gradient-to-r from-red-500 to-orange-500 text-white animate-glow' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700'"
                            class="px-6 py-3 rounded-full font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg animate-fade-scale"
                            style="animation-delay: {{ $loop->index * 0.1 }}s">
                        📂 {{ $category->name }}
                        @if($category->children->count() > 0)
                            <span class="ml-1 text-xs bg-white bg-opacity-20 px-2 py-1 rounded-full">{{ $category->children->count() }}</span>
                        @endif
                    </button>
                    @endforeach
                </div>
                
                <!-- Subcategories (shown when main category is selected) -->
                @foreach($categories as $category)
                    @if($category->children->count() > 0)
                    <div x-show="selectedCategory === {{ $category->id }} && searchQuery.length === 0" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 transform translate-y-4"
                         x-transition:enter-end="opacity-100 transform translate-y-0"
                         class="flex flex-wrap justify-center gap-3 mb-6 p-4 bg-gray-50 dark:bg-gray-800 rounded-2xl">
                        <div class="w-full text-center mb-3">
                            <span class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ $category->name }} Subcategories:</span>
                        </div>
                        <button @click="selectedSubCategory = null" 
                                :class="selectedSubCategory === null ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white' : 'bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600'"
                                class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-300 transform hover:scale-105 shadow">
                            All {{ $category->name }}
                        </button>
                        @foreach($category->children as $subcategory)
                        <button @click="selectedSubCategory = {{ $subcategory->id }}" 
                                :class="selectedSubCategory === {{ $subcategory->id }} ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white' : 'bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600'"
                                class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-300 transform hover:scale-105 shadow animate-fade-scale"
                                style="animation-delay: {{ $loop->index * 0.05 }}s">
                            └─ {{ $subcategory->name }}
                            <span class="ml-1 text-xs opacity-75">({{ $subcategory->foods->count() }})</span>
                        </button>
                        @endforeach
                    </div>
                    @endif
                @endforeach
            </div>
            
            <!-- Menu Items Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="menu-items-grid">
                @foreach($categories as $category)
                    {{-- Main Category Foods --}}
                    @foreach($category->foods as $food)
                    <div x-show="isItemVisible({{ $food->id }}, {{ $category->id }}, null)"
                         x-transition:enter="transition ease-out duration-700"
                         x-transition:enter-start="opacity-0 transform scale-90 translate-y-12 rotate-3"
                         x-transition:enter-end="opacity-100 transform scale-100 translate-y-0 rotate-0"
                         x-transition:leave="transition ease-in duration-300"
                         x-transition:leave-start="opacity-100 transform scale-100"
                         x-transition:leave-end="opacity-0 transform scale-95"
                         @click="{{ $food->is_available ? 'toggleFoodSelection(' . $food->id . ')' : '' }}"
                         :class="selectedFoods.includes({{ $food->id }}) ? 'ring-4 ring-green-500 bg-green-50 dark:bg-green-900 animate-heartbeat' : 'bg-white dark:bg-gray-800'"
                         class="group rounded-2xl shadow-xl {{ $food->is_available ? 'hover:shadow-2xl transform hover:-translate-y-3 hover:rotate-1 cursor-pointer' : 'opacity-60 grayscale cursor-not-allowed' }} transition-all duration-700 overflow-hidden animate-fade-scale relative hover:z-10"
                         style="animation-delay: {{ ($loop->parent->index * 3 + $loop->index) * 0.15 }}s"
                         data-food-id="{{ $food->id }}"
                         data-food-name="{{ $food->name }}"
                         data-food-price="{{ $food->price }}"
                         data-food-image="{{ $food->image_url }}"
                         data-food-category="{{ $category->name }}"
                         data-category-type="main">
                        
                        <!-- Availability Status Badge -->
                        @if(!$food->is_available)
                        <div class="absolute top-4 right-4 z-20 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold animate-pulse">
                            Not Available
                        </div>
                        @endif
                        
                        <!-- Selection Indicator -->
                        <div x-show="selectedFoods.includes({{ $food->id }})"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 scale-0"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="absolute top-4 {{ $food->is_available ? 'right-4' : 'right-32' }} z-20 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center animate-bounce">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        
                        <!-- Food Image -->
                        <div class="relative h-48 bg-gradient-to-br from-orange-200 to-red-200 dark:from-gray-700 dark:to-gray-600 overflow-hidden">
                            <img src="{{ $food->image_url }}" 
                                 alt="{{ $food->name }}" 
                                 onerror="this.src='{{ asset('images/defaults/food-placeholder.svg') }}'"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 {{ $food->hasCustomImage() ? '' : 'opacity-80' }}">
                            
                            <!-- Price Badge -->
                            <div class="absolute top-4 left-4 bg-gradient-to-r from-red-500 to-orange-500 text-white px-3 py-1 rounded-full font-bold animate-glow">
                                ${{ number_format($food->price, 2) }}
                            </div>
                            
                            <!-- Category Badge -->
                            <div class="absolute bottom-4 left-4 bg-black bg-opacity-50 text-white px-3 py-1 rounded-full text-sm">
                                {{ $category->name }}
                            </div>
                        </div>
                        
                        <!-- Food Details -->
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 text-gray-800 dark:text-white group-hover:text-red-600 dark:group-hover:text-red-400 transition-colors duration-300">
                                {{ $food->name }}
                            </h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-3">
                                {{ $food->description }}
                            </p>
                            
                            <!-- Selection Status -->
                            <div class="flex items-center justify-between">
                                @if($food->is_available)
                                    <span x-show="!selectedFoods.includes({{ $food->id }})" 
                                          class="text-gray-500 dark:text-gray-400 text-sm">
                                        Click to select
                                    </span>
                                    <span x-show="selectedFoods.includes({{ $food->id }})" 
                                          class="text-green-600 dark:text-green-400 text-sm font-semibold flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Selected
                                    </span>
                                @else
                                    <span class="text-red-500 dark:text-red-400 text-sm font-semibold flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18 12M6 6l12 12"></path>
                                        </svg>
                                        Currently Unavailable
                                    </span>
                                @endif
                                <div class="text-lg font-bold {{ $food->is_available ? 'text-red-600' : 'text-gray-400' }} food-price">
                                    ${{ number_format($food->price, 2) }}
                                </div>
                            </div>
                        </div>
                        
                        <!-- Hover Effect Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-red-500 to-transparent opacity-0 group-hover:opacity-20 transition-opacity duration-500 pointer-events-none"></div>
                        
                        <!-- Selected Overlay -->
                        <div x-show="selectedFoods.includes({{ $food->id }})"
                             class="absolute inset-0 bg-gradient-to-t from-green-500 to-transparent opacity-10 pointer-events-none"></div>
                    </div>
                    @endforeach
                    
                    {{-- Subcategory Foods --}}
                    @foreach($category->children as $subcategory)
                        @foreach($subcategory->foods as $food)
                        <div x-show="isItemVisible({{ $food->id }}, {{ $category->id }}, {{ $subcategory->id }})"
                             x-transition:enter="transition ease-out duration-800"
                             x-transition:enter-start="opacity-0 transform scale-85 translate-y-16 translate-x-8 rotate-6"
                             x-transition:enter-end="opacity-100 transform scale-100 translate-y-0 translate-x-0 rotate-0"
                             x-transition:leave="transition ease-in duration-400"
                             x-transition:leave-start="opacity-100 transform scale-100"
                             x-transition:leave-end="opacity-0 transform scale-90 translate-x-8"
                             @click="{{ $food->is_available ? 'toggleFoodSelection(' . $food->id . ')' : '' }}"
                             :class="selectedFoods.includes({{ $food->id }}) ? 'ring-4 ring-green-500 bg-green-50 dark:bg-green-900 animate-heartbeat' : 'bg-white dark:bg-gray-800'"
                             class="group rounded-2xl shadow-xl {{ $food->is_available ? 'hover:shadow-2xl transform hover:-translate-y-4 hover:-rotate-2 cursor-pointer' : 'opacity-60 grayscale cursor-not-allowed' }} transition-all duration-800 overflow-hidden animate-fade-scale relative hover:z-10 subcategory-item"
                             style="animation-delay: {{ ($loop->parent->parent->index * 10 + $loop->parent->index * 5 + $loop->index) * 0.12 }}s"
                             data-food-id="{{ $food->id }}"
                             data-food-name="{{ $food->name }}"
                             data-food-price="{{ $food->price }}"
                             data-food-image="{{ $food->image_url }}"
                             data-food-category="{{ $subcategory->name }}"
                             data-category-type="subcategory"
                             data-subcategory-id="{{ $subcategory->id }}">
                            
                            <!-- Availability Status Badge -->
                            @if(!$food->is_available)
                            <div class="absolute top-4 right-4 z-20 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold animate-pulse">
                                Not Available
                            </div>
                            @endif
                            
                            <!-- Selection Indicator -->
                            <div x-show="selectedFoods.includes({{ $food->id }})"
                                 x-transition:enter="transition ease-out duration-300"
                                 x-transition:enter-start="opacity-0 scale-0"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 class="absolute top-4 {{ $food->is_available ? 'right-4' : 'right-32' }} z-20 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center animate-bounce">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            
                            <!-- Food Image -->
                            <div class="relative h-48 bg-gradient-to-br from-orange-200 to-red-200 dark:from-gray-700 dark:to-gray-600 overflow-hidden">
                                <img src="{{ $food->image_url }}" 
                                     alt="{{ $food->name }}" 
                                     onerror="this.src='{{ asset('images/defaults/food-placeholder.svg') }}'"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 {{ $food->hasCustomImage() ? '' : 'opacity-80' }}">
                                
                                <!-- Price Badge -->
                                <div class="absolute top-4 left-4 bg-gradient-to-r from-red-500 to-orange-500 text-white px-3 py-1 rounded-full font-bold animate-glow">
                                    ${{ number_format($food->price, 2) }}
                                </div>
                                
                                <!-- Category Badge -->
                                <div class="absolute bottom-4 left-4 bg-black bg-opacity-50 text-white px-3 py-1 rounded-full text-sm">
                                    {{ $category->name }} > {{ $subcategory->name }}
                                </div>
                            </div>
                            
                            <!-- Food Details -->
                            <div class="p-6">
                                <h3 class="text-xl font-bold mb-2 text-gray-800 dark:text-white group-hover:text-red-600 dark:group-hover:text-red-400 transition-colors duration-300">
                                    {{ $food->name }}
                                </h3>
                                <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-3">
                                    {{ $food->description }}
                                </p>
                                
                                <!-- Selection Status -->
                                <div class="flex items-center justify-between">
                                    @if($food->is_available)
                                        <span x-show="!selectedFoods.includes({{ $food->id }})" 
                                              class="text-gray-500 dark:text-gray-400 text-sm">
                                            Click to select
                                        </span>
                                        <span x-show="selectedFoods.includes({{ $food->id }})" 
                                              class="text-green-600 dark:text-green-400 text-sm font-semibold flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Selected
                                        </span>
                                    @else
                                        <span class="text-red-500 dark:text-red-400 text-sm font-semibold flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18 12M6 6l12 12"></path>
                                            </svg>
                                            Currently Unavailable
                                        </span>
                                    @endif
                                    <div class="text-lg font-bold {{ $food->is_available ? 'text-red-600' : 'text-gray-400' }} food-price">
                                        ${{ number_format($food->price, 2) }}
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Hover Effect Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-red-500 to-transparent opacity-0 group-hover:opacity-20 transition-opacity duration-500 pointer-events-none"></div>
                            
                            <!-- Selected Overlay -->
                            <div x-show="selectedFoods.includes({{ $food->id }})"
                                 class="absolute inset-0 bg-gradient-to-t from-green-500 to-transparent opacity-10 pointer-events-none"></div>
                        </div>
                        @endforeach
                    @endforeach
                @endforeach
            </div>
            
            <!-- Empty State: No Items in Selected Category -->
            <div x-show="searchQuery.length === 0 && selectedCategory !== null && !hasItemsInCategory(selectedCategory)" 
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 transform scale-95 translate-y-8"
                 x-transition:enter-end="opacity-100 transform scale-100 translate-y-0"
                 class="text-center py-20">
                <div class="animate-float mb-8">
                    <div class="w-32 h-32 bg-gradient-to-r from-orange-400 to-red-500 rounded-full flex items-center justify-center mx-auto shadow-2xl">
                        <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </div>
                </div>
                <h3 class="text-3xl font-bold text-gray-600 dark:text-gray-400 mb-4">No Items in This Category</h3>
                <p class="text-xl text-gray-500 dark:text-gray-500 mb-8 max-w-md mx-auto">
                    This category doesn't have any food items yet. Our chefs are working on adding delicious options!
                </p>
                <button @click="selectedCategory = null" 
                        class="bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 animate-glow">
                    View All Categories
                </button>
            </div>

            <!-- Empty State: All Items Unavailable in Category -->
            <div x-show="searchQuery.length === 0 && selectedCategory !== null && hasItemsInCategory(selectedCategory) && !hasAvailableItemsInCategory(selectedCategory)" 
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 transform scale-95 translate-y-8"
                 x-transition:enter-end="opacity-100 transform scale-100 translate-y-0"
                 class="text-center py-20">
                <div class="animate-float mb-8">
                    <div class="w-32 h-32 bg-gradient-to-r from-gray-400 to-gray-600 rounded-full flex items-center justify-center mx-auto shadow-2xl">
                        <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18 12M6 6l12 12"></path>
                        </svg>
                    </div>
                </div>
                <h3 class="text-3xl font-bold text-gray-600 dark:text-gray-400 mb-4">All Items Currently Unavailable</h3>
                <p class="text-xl text-gray-500 dark:text-gray-500 mb-8 max-w-md mx-auto">
                    All items in this category are temporarily unavailable. Please check other categories or try again later.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button @click="selectedCategory = null" 
                            class="bg-gradient-to-r from-blue-500 to-purple-500 hover:from-blue-600 hover:to-purple-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 animate-glow">
                        Browse All Categories
                    </button>
                    <button @click="showOnlyAvailable()" 
                            class="bg-gradient-to-r from-green-500 to-teal-500 hover:from-green-600 hover:to-teal-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 animate-glow">
                        Show Available Items
                    </button>
                </div>
            </div>

            <!-- Empty State: No Search Results -->
            <div x-show="searchQuery.length > 0 && searchResults.length === 0" 
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 transform scale-95 translate-y-8"
                 x-transition:enter-end="opacity-100 transform scale-100 translate-y-0"
                 class="text-center py-20">
                <div class="animate-float mb-8">
                    <div class="w-32 h-32 bg-gradient-to-r from-purple-400 to-pink-500 rounded-full flex items-center justify-center mx-auto shadow-2xl">
                        <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
                <h3 class="text-3xl font-bold text-gray-600 dark:text-gray-400 mb-4">No Results Found</h3>
                <p class="text-xl text-gray-500 dark:text-gray-500 mb-8 max-w-md mx-auto">
                    We couldn't find any items matching "<span x-text="searchQuery" class="font-semibold text-gray-700 dark:text-gray-300"></span>"
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button @click="clearSearch()" 
                            class="bg-gradient-to-r from-red-500 to-orange-500 hover:from-red-600 hover:to-orange-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 animate-glow">
                        Clear Search
                    </button>
                    <button @click="showPopularItems()" 
                            class="bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-600 hover:to-indigo-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 animate-glow">
                        Browse Popular Items
                    </button>
                </div>
            </div>

            <!-- Empty State: Completely Empty Menu -->
            @if($categories->isEmpty() || $categories->every(fn($cat) => $cat->foods->isEmpty()))
            <div x-show="searchQuery.length === 0 && selectedCategory === null" 
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 transform scale-95 translate-y-8"
                 x-transition:enter-end="opacity-100 transform scale-100 translate-y-0"
                 class="text-center py-20">
                <div class="animate-float mb-8">
                    <div class="w-40 h-40 bg-gradient-to-r from-indigo-400 via-purple-500 to-pink-500 rounded-full flex items-center justify-center mx-auto shadow-2xl">
                        <span class="text-6xl">🍽️</span>
                    </div>
                </div>
                <h3 class="text-4xl font-bold text-gray-600 dark:text-gray-400 mb-4">Menu Coming Soon</h3>
                <p class="text-xl text-gray-500 dark:text-gray-500 mb-8 max-w-lg mx-auto">
                    Our talented chefs are crafting an extraordinary culinary experience just for you. Stay tuned for something amazing!
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button class="bg-gradient-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 animate-glow">
                        Notify Me When Ready
                    </button>
                    <button class="bg-gradient-to-r from-green-500 to-teal-500 hover:from-green-600 hover:to-teal-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                        Learn About Us
                    </button>
                </div>
            </div>
            @endif

            <!-- Empty State: No Items in Selected Category -->
            <div x-show="searchQuery.length === 0 && selectedCategory !== null && !hasItemsInCategory(selectedCategory)" 
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0 transform scale-90 translate-y-12 rotateX(15deg)"
                 x-transition:enter-end="opacity-100 transform scale-100 translate-y-0 rotateX(0deg)"
                 class="empty-state-container text-center">
                <div class="animate-float mb-8">
                    <div class="empty-state-icon category-empty w-40 h-40 rounded-full flex items-center justify-center mx-auto">
                        <div class="relative">
                            <svg class="w-20 h-20 text-white animate-wiggle" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            <div class="absolute -top-2 -right-2 w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center animate-bounce">
                                <span class="text-lg">🍽️</span>
                            </div>
                        </div>
                    </div>
                </div>
                <h3 class="text-4xl font-bold text-gray-700 dark:text-gray-300 mb-4 animate-staggered-slide">
                    Category Under Construction
                </h3>
                <p class="text-xl text-gray-600 dark:text-gray-400 mb-8 max-w-lg mx-auto leading-relaxed">
                    Our culinary team is crafting amazing dishes for this category. 
                    <span class="font-semibold text-orange-600 dark:text-orange-400">Stay tuned</span> for mouth-watering additions!
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button @click="selectedCategory = null" 
                            class="bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 animate-morph-glow">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                        </svg>
                        Explore All Categories
                    </button>
                    <button class="bg-gradient-to-r from-blue-500 to-purple-500 hover:from-blue-600 hover:to-purple-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4 19h6v-2H4v2zM4 15h8v-2H4v2zM4 11h10V9H4v2z"></path>
                        </svg>
                        Get Notified
                    </button>
                </div>
            </div>
            
            <!-- Empty State: All Items Unavailable in Category -->
            <div x-show="searchQuery.length === 0 && selectedCategory !== null && hasItemsInCategory(selectedCategory) && !hasAvailableItemsInCategory(selectedCategory)" 
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0 transform scale-90 translate-y-12 rotateX(15deg)"
                 x-transition:enter-end="opacity-100 transform scale-100 translate-y-0 rotateX(0deg)"
                 class="empty-state-container text-center">
                <div class="animate-subcategory-float mb-8">
                    <div class="empty-state-icon unavailable-empty w-40 h-40 rounded-full flex items-center justify-center mx-auto">
                        <div class="relative">
                            <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18 12M6 6l12 12"></path>
                            </svg>
                            <div class="absolute -top-3 -right-3 w-10 h-10 bg-red-500 rounded-full flex items-center justify-center animate-pulse">
                                <span class="text-xl">⏰</span>
                            </div>
                        </div>
                    </div>
                </div>
                <h3 class="text-4xl font-bold text-gray-700 dark:text-gray-300 mb-4 animate-staggered-slide">
                    Temporarily Unavailable
                </h3>
                <p class="text-xl text-gray-600 dark:text-gray-400 mb-8 max-w-lg mx-auto leading-relaxed">
                    Our kitchen is currently preparing fresh ingredients for this category. 
                    <span class="font-semibold text-red-600 dark:text-red-400">Check back soon</span> or explore other delicious options!
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button @click="selectedCategory = null" 
                            class="bg-gradient-to-r from-blue-500 to-purple-500 hover:from-blue-600 hover:to-purple-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 animate-morph-glow">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                        </svg>
                        Browse All Categories
                    </button>
                    <button @click="showOnlyAvailable()" 
                            class="bg-gradient-to-r from-green-500 to-teal-500 hover:from-green-600 hover:to-teal-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Show Available Items
                    </button>
                </div>
            </div>
            
            <!-- Empty State: No Available Items in Search -->
            <div x-show="searchQuery.length > 0 && searchResults.length > 0 && !hasAvailableSearchResults()" 
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0 transform scale-90 translate-y-12 rotateX(15deg)"
                 x-transition:enter-end="opacity-100 transform scale-100 translate-y-0 rotateX(0deg)"
                 class="empty-state-container text-center">
                <div class="animate-float mb-8">
                    <div class="empty-state-icon unavailable-empty w-40 h-40 rounded-full flex items-center justify-center mx-auto">
                        <div class="relative">
                            <svg class="w-20 h-20 text-white animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                            <div class="absolute -top-3 -right-3 w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center animate-bounce">
                                <span class="text-xl">🔍</span>
                            </div>
                        </div>
                    </div>
                </div>
                <h3 class="text-4xl font-bold text-gray-700 dark:text-gray-300 mb-4 animate-staggered-slide">
                    Found But Unavailable
                </h3>
                <p class="text-xl text-gray-600 dark:text-gray-400 mb-8 max-w-lg mx-auto leading-relaxed">
                    Great news! We found items matching 
                    <span class="font-bold text-orange-600 dark:text-orange-400 px-2 py-1 bg-orange-100 dark:bg-orange-900 rounded-lg" x-text="searchQuery"></span>, 
                    but they're currently being prepared in our kitchen.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button @click="clearSearch()" 
                            class="bg-gradient-to-r from-red-500 to-orange-500 hover:from-red-600 hover:to-orange-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 animate-morph-glow">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Clear Search
                    </button>
                    <button @click="searchAvailableOnly()" 
                            class="bg-gradient-to-r from-green-500 to-teal-500 hover:from-green-600 hover:to-teal-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Find Available Items
                    </button>
                </div>
            </div>
            
            <!-- Empty State: No Search Results -->
            <div x-show="searchQuery.length > 0 && searchResults.length === 0" 
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0 transform scale-90 translate-y-12 rotateX(15deg)"
                 x-transition:enter-end="opacity-100 transform scale-100 translate-y-0 rotateX(0deg)"
                 class="empty-state-container text-center">
                <div class="animate-subcategory-float mb-8">
                    <div class="empty-state-icon search-empty w-40 h-40 rounded-full flex items-center justify-center mx-auto">
                        <div class="relative">
                            <svg class="w-20 h-20 text-white animate-spin" style="animation-duration: 3s;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <div class="absolute -top-3 -right-3 w-10 h-10 bg-purple-500 rounded-full flex items-center justify-center animate-bounce">
                                <span class="text-xl">❓</span>
                            </div>
                        </div>
                    </div>
                </div>
                <h3 class="text-4xl font-bold text-gray-700 dark:text-gray-300 mb-4 animate-staggered-slide">
                    No Matches Found
                </h3>
                <p class="text-xl text-gray-600 dark:text-gray-400 mb-8 max-w-lg mx-auto leading-relaxed">
                    We searched high and low but couldn't find anything matching 
                    <span class="font-bold text-purple-600 dark:text-purple-400 px-2 py-1 bg-purple-100 dark:bg-purple-900 rounded-lg" x-text="searchQuery"></span>. 
                    <span class="block mt-2 text-lg">Try a different search term or explore our categories!</span>
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button @click="clearSearch()" 
                            class="bg-gradient-to-r from-red-500 to-orange-500 hover:from-red-600 hover:to-orange-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 animate-morph-glow">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Clear Search
                    </button>
                    <button @click="showPopularItems()" 
                            class="bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-600 hover:to-indigo-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        Browse Popular Items
                    </button>
                </div>
            </div>
            
            <!-- Empty State: No Items in Selected Subcategory -->
            <div x-show="searchQuery.length === 0 && selectedSubCategory !== null && !hasItemsInSubcategory(selectedSubCategory)" 
                 x-transition:enter="transition ease-out duration-800"
                 x-transition:enter-start="opacity-0 transform scale-85 translate-y-16 rotateY(25deg)"
                 x-transition:enter-end="opacity-100 transform scale-100 translate-y-0 rotateY(0deg)"
                 class="empty-state-container text-center">
                <div class="animate-cascade-in mb-8">
                    <div class="empty-state-icon category-empty w-36 h-36 rounded-full flex items-center justify-center mx-auto">
                        <div class="relative">
                            <svg class="w-18 h-18 text-white animate-wiggle" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            <div class="absolute -top-2 -right-2 w-8 h-8 bg-indigo-400 rounded-full flex items-center justify-center animate-pulse">
                                <span class="text-lg">📂</span>
                            </div>
                        </div>
                    </div>
                </div>
                <h3 class="text-3xl font-bold text-gray-700 dark:text-gray-300 mb-4 animate-elastic-bounce">
                    Subcategory In Development
                </h3>
                <p class="text-lg text-gray-600 dark:text-gray-400 mb-8 max-w-md mx-auto leading-relaxed">
                    This subcategory is being stocked with delicious items. 
                    <span class="font-semibold text-indigo-600 dark:text-indigo-400">Check back soon</span> or explore the main category!
                </p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <button @click="selectedSubCategory = null" 
                            class="bg-gradient-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
                        </svg>
                        Back to Category
                    </button>
                    <button @click="selectedCategory = null; selectedSubCategory = null" 
                            class="bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105">
                        View All Items
                    </button>
                </div>
            </div>

            <!-- Empty State: Completely Empty Menu -->
            @if($categories->isEmpty() || $categories->every(fn($cat) => $cat->foods->isEmpty()))
            <div x-show="searchQuery.length === 0 && selectedCategory === null" 
                 x-transition:enter="transition ease-out duration-800"
                 x-transition:enter-start="opacity-0 transform scale-80 translate-y-20 rotateX(30deg)"
                 x-transition:enter-end="opacity-100 transform scale-100 translate-y-0 rotateX(0deg)"
                 class="empty-state-container text-center">
                <div class="animate-float mb-8">
                    <div class="empty-state-icon w-48 h-48 rounded-full flex items-center justify-center mx-auto">
                        <div class="relative">
                            <span class="text-8xl animate-bounce">🍽️</span>
                            <div class="absolute -top-4 -right-4 w-12 h-12 bg-yellow-400 rounded-full flex items-center justify-center animate-spin" style="animation-duration: 4s;">
                                <span class="text-2xl">✨</span>
                            </div>
                            <div class="absolute -bottom-2 -left-2 w-10 h-10 bg-green-400 rounded-full flex items-center justify-center animate-pulse">
                                <span class="text-xl">👨‍🍳</span>
                            </div>
                        </div>
                    </div>
                </div>
                <h3 class="text-5xl font-bold text-gray-700 dark:text-gray-300 mb-6 animate-staggered-slide">
                    Culinary Magic in Progress
                </h3>
                <p class="text-2xl text-gray-600 dark:text-gray-400 mb-10 max-w-2xl mx-auto leading-relaxed">
                    Our world-class chefs are crafting an 
                    <span class="font-bold text-purple-600 dark:text-purple-400">extraordinary culinary experience</span> 
                    just for you. Every dish will be a masterpiece!
                </p>
                <div class="flex flex-col sm:flex-row gap-6 justify-center">
                    <button class="bg-gradient-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 text-white px-10 py-5 rounded-xl text-lg font-semibold transition-all duration-300 transform hover:scale-105 animate-morph-glow">
                        <svg class="w-6 h-6 inline mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4 19h6v-2H4v2zM4 15h8v-2H4v2zM4 11h10V9H4v2z"></path>
                        </svg>
                        Get Notified First
                    </button>
                    <button class="bg-gradient-to-r from-green-500 to-teal-500 hover:from-green-600 hover:to-teal-600 text-white px-10 py-5 rounded-xl text-lg font-semibold transition-all duration-300 transform hover:scale-105">
                        <svg class="w-6 h-6 inline mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Learn About Us
                    </button>
                </div>
            </div>
            @endif
            
            <!-- Empty State: All Items Unavailable (Global) -->
            @if($categories->isNotEmpty() && $categories->some(fn($cat) => $cat->foods->isNotEmpty()) && $categories->every(fn($cat) => $cat->foods->every(fn($food) => !$food->is_available)))
            <div x-show="searchQuery.length === 0 && selectedCategory === null" 
                 x-transition:enter="transition ease-out duration-800"
                 x-transition:enter-start="opacity-0 transform scale-80 translate-y-20 rotateX(30deg)"
                 x-transition:enter-end="opacity-100 transform scale-100 translate-y-0 rotateX(0deg)"
                 class="empty-state-container text-center">
                <div class="animate-subcategory-float mb-8">
                    <div class="empty-state-icon unavailable-empty w-48 h-48 rounded-full flex items-center justify-center mx-auto">
                        <div class="relative">
                            <svg class="w-24 h-24 text-white animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div class="absolute -top-4 -right-4 w-12 h-12 bg-red-500 rounded-full flex items-center justify-center animate-bounce">
                                <span class="text-2xl">⏰</span>
                            </div>
                            <div class="absolute -bottom-2 -left-2 w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center animate-spin" style="animation-duration: 3s;">
                                <span class="text-xl">🔄</span>
                            </div>
                        </div>
                    </div>
                </div>
                <h3 class="text-5xl font-bold text-gray-700 dark:text-gray-300 mb-6 animate-staggered-slide">
                    Kitchen Refresh in Progress
                </h3>
                <p class="text-2xl text-gray-600 dark:text-gray-400 mb-10 max-w-2xl mx-auto leading-relaxed">
                    We're currently updating our entire menu with 
                    <span class="font-bold text-orange-600 dark:text-orange-400">fresh ingredients</span> 
                    and <span class="font-bold text-red-600 dark:text-red-400">exciting new recipes</span>. 
                    The wait will be worth it!
                </p>
                <div class="flex flex-col sm:flex-row gap-6 justify-center">
                    <button class="bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white px-10 py-5 rounded-xl text-lg font-semibold transition-all duration-300 transform hover:scale-105 animate-morph-glow">
                        <svg class="w-6 h-6 inline mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4 19h6v-2H4v2zM4 15h8v-2H4v2zM4 11h10V9H4v2z"></path>
                        </svg>
                        Get Reopening Alert
                    </button>
                    <button class="bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-600 hover:to-indigo-600 text-white px-10 py-5 rounded-xl text-lg font-semibold transition-all duration-300 transform hover:scale-105">
                        <svg class="w-6 h-6 inline mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        Contact Us
                    </button>
                </div>
            </div>
            @endif
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-gradient-to-r from-red-50 to-orange-50 dark:from-gray-800 dark:to-gray-900">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4 bg-gradient-to-r from-red-600 to-orange-600 bg-clip-text text-transparent">
                    Why Choose Delicious?
                </h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center group animate-fade-scale">
                    <div class="w-20 h-20 bg-gradient-to-r from-red-500 to-orange-500 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300 animate-glow">
                        <span class="text-3xl">👨‍🍳</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-gray-800 dark:text-white">Expert Chefs</h3>
                    <p class="text-gray-600 dark:text-gray-400">World-class chefs with decades of culinary expertise</p>
                </div>
                
                <div class="text-center group animate-fade-scale" style="animation-delay: 0.2s">
                    <div class="w-20 h-20 bg-gradient-to-r from-red-500 to-orange-500 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300 animate-glow">
                        <span class="text-3xl">🌟</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-gray-800 dark:text-white">Premium Quality</h3>
                    <p class="text-gray-600 dark:text-gray-400">Only the finest ingredients sourced globally</p>
                </div>
                
                <div class="text-center group animate-fade-scale" style="animation-delay: 0.4s">
                    <div class="w-20 h-20 bg-gradient-to-r from-red-500 to-orange-500 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300 animate-glow">
                        <span class="text-3xl">🚀</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-gray-800 dark:text-white">Fast Delivery</h3>
                    <p class="text-gray-600 dark:text-gray-400">Quick and reliable delivery to your doorstep</p>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
function menuApp() {
    return {
        selectedCategory: null,
        selectedSubCategory: null,
        selectedFoods: [],
        searchQuery: '',
        searchResults: [],
        
        // Food data for search and availability
        foodData: {
            @foreach($categories as $category)
                @foreach($category->foods as $food)
                {{ $food->id }}: {
                    name: '{{ addslashes($food->name) }}',
                    category: '{{ addslashes($category->name) }}',
                    categoryId: {{ $category->id }},
                    subcategoryId: null,
                    description: '{{ addslashes($food->description) }}',
                    isAvailable: {{ $food->is_available ? 'true' : 'false' }}
                },
                @endforeach
                @foreach($category->children as $subcategory)
                    @foreach($subcategory->foods as $food)
                    {{ $food->id }}: {
                        name: '{{ addslashes($food->name) }}',
                        category: '{{ addslashes($category->name) }} > {{ addslashes($subcategory->name) }}',
                        categoryId: {{ $category->id }},
                        subcategoryId: {{ $subcategory->id }},
                        description: '{{ addslashes($food->description) }}',
                        isAvailable: {{ $food->is_available ? 'true' : 'false' }}
                    },
                    @endforeach
                @endforeach
            @endforeach
        },
        
        scrollToMenu() {
            document.getElementById('menu').scrollIntoView({ 
                behavior: 'smooth',
                block: 'start'
            });
        },
        
        toggleFoodSelection(foodId) {
            // Check if food is available
            if (!this.foodData[foodId]?.isAvailable) {
                return; // Don't allow selection of unavailable items
            }
            
            const index = this.selectedFoods.indexOf(foodId);
            if (index > -1) {
                // Remove from selection
                this.selectedFoods.splice(index, 1);
            } else {
                // Add to selection
                this.selectedFoods.push(foodId);
            }
        },
        
        // Initialize component
        init() {
            this.loadSelectedItems();
            
            // Listen for panel toggle from navigation
            window.addEventListener('toggle-selected-panel', () => {
                this.showSelectedPanel = true;
            });
        },
        
        // Selected Items Panel Methods
        toggleSelectedPanel() {
            this.showSelectedPanel = !this.showSelectedPanel;
        },
        
        closeSelectedPanel() {
            this.showSelectedPanel = false;
        },
        
        addToSelection(foodId) {
            const food = this.foodData[foodId];
            if (!food || !food.isAvailable) return;
            
            // Check if item already exists
            const existingItem = this.selectedItems.find(item => item.id === foodId);
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                const foodElement = document.querySelector(`[data-food-id="${foodId}"]`);
                this.selectedItems.push({
                    id: foodId,
                    name: food.name,
                    category: food.category,
                    price: parseFloat(foodElement?.dataset.foodPrice || 0),
                    image: foodElement?.dataset.foodImage || '{{ asset("images/defaults/food-placeholder.svg") }}',
                    quantity: 1
                });
            }
            this.saveSelectedItems();
        },
        
        removeFromSelection(foodId) {
            const index = this.selectedItems.findIndex(item => item.id === foodId);
            if (index > -1) {
                this.selectedItems.splice(index, 1);
                this.saveSelectedItems();
            }
        },
        
        increaseQuantity(foodId) {
            const item = this.selectedItems.find(item => item.id === foodId);
            if (item) {
                item.quantity += 1;
                this.saveSelectedItems();
            }
        },
        
        decreaseQuantity(foodId) {
            const item = this.selectedItems.find(item => item.id === foodId);
            if (item) {
                if (item.quantity > 1) {
                    item.quantity -= 1;
                } else {
                    this.removeFromSelection(foodId);
                    // Also remove from selectedFoods array
                    const foodIndex = this.selectedFoods.indexOf(foodId);
                    if (foodIndex > -1) {
                        this.selectedFoods.splice(foodIndex, 1);
                    }
                }
                this.saveSelectedItems();
            }
        },
        
        clearAllSelections() {
            this.selectedItems = [];
            this.selectedFoods = [];
            this.saveSelectedItems();
        },
        
        getTotalPrice() {
            return this.selectedItems.reduce((total, item) => {
                return total + (item.price * item.quantity);
            }, 0);
        },
        
        getTotalItemCount() {
            return this.selectedItems.reduce((total, item) => {
                return total + item.quantity;
            }, 0);
        },
        
        // Local Storage Methods
        saveSelectedItems() {
            try {
                localStorage.setItem('restaurant_selected_items', JSON.stringify(this.selectedItems));
                localStorage.setItem('restaurant_selected_foods', JSON.stringify(this.selectedFoods));
            } catch (error) {
                console.warn('Could not save to localStorage:', error);
            }
        },
        
        loadSelectedItems() {
            try {
                const savedItems = localStorage.getItem('restaurant_selected_items');
                const savedFoods = localStorage.getItem('restaurant_selected_foods');
                
                if (savedItems) {
                    this.selectedItems = JSON.parse(savedItems);
                }
                if (savedFoods) {
                    this.selectedFoods = JSON.parse(savedFoods);
                }
            } catch (error) {
                console.warn('Could not load from localStorage:', error);
                this.selectedItems = [];
                this.selectedFoods = [];
            }
        },
        
        // Share selection functionality
        shareSelection() {
            if (this.selectedItems.length === 0) return;
            
            const selectionText = this.selectedItems.map(item => 
                `${item.name} (x${item.quantity}) - $${(item.price * item.quantity).toFixed(2)}`
            ).join('\n');
            
            const totalPrice = this.getTotalPrice().toFixed(2);
            const shareText = `My Delicious Restaurant Selection:\n\n${selectionText}\n\nTotal: $${totalPrice}\n\nCheck out the menu at: ${window.location.origin}`;
            
            if (navigator.share) {
                navigator.share({
                    title: 'My Restaurant Selection',
                    text: shareText,
                    url: window.location.origin
                }).catch(console.error);
            } else {
                // Fallback: copy to clipboard
                navigator.clipboard.writeText(shareText).then(() => {
                    // Show success message
                    const toast = document.createElement('div');
                    toast.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-slide-in-right';
                    toast.textContent = 'Selection copied to clipboard!';
                    document.body.appendChild(toast);
                    
                    setTimeout(() => {
                        toast.remove();
                    }, 3000);
                }).catch(() => {
                    // Final fallback: show text in alert
                    alert(shareText);
                });
            }
        },
        
        searchFoods() {
            if (this.searchQuery.length === 0) {
                this.searchResults = [];
                return;
            }
            
            const query = this.searchQuery.toLowerCase();
            this.searchResults = [];
            
            // Handle special search commands
            if (query === 'available:true') {
                // Show only available items
                Object.keys(this.foodData).forEach(foodId => {
                    const food = this.foodData[foodId];
                    if (food.isAvailable) {
                        this.searchResults.push(parseInt(foodId));
                    }
                });
                return;
            }
            
            if (query === 'unavailable:true') {
                // Show only unavailable items
                Object.keys(this.foodData).forEach(foodId => {
                    const food = this.foodData[foodId];
                    if (!food.isAvailable) {
                        this.searchResults.push(parseInt(foodId));
                    }
                });
                return;
            }
            
            // Regular search through all food items
            Object.keys(this.foodData).forEach(foodId => {
                const food = this.foodData[foodId];
                const nameMatch = food.name.toLowerCase().includes(query);
                const descriptionMatch = food.description.toLowerCase().includes(query);
                const categoryMatch = food.category.toLowerCase().includes(query);
                
                if (nameMatch || descriptionMatch || categoryMatch) {
                    this.searchResults.push(parseInt(foodId));
                }
            });
        },
        
        clearSearch() {
            this.searchQuery = '';
            this.searchResults = [];
        },
        
        isItemVisible(foodId, categoryId, subcategoryId = null) {
            // If searching, show only search results
            if (this.searchQuery.length > 0) {
                return this.searchResults.includes(foodId);
            }
            
            // If no category filter is active, show all items
            if (this.selectedCategory === null) {
                return true;
            }
            
            // If main category is selected but no subcategory
            if (this.selectedCategory === categoryId && this.selectedSubCategory === null) {
                return true; // Show all items from this main category and its subcategories
            }
            
            // If subcategory is selected, show only items from that subcategory
            if (this.selectedSubCategory !== null && subcategoryId !== null) {
                return this.selectedSubCategory === subcategoryId;
            }
            
            // If subcategory is selected but this item is from main category, don't show
            if (this.selectedSubCategory !== null && subcategoryId === null) {
                return false;
            }
            
            // Default: show if main category matches
            return this.selectedCategory === categoryId;
        },
        
        // Check if a category has any items (including subcategories)
        hasItemsInCategory(categoryId) {
            return Object.values(this.foodData).some(food => food.categoryId === categoryId);
        },
        
        // Check if a category has any available items (including subcategories)
        hasAvailableItemsInCategory(categoryId) {
            return Object.values(this.foodData).some(food => 
                food.categoryId === categoryId && food.isAvailable
            );
        },
        
        // Check if search results have any available items
        hasAvailableSearchResults() {
            return this.searchResults.some(foodId => 
                this.foodData[foodId]?.isAvailable
            );
        },
        
        // Check if a category has any items (including subcategories)
        hasItemsInCategory(categoryId) {
            return Object.values(this.foodData).some(food => food.categoryId === categoryId);
        },
        
        // Check if a category has any available items (including subcategories)
        hasAvailableItemsInCategory(categoryId) {
            return Object.values(this.foodData).some(food => 
                food.categoryId === categoryId && food.isAvailable
            );
        },
        
        // Check if a subcategory has any items
        hasItemsInSubcategory(subcategoryId) {
            return Object.values(this.foodData).some(food => food.subcategoryId === subcategoryId);
        },
        
        // Check if a subcategory has any available items
        hasAvailableItemsInSubcategory(subcategoryId) {
            return Object.values(this.foodData).some(food => 
                food.subcategoryId === subcategoryId && food.isAvailable
            );
        },
        
        // Show only available items (clear filters and search)
        showOnlyAvailable() {
            this.clearSearch();
            this.selectedCategory = null;
        },
        
        // Search only in available items
        searchAvailableOnly() {
            this.searchQuery = 'available:true';
            this.searchFoods();
        },
        
        // Show popular/featured items
        showPopularItems() {
            this.clearSearch();
            this.selectedCategory = null;
        },
        
        // Show only available items (clear filters and search)
        showOnlyAvailable() {
            this.clearSearch();
            this.selectedCategory = null;
        }
    }
}
</script>
@endsection