<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;



class UserController extends Controller
{
    public function profile()
    {
        $user = auth()->user();

        $roles = Role::all();

        // Recupera as funções já atribuídas ao usuário
        $userRoles = $user->roles->pluck('id')->toArray();

        return view('auth.profile', compact('user', 'roles', 'userRoles'));
    }

    public function update_profile(Request $request, User $user)
    {

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => [
                'nullable',
                'string',
                'regex:/^(258)?(82|83)\d{7}$/'
            ],
            'password' => 'nullable|string|min:6|confirmed',
        ], [
            'phone_number.regex' => 'O telefone deve começar com 25882 ou 25883 ou 82 ou 83 seguido por 7 números.',
        ]);

        $user->name = $validatedData['name'];
        $user->phone_number = $validatedData['phone_number'] ?? $user->phone_number;

        if (!empty($validatedData['password'])) {
            $user->password = bcrypt($validatedData['password']);
        }

        $user->save();

        return redirect()->route('home')->with('msg1', 'Dados do Usuario actualizados com sucesso.');
    }

}
