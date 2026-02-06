<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $perPage = (int) $request->query('per_page', 10);
        $perPage = max(1, min(50, $perPage));

        $users = User::query()
            ->withCount('posts')
            ->paginate($perPage)
            ->withQueryString();

        return view('users.index', [
            'users' => $users,
        ]);
    }

    public function show(User $user, Request $request): View
    {
        $perPage = (int) $request->query('per_page', 10);
        $perPage = max(1, min(50, $perPage));

        $posts = $user->posts()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('users.show', [
            'user' => $user,
            'posts' => $posts,
        ]);
    }
}
