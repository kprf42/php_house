<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserRoleRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function updateRole(UpdateUserRoleRequest $request, User $user, UserService $userService): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Вы не можете изменить свою собственную роль.');
        }

        $userService->updateRole($user, $request->validated()['role']);
        return back()->with('success', 'Роль пользователя обновлена.');
    }
}