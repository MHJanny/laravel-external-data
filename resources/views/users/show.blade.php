@extends('layouts.app')

@section('title', $user->name . ' - Posts')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <a href="{{ route('users.index') }}" class="flex items-center gap-3 text-sm text-gray-500 hover:text-gray-700">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to users
        </a>
    </div>

    <div class="mb-6 flex justify-between items-center">
        <div class="flex items-center space-x-4">
            <img class="h-12 w-12 rounded-full bg-gray-200"
                src="{{ $user->image_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) }}"
                alt="{{ $user->username }}">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h1>
                <p class="text-sm text-gray-500">{{ '@' . $user->username }} • {{ $user->email }}</p>
            </div>
        </div>
        <span class="text-sm text-gray-500">{{ $posts->total() }} total posts</span>
    </div>

    @if ($posts->isNotEmpty())
        <ul class="space-y-4">
            @foreach ($posts as $post)
                <li class="bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-gray-900">{{ $post->title }}</h2>
                            <div class="text-xs text-gray-500 flex items-center space-x-2">
                                <span>👍 {{ $post->likes }}</span>
                                <span>👎 {{ $post->dislikes }}</span>
                                <span>👁️ {{ $post->views }}</span>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mt-2">{{ $post->body }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    @else
        <p class="text-sm text-gray-500 italic">No posts found for this user.</p>
    @endif

    <div class="mt-6">
        {{ $posts->links() }}
    </div>
@endsection
