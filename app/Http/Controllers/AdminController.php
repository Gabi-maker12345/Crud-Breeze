<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\SubjectModel;

class AdminController extends Controller
{
    public function index()
    {
        $users = \App\Models\User::where('is_admin', 0)
                    ->orWhereNull('is_admin')
                    ->with('subjects')
                    ->get();

        $admins = \App\Models\User::where('is_admin', 1)->get();
        $subjects = SubjectModel::all();

        return view('admin.users-list', compact('users', 'admins', 'subjects'));
    }

    public function destroy(User $user)
    {

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Você não pode excluir sua própria conta!');
        }

        $user->delete();
        return back()->with('success', 'Usuário removido com sucesso!');
    }

    public function store(Request $request) 
{

    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|min:8',
        'location' => 'nullable|string',
        'number'   => 'nullable|string',
    ]);

    \App\Models\User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => bcrypt($request->password),
        'location' => $request->location,
        'number'   => $request->number,
        'is_admin' => $request->has('is_admin') ? 1 : 0,
        'role'     => $request->has('is_admin') ? 'admin' : 'user',
    ]);

    return redirect()->back()->with('success', 'Utilizador criado!');
}
}