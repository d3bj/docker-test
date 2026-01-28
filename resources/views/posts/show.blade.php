@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-4xl font-bold text-gray-900">{{ $post->title }}</h1>
            <p class="text-gray-600 mt-2">Posted on {{ $post->created_at->format('M d, Y') }}</p>
        </div>
        <a href="{{ route('posts.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-300 ease-in-out transform hover:scale-105 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Go Back
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-8">
        <div class="prose max-w-none">
            {!! $post->body !!}
        </div>
    </div>
@endsection