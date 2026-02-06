@extends('layouts.app')

@section('title', 'Users - External Data App')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-900">Users</h2>
        <span class="text-sm text-gray-500">Showing {{ $users->count() }} users per page</span>
    </div>

    <div class="space-y-6">
        @forelse ($users as $user)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <img class="h-12 w-12 rounded-full bg-gray-200" src="{{ $user->image_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) }}" alt="{{ $user->username }}">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-lg font-medium text-gray-900">
                                {{ $user->name }}
                            </p>
                            <p class="text-sm text-gray-500 truncate">
                                {{ '@' . $user->username }} • {{ $user->email }}
                            </p>
                        </div>
                        <div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ $user->posts_count }} Posts
                        </div>
                    </div>

                    @if ($user->posts_count > 0)
                        <div class="mt-6">
                            <a href="{{ route('users.show', $user) }}"
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                                View Posts
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-sm text-gray-500 italic text-center py-20">No data found.</p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>
@endsection
