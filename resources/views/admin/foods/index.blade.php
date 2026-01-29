@extends('layouts.app')

@section('title', 'Manage Foods - Admin Dashboard')

@section('content')
<div x-data="foodsApp()" class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8 animate-fade-scale">
            <div>
                <h1 class="text-4xl font-bold bg-gradient-to-r from-green-600 to-teal-600 bg-clip-text text-transparent">
                    Foods Management
                </h1>
                <p class="text-gray-600 dark:text-gray-400 mt-2">
                    Manage your delicious menu items
                </p>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('admin.dashboard') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                    Back to Dashboard
                </a>
                <a href="{{ route('admin.foods.create') }}" 
                   class="bg-gradient-to-r from-green-500 to-teal-500 hover:from-green-600 hover:to-teal-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 animate-glow">
                    Add New Food
                </a>
            </div>
        </div>
        
        <!-- Success Message -->
        @if(session('success'))
        <div class="mb-6 bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-600 text-green-700 dark:text-green-300 px-6 py-4 rounded-xl animate-fade-scale">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                {{ session('success') }}
            </div>
        </div>
        @endif
        
        <!-- Image Optimization Success Message -->
        @if(session('image_optimization'))
        <div class="mb-6 bg-blue-100 dark:bg-blue-900 border border-blue-400 dark:border-blue-600 text-blue-700 dark:text-blue-300 px-6 py-4 rounded-xl animate-fade-scale">
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <div>
                    <p class="font-semibold mb-1">🚀 Image Optimization Complete!</p>
                    <p class="text-sm">{{ session('image_optimization') }}</p>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Foods Grid -->
        @if($foods->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($foods as $food)
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden animate-fade-scale group"
                 style="animation-delay: {{ $loop->index * 0.1 }}s">
                
                <!-- Food Image -->
                <div class="relative h-48 bg-gradient-to-br from-green-200 to-teal-200 dark:from-green-800 dark:to-teal-800 overflow-hidden">
                    <img src="{{ $food->image_url }}" 
                         alt="{{ $food->name }}" 
                         onerror="this.src='{{ asset('images/defaults/food-placeholder.svg') }}'"
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 {{ $food->hasCustomImage() ? '' : 'opacity-80' }}">
                    
                    @if(!$food->hasCustomImage())
                    <div class="absolute bottom-2 left-2 bg-black bg-opacity-50 text-white px-2 py-1 rounded text-xs">
                        Default Image
                    </div>
                    @else
                    <div class="absolute bottom-2 left-2 bg-gradient-to-r from-blue-500 to-indigo-500 text-white px-2 py-1 rounded text-xs font-semibold animate-glow">
                        ✨ Optimized
                    </div>
                    @endif
                    
                    <!-- Price Badge -->
                    <div class="absolute top-4 right-4 bg-gradient-to-r from-green-500 to-teal-500 text-white px-3 py-1 rounded-full font-bold animate-glow">
                        ${{ number_format($food->price, 2) }}
                    </div>
                    
                    <!-- Category Badge -->
                    <div class="absolute top-4 left-4 bg-black bg-opacity-50 text-white px-3 py-1 rounded-full text-sm">
                        {{ $food->category->name }}
                    </div>
                </div>
                
                <!-- Food Details -->
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2 text-gray-800 dark:text-white group-hover:text-green-600 dark:group-hover:text-green-400 transition-colors duration-300">
                        {{ $food->name }}
                    </h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-3">
                        {{ $food->description }}
                    </p>
                    
                    <!-- Food Meta -->
                    <div class="flex items-center justify-between mb-4 text-sm text-gray-500 dark:text-gray-400">
                        <span>Category: {{ $food->category->name }}</span>
                        <span>{{ $food->created_at->format('M d, Y') }}</span>
                    </div>
                    
                    <!-- Availability Status -->
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Status:</span>
                        @if($food->is_available)
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Available
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Not Available
                            </span>
                        @endif
                    </div>
                    
                    <!-- Image Status -->
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Image:</span>
                        @if($food->hasCustomImage())
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Custom Image
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m0 0V1a1 1 0 011-1h2a1 1 0 011 1v18a1 1 0 01-1 1H4a1 1 0 01-1-1V1a1 1 0 011-1h2a1 1 0 011 1v3m0 0h8m-8 0V1"></path>
                                </svg>
                                Default Image
                            </span>
                        @endif
                    </div>
                    
                    <!-- Quick Toggle Availability -->
                    <div class="mb-4">
                        <form method="POST" action="{{ route('admin.foods.toggle-availability', $food) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" 
                                    class="w-full py-2 px-4 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 {{ $food->is_available ? 'bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 hover:bg-red-200 dark:hover:bg-red-800' : 'bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 hover:bg-green-200 dark:hover:bg-green-800' }}">
                                {{ $food->is_available ? 'Mark Unavailable' : 'Mark Available' }}
                            </button>
                        </form>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.foods.show', $food) }}" 
                           class="flex-1 bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 py-2 px-4 rounded-lg text-center font-semibold hover:bg-blue-200 dark:hover:bg-blue-800 transition-all duration-300 transform hover:scale-105">
                            View
                        </a>
                        <a href="{{ route('admin.foods.edit', $food) }}" 
                           class="flex-1 bg-yellow-100 dark:bg-yellow-900 text-yellow-700 dark:text-yellow-300 py-2 px-4 rounded-lg text-center font-semibold hover:bg-yellow-200 dark:hover:bg-yellow-800 transition-all duration-300 transform hover:scale-105">
                            Edit
                        </a>
                        <button @click="deleteFood({{ $food->id }}, '{{ $food->name }}')" 
                                class="flex-1 bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 py-2 px-4 rounded-lg font-semibold hover:bg-red-200 dark:hover:bg-red-800 transition-all duration-300 transform hover:scale-105">
                            Delete
                        </button>
                    </div>
                </div>
                
                <!-- Hover Effect -->
                <div class="absolute inset-0 bg-gradient-to-t from-green-500 to-transparent opacity-0 group-hover:opacity-10 transition-opacity duration-500 pointer-events-none"></div>
            </div>
            @endforeach
        </div>
        @else
        <!-- Empty State -->
        <div class="text-center py-20 animate-fade-scale">
            <div class="animate-float mb-8">
                <div class="w-32 h-32 bg-gradient-to-r from-green-500 to-teal-500 rounded-full flex items-center justify-center mx-auto animate-glow">
                    <span class="text-6xl">🍽️</span>
                </div>
            </div>
            <h3 class="text-3xl font-bold text-gray-600 dark:text-gray-400 mb-4">No Food Items Yet</h3>
            <p class="text-xl text-gray-500 dark:text-gray-500 mb-8 max-w-md mx-auto">
                Start building your delicious menu by adding your first food item
            </p>
            <a href="{{ route('admin.foods.create') }}" 
               class="bg-gradient-to-r from-green-500 to-teal-500 hover:from-green-600 hover:to-teal-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 animate-glow">
                Add Your First Food Item
            </a>
        </div>
        @endif
    </div>
    
    <!-- Delete Confirmation Modal -->
    <div x-show="showDeleteModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
         style="display: none;">
        <div x-show="showDeleteModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform scale-95"
             x-transition:enter-end="opacity-100 transform scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 transform scale-100"
             x-transition:leave-end="opacity-0 transform scale-95"
             class="bg-white dark:bg-gray-800 rounded-2xl p-6 max-w-md mx-4 shadow-2xl">
            <div class="text-center">
                <div class="w-16 h-16 bg-red-100 dark:bg-red-900 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Delete Food Item</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6">
                    Are you sure you want to delete "<span x-text="foodToDelete.name" class="font-semibold"></span>"? This action cannot be undone.
                </p>
                <div class="flex space-x-4">
                    <button @click="showDeleteModal = false" 
                            class="flex-1 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 py-2 px-4 rounded-lg font-semibold hover:bg-gray-400 dark:hover:bg-gray-500 transition-all duration-300">
                        Cancel
                    </button>
                    <button @click="confirmDelete()" 
                            class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-lg font-semibold transition-all duration-300">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function foodsApp() {
    return {
        showDeleteModal: false,
        foodToDelete: { id: null, name: '' },
        
        deleteFood(id, name) {
            this.foodToDelete = { id, name };
            this.showDeleteModal = true;
        },
        
        confirmDelete() {
            // Create and submit delete form
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/foods/${this.foodToDelete.id}`;
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'DELETE';
            
            form.appendChild(csrfToken);
            form.appendChild(methodField);
            document.body.appendChild(form);
            form.submit();
        }
    }
}
</script>
@endsection