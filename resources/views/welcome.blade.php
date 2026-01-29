@extends('layouts.app')

@section('title', 'Welcome - Delicious Restaurant')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-purple-50 dark:from-gray-900 dark:to-gray-800">
    <div class="text-center animate-fade-scale">
        <div class="animate-float mb-8">
            <div class="w-32 h-32 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center mx-auto animate-glow">
                <span class="text-6xl">🍽️</span>
            </div>
        </div>
        <h1 class="text-6xl font-bold mb-4 bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
            Welcome to Delicious
        </h1>
        <p class="text-xl text-gray-600 dark:text-gray-400 mb-8">
            Your premium restaurant management system
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('menu.index') }}" 
               class="bg-gradient-to-r from-blue-500 to-purple-500 hover:from-blue-600 hover:to-purple-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 animate-glow">
                View Menu
            </a>
            <a href="{{ route('admin.login') }}" 
               class="bg-gradient-to-r from-green-500 to-teal-500 hover:from-green-600 hover:to-teal-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                Admin Login
            </a>
        </div>
    </div>
</div>
@endsection