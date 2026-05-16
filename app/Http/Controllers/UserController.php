<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index()
    {
        $users = \App\Models\User::all(); 
        $subjects = \App\Models\SubjectModel::all();
        
        return view('dashboard', compact('users', 'subjects'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'location' => 'required|string',
            'number' => 'required|string',
        ]);

        

        try {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'location' => $request->location,
            'number' => $request->number,
            'is_admin' => $request->has('is_admin') ? 1 : 0,
            'role' => $request->has('is_admin') ? 'admin' : 'user',
        ]);
        return redirect()->back()->with('success', 'Usuário cadastrado!');
    } catch (\Exception $e) {

        dd("Erro ao salvar no banco: " . $e->getMessage());
    }
}

    public function destroy($id)
    {
        User::destroy($id);
        return redirect()->back()->with('success', 'Removido com sucesso!');
    }

    public function update(Request $request, $id)
    {
        $users = \App\Models\User::findOrFail($id);

        if ($id == auth()->id() && !$request->has('is_admin')) {
            return redirect()->back()->with('error', 'Você não pode remover seus próprios privilégios de administrador.');
        }

        $users->name = $request->name;
        $users->email = $request->email;
        $users->location = $request->location;
        $users->number = $request->number;

        $users->is_admin = $request->has('is_admin') ? 1 : 0;

        if ($request->filled('password')) {
            $users->password = bcrypt($request->password);
        }

        $users->save();

        return redirect()->back()->with('success', 'Usuário atualizado com sucesso!');
    }

    public function show() 
    {
        $trash = User::onlyTrashed()->get();
        return view('deleteds', compact('trash'));
    }

    public function restore($id)
    {
        User::withTrashed()->find($id)->restore();
        return redirect()->back()->with('success', 'Restaurado com sucesso!');
    }

    public function forceDelete($id)
    {
        User::withTrashed()->find($id)->forceDelete();
        return redirect()->back()->with('success', 'Excluído permanentemente!');
    }

    public function enroll(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'subjects' => 'nullable|array',
        ]);

        $user = \App\Models\User::findOrFail($request->user_id);

        $user->subjects()->sync($request->input('subjects', []));

        return redirect()->back()->with('success', 'Matrículas atualizadas!');
    }

}
