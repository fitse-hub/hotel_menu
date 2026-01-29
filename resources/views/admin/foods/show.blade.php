@extends('layouts.app')

@section('title', $food->name . ' - Food Details')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 animate-fade-scale">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.foods.index') }}" 
                       class="p-2 bg-gray-200 dark:bg-gray-700 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-all duration-300 transform hover:scale-110">
                        <svg class="w-6 h-6 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-4xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                            {{ $food->name }}
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400 mt-2">
                            Food item details and information
                        </p>
                    </div>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.foods.edit', $food) }}" 
                       class="bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-600 hover:to-orange-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                        Edit Food
                    </a>
                    <a href="{{ route('admin.categories.show', $food->category) }}" 
                       class="bg-gradient-to-r from-blue-500 to-purple-500 hover:from-blue-600 hover:to-purple-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                        View Category
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Food Details Card -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden animate-slide-up">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                <!-- Food Image -->
                <div class="relative h-96 lg:h-auto bg-gradient-to-br from-purple-200 to-pink-200 dark:from-purple-800 dark:to-pink-800">
                    <img src="{{ $food->image_url }}" 
                         alt="{{ $food->name }}" 
                         onerror="this.src='{{ asset('images/defaults/food-placeholder.svg') }}'"
                         class="w-full h-full object-cover {{ $food->hasCustomImage() ? '' : 'opacity-80' }}">
                    
                    @if(!$food->hasCustomImage())
                    <div class="absolute bottom-6 left-6 bg-black bg-opacity-70 text-white px-3 py-2 rounded-lg">
                        <span class="text-sm">Using Default Image</span>
                    </div>
                    @endif
                    
                    <!-- Price Badge -->
                    <div class="absolute top-6 right-6 bg-gradient-to-r from-green-500 to-teal-500 text-white px-4 py-2 rounded-full font-bold text-xl animate-glow">
                        ${{ number_format($food->price, 2) }}
                    </div>
                    
                    <!-- Category Badge -->
                    <div class="absolute top-6 left-6 bg-black bg-opacity-50 text-white px-4 py-2 rounded-full">
                        {{ $food->category->name }}
                    </div>
                </div>
                
                <!-- Food Information -->
                <div class="p-8 lg:p-12">
                    <div class="space-y-6">
                        <!-- Title and Category -->
                        <div class="animate-fade-scale">
                            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">{{ $food->name }}</h2>
                            <div class="flex items-center space-x-2">
                                <span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 px-3 py-1 rounded-full text-sm font-semibold">
                                    {{ $food->category->name }}
                                </span>
                                <span class="text-gray-500 dark:text-gray-400">•</span>
                                <span class="text-gray-600 dark:text-gray-400">Added {{ $food->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                        
                        <!-- Description -->
                        <div class="animate-fade-scale" style="animation-delay: 0.1s">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Description</h3>
                            <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                                {{ $food->description }}
                            </p>
                        </div>
                        
                        <!-- Price Details -->
                        <div class="animate-fade-scale" style="animation-delay: 0.2s">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Pricing</h3>
                            <div class="bg-gradient-to-r from-green-50 to-teal-50 dark:from-green-900 dark:to-teal-900 rounded-xl p-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-700 dark:text-gray-300">Current Price</span>
                                    <span class="text-2xl font-bold text-green-600">${{ number_format($food->price, 2) }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Metadata -->
                        <div class="animate-fade-scale" style="animation-delay: 0.3s">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Information</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-4">
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Created</p>
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $food->created_at->format('M d, Y') }}</p>
                                </div>
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-4">
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Last Updated</p>
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $food->updated_at->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex space-x-4 pt-4 animate-fade-scale" style="animation-delay: 0.4s">
                            <a href="{{ route('admin.foods.edit', $food) }}" 
                               class="flex-1 bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-600 hover:to-orange-600 text-white py-3 px-6 rounded-xl font-semibold text-center transition-all duration-300 transform hover:scale-105">
                                Edit Food
                            </a>
                            <button onclick="deleteFood()" 
                                    class="flex-1 bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 text-white py-3 px-6 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                                Delete Food
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Related Items -->
        <div class="mt-8 bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 animate-fade-scale" style="animation-delay: 0.5s">
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">More from {{ $food->category->name }}</h3>
            
            @php
                $relatedFoods = $food->category->foods()->where('id', '!=', $food->id)->limit(3)->get();
            @endphp
            
            @if($relatedFoods->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedFoods as $relatedFood)
                <div class="group bg-gray-50 dark:bg-gray-700 rounded-2xl p-6 hover:bg-gray-100 dark:hover:bg-gray-600 transition-all duration-500 transform hover:-translate-y-2 hover:shadow-xl">
                    <!-- Food Image Placeholder -->
                    <div class="w-full h-32 bg-gradient-to-br from-purple-200 to-pink-200 dark:from-purple-800 dark:to-pink-800 rounded-xl mb-4 flex items-center justify-center group-hover:scale-105 transition-transform duration-300">
                        @if($relatedFood->image)
                            <img src="{{ asset('storage/' . $relatedFood->image) }}" alt="{{ $relatedFood->name }}" 
                                 class="w-full h-full object-cover rounded-xl">
                        @else
                            <span class="text-4xl animate-float">🍽️</span>
                        @endif
                    </div>
                    
                    <!-- Food Details -->
                    <div class="space-y-3">
                        <div class="flex items-start justify-between">
                            <h4 class="text-lg font-bold text-gray-900 dark:text-white group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors duration-300">
                                {{ $relatedFood->name }}
                            </h4>
                            <span class="bg-gradient-to-r from-green-500 to-teal-500 text-white px-2 py-1 rounded-lg text-sm font-bold">
                                ${{ number_format($relatedFood->price, 2) }}
                            </span>
                        </div>
                        
                        <p class="text-gray-600 dark:text-gray-400 text-sm line-clamp-2">
                            {{ Str::limit($relatedFood->description, 80) }}
                        </p>
                        
                        <!-- Action Button -->
                        <a href="{{ route('admin.foods.show', $relatedFood) }}" 
                           class="block w-full bg-purple-100 dark:bg-purple-900 text-purple-700 dark:text-purple-300 py-2 px-3 rounded-lg text-center text-sm font-semibold hover:bg-purple-200 dark:hover:bg-purple-800 transition-all duration-300">
                            View Details
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8">
                <div class="animate-float mb-4">
                    <span class="text-6xl">🍽️</span>
                </div>
                <p class="text-gray-600 dark:text-gray-400">No other items in this category yet.</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 max-w-md mx-4 shadow-2xl">
        <div class="text-center">
            <div class="w-16 h-16 bg-red-100 dark:bg-red-900 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Delete Food Item</h3>
            <p class="text-gray-600 dark:text-gray-400 mb-6">
                Are you sure you want to delete "{{ $food->name }}"? This action cannot be undone.
            </p>
            <div class="flex space-x-4">
                <button onclick="closeDeleteModal()" 
                        class="flex-1 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 py-2 px-4 rounded-lg font-semibold hover:bg-gray-400 dark:hover:bg-gray-500 transition-all duration-300">
                    Cancel
                </button>
                <button onclick="confirmDelete()" 
                        class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-lg font-semibold transition-all duration-300">
                    Delete
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function deleteFood() {
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

function confirmDelete() {
    // Create and submit delete form
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route('admin.foods.destroy', $food) }}';
    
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
</script>
@endsection