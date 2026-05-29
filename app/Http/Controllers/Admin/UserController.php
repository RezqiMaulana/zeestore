<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\User;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {

        $users = User::latest()->get();

        return view('admin.users.index', compact('users'));

    }

    public function updateRole(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'role' => 'required|in:user,admin'
    ]);

    $user->role = $request->role;

    $user->save();

    return back();
}

    public function destroy($id)
    {

        $user = User::findOrFail($id);

        $user->delete();

        return redirect('/admin/users')
            ->with('success', 'User deleted successfully');

    }
}