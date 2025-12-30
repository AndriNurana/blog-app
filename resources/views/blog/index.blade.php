@extends('layouts.app')

@section('title', 'Home - Blog')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-3">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Latest Posts</h1>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($posts as $post)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    @if($post->featured_image)
                    <img src="{{ Storage::url($post->featured_image) }}" 
                         alt="{{ $post->title }}" 
                         class="w-full h-48 object-cover">
                    @endif
                    
                    <div class="p-6">
                        <div class="flex items-center mb-2">
                            <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                {{ $post->category->name }}
                            </span>
                            <span class="text-gray-500 text-sm ml-2">
                                {{ $post->published_at->format('M d, Y') }}
                            </span>
                        </div>
                        
                        <h2 class="text-xl font-bold text-gray-900 mb-2">
                            <a href="{{ route('blog.show', $post->slug) }}" 
                               class="hover:text-blue-600">
                                {{ $post->title }}
                            </a>
                        </h2>
                        
                        <p class="text-gray-600 mb-4">
                            {{ Str::limit($post->excerpt ?? Str::limit(strip_tags($post->content), 150), 100) }}
                        </p>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="text-sm">
                                    <p class="text-gray-900">{{ $post->user->name }}</p>
                                </div>
                            </div>
                            <a href="{{ route('blog.show', $post->slug) }}" 
                               class="text-blue-600 hover:text-blue-800 font-medium">
                                Read more →
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="mt-8">
                {{ $posts->links() }}
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Categories</h3>
                <ul class="space-y-2">
                    @foreach($categories as $category)
                    <li>
                        <a href="{{ route('blog.category', $category->slug) }}" 
                           class="flex justify-between items-center text-gray-700 hover:text-blue-600">
                            <span>{{ $category->name }}</span>
                            <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full">
                                {{ $category->posts_count }}
                            </span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection