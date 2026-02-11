<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;


class UserController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('permission:admin.usuarios.ver')->only(['index']);
        $this->middleware('permission:admin.usuarios.asignar_rol')->only(['updateRole']);
    }
    public function index()
    {
        $users = User::orderBy('id', 'desc')->paginate(10);
        $roles = Role::orderBy('name')->get();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function updateRole(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', 'string', 'exists:roles,name'],
        ]);

        $user->syncRoles([$data['role']]);

        return redirect()->route('admin.users.index');
    }
}
