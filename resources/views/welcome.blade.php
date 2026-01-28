@extends('layouts.app')

@section('content')
    <div class="flex flex-col items-center justify-center min-h-screen">
        <div class="text-center">
            <h1 class="text-6xl font-bold text-gray-900">Welcome to Our Blog</h1>
            <p class="text-gray-600 mt-4 text-lg">Discover amazing articles and stories from our community.</p>
            <div class="mt-8">
                <a href="{{ route('posts.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 px-8 rounded-lg shadow-md transition duration-300 ease-in-out transform hover:scale-105">
                    View Blog Posts
                </a>
            </div>
        </div>

        <div class="absolute bottom-8 text-center text-gray-500 text-sm">
            <p>Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})</p>
        </div>
    </div>
@endsection