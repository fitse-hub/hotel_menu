@extends('layouts.app')

@section('title', 'Manage Categories - Admin Dashboard')

@section('content')
<div x-data="categoriesApp()" class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8 animate-fade-scale">
            <div>
                <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                    Categories Management
                </h1>
                <p class="text-gray-600 dark:text-gray-400 mt-2">
                    Organize your menu with beautiful categories
                </p>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('admin.dashboard') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                    Back to Dashboard
                </a>
                <a href="{{ route('admin.categories.create') }}" 
                   class="bg-gradient-to-r from-blue-500 to-purple-500 hover:from-blue-600 hover:to-purple-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 animate-glow">
                    Add New Category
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
        
        <!-- Error Messages -->
        @if($errors->any())
        <div class="mb-6 bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-600 text-red-700 dark:text-red-300 px-6 py-4 rounded-xl animate-fade-scale">
            <div class="flex items-start">
                <svg class="w-5 h-5 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <h4 class="font-semibold mb-1">Unable to delete category:</h4>
                    @foreach($errors->all() as $error)
                        <p class="text-sm">{{ $error }}</p>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
        
        <!-- Categories Hierarchical View -->
        @if($categories->count() > 0)
        <div class="space-y-6">
            @foreach($categories as $category)
            <!-- Main Category -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden animate-fade-scale"
                 style="animation-delay: {{ $loop->index * 0.1 }}s">
                
                <!-- Main Category Header -->
                <div class="bg-gradient-to-r from-blue-500 to-purple-500 p-6 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white bg-opacity-10 rounded-full -mr-16 -mt-16"></div>
                    <div class="relative z-10 flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-3 mb-2">
                                <span class="text-2xl">📂</span>
                                <h3 class="text-2xl font-bold text-white">{{ $category->name }}</h3>
                                @if($category->parent)
                                    <span class="bg-white bg-opacity-20 text-white px-2 py-1 rounded-full text-xs">
                                        Subcategory of {{ $category->parent->name }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-blue-100">
                                {{ $category->foods_count }} direct {{ Str::plural('item', $category->foods_count) }}
                                @if($category->children->count() > 0)
                                    • {{ $category->children->count() }} {{ Str::plural('subcategory', $category->children->count()) }}
                                @endif
                            </p>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.categories.show', $category) }}" 
                               class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white py-2 px-4 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105">
                                View
                            </a>
                            <a href="{{ route('admin.categories.edit', $category) }}" 
                               class="bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-4 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105">
                                Edit
                            </a>
                            @if($category->hasChildren() || $category->foods()->count() > 0)
                                <button disabled 
                                        title="Cannot delete: {{ $category->hasChildren() ? 'Has subcategories' : 'Has food items' }}"
                                        class="bg-gray-400 cursor-not-allowed text-white py-2 px-4 rounded-lg font-semibold opacity-50">
                                    Cannot Delete
                                </button>
                            @else
                                <button @click="deleteCategory({{ $category->id }}, '{{ $category->name }}')" 
                                        class="bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105">
                                    Delete
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Main Category Content -->
                <div class="p-6">
                    @if($category->description)
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        {{ $category->description }}
                    </p>
                    @endif
                    
                    <!-- Category Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="text-center bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $category->foods_count }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Direct Items</p>
                        </div>
                        <div class="text-center bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <p class="text-2xl font-bold text-green-600">${{ number_format($category->foods->avg('price') ?? 0, 2) }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Avg Price</p>
                        </div>
                        <div class="text-center bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <p class="text-2xl font-bold text-purple-600">{{ $category->getAllFoods()->count() }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Total Items</p>
                        </div>
                    </div>
                    
                    <!-- Subcategories -->
                    @if($category->children->count() > 0)
                    <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                        <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                            <span class="text-lg">📁</span>
                            Subcategories ({{ $category->children->count() }})
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($category->children as $subcategory)
                            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-indigo-900 dark:to-purple-900 rounded-xl p-4 border-l-4 border-indigo-500">
                                <div class="flex items-center justify-between mb-2">
                                    <h5 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                                        <span class="text-sm">└─</span>
                                        {{ $subcategory->name }}
                                    </h5>
                                    <span class="text-xs bg-indigo-100 dark:bg-indigo-800 text-indigo-700 dark:text-indigo-300 px-2 py-1 rounded-full">
                                        {{ $subcategory->foods_count }} items
                                    </span>
                                </div>
                                @if($subcategory->description)
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">{{ Str::limit($subcategory->description, 60) }}</p>
                                @endif
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.categories.show', $subcategory) }}" 
                                       class="flex-1 bg-indigo-100 dark:bg-indigo-800 text-indigo-700 dark:text-indigo-300 py-1 px-3 rounded text-center text-sm font-medium hover:bg-indigo-200 dark:hover:bg-indigo-700 transition-all duration-200">
                                        View
                                    </a>
                                    <a href="{{ route('admin.categories.edit', $subcategory) }}" 
                                       class="flex-1 bg-yellow-100 dark:bg-yellow-800 text-yellow-700 dark:text-yellow-300 py-1 px-3 rounded text-center text-sm font-medium hover:bg-yellow-200 dark:hover:bg-yellow-700 transition-all duration-200">
                                        Edit
                                    </a>
                                    @if($subcategory->foods()->count() > 0)
                                        <button disabled 
                                                title="Cannot delete: Has {{ $subcategory->foods()->count() }} food items"
                                                class="flex-1 bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 py-1 px-3 rounded text-sm font-medium cursor-not-allowed opacity-50">
                                            Cannot Delete
                                        </button>
                                    @else
                                        <button @click="deleteCategory({{ $subcategory->id }}, '{{ $subcategory->name }}')" 
                                                class="flex-1 bg-red-100 dark:bg-red-800 text-red-700 dark:text-red-300 py-1 px-3 rounded text-sm font-medium hover:bg-red-200 dark:hover:bg-red-700 transition-all duration-200">
                                            Delete
                                        </button>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @else
        <!-- Empty State -->
        <div class="text-center py-20 animate-fade-scale">
            <div class="animate-float mb-8">
                <div class="w-32 h-32 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center mx-auto animate-glow">
                    <span class="text-6xl">📂</span>
                </div>
            </div>
            <h3 class="text-3xl font-bold text-gray-600 dark:text-gray-400 mb-4">No Categories Yet</h3>
            <p class="text-xl text-gray-500 dark:text-gray-500 mb-8 max-w-md mx-auto">
                Start organizing your menu by creating your first category
            </p>
            <a href="{{ route('admin.categories.create') }}" 
               class="bg-gradient-to-r from-blue-500 to-purple-500 hover:from-blue-600 hover:to-purple-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 animate-glow">
                Create Your First Category
            </a>
        </div>
        @endif
        
        <!-- Help Section -->
        <div class="mt-8 bg-blue-50 dark:bg-blue-900 rounded-2xl p-6 animate-fade-scale">
            <div class="flex items-start space-x-4">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-blue-800 dark:text-blue-200 mb-2">💡 Category Management Tips</h3>
                    <ul class="text-blue-700 dark:text-blue-300 space-y-1 text-sm">
                        <li>• <strong>Cannot delete categories with food items:</strong> Move or delete all food items first</li>
                        <li>• <strong>Cannot delete categories with subcategories:</strong> Delete or move subcategories first</li>
                        <li>• <strong>Safe to delete:</strong> Only empty categories (no foods, no subcategories) can be deleted</li>
                        <li>• <strong>Alternative:</strong> You can edit categories to change their hierarchy or disable them</li>
                    </ul>
                </div>
            </div>
        </div>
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
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Delete Category</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-4">
                    Are you sure you want to delete "<span x-text="categoryToDelete.name" class="font-semibold"></span>"?
                </p>
                <div class="bg-yellow-50 dark:bg-yellow-900 border border-yellow-200 dark:border-yellow-700 rounded-lg p-3 mb-4">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        <div class="text-sm text-yellow-800 dark:text-yellow-200">
                            <p class="font-semibold">Warning:</p>
                            <p>This action cannot be undone. Only empty categories (without food items or subcategories) can be deleted.</p>
                        </div>
                    </div>
                </div>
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
function categoriesApp() {
    return {
        showDeleteModal: false,
        categoryToDelete: { id: null, name: '' },
        
        deleteCategory(id, name) {
            this.categoryToDelete = { id, name };
            this.showDeleteModal = true;
        },
        
        confirmDelete() {
            // Show loading state
            this.showDeleteModal = false;
            
            // Create and submit delete form
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/categories/${this.categoryToDelete.id}`;
            form.style.display = 'none';
            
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
            
            // Show loading indicator
            const loadingToast = document.createElement('div');
            loadingToast.className = 'fixed top-4 right-4 bg-blue-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-slide-in-right';
            loadingToast.innerHTML = `
                <div class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Deleting category...
                </div>
            `;
            document.body.appendChild(loadingToast);
            
            form.submit();
        }
    }
}
</script>
@endsection