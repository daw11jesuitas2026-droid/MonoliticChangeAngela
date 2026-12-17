<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminUsersController extends Controller
{
    public function index()
    {
        $users = User::withCount(['peticiones', 'firmas'])->paginate(5);
        return view('admin.users.index', compact('users'));
    }

    public function show($id)
    {
        $user = User::with(['peticiones', 'firmas'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit-add', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:1,2',
        ]);

        // Que el admin no se quite a sí mismo el rol y se quede sin acceso al panel
        if ($user->id == Auth::id() && $request->input('role') != 2) {
            return back()->withError('No puedes quitarte a ti misma el rol de administrador.')->withInput();
        }

        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->role = $request->input('role');
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function delete($id)
    {
        $user = User::findOrFail($id);

        if ($user->id == Auth::id()) {
            return back()->withError('No puedes borrar tu propio usuario.');
        }
        if ($user->firmas()->exists()) {
            return back()->withError('No se puede borrar a ' . $user->name . ' porque ha firmado peticiones.');
        }
        if ($user->peticiones()->exists()) {
            return back()->withError('No se puede borrar a ' . $user->name . ' porque ha creado peticiones.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Usuario eliminado correctamente.');
    }
}
