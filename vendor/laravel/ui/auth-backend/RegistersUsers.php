<?php

namespace Illuminate\Foundation\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;


trait RegistersUsers
{
    use RedirectsUsers;

    /**
     * Show the application registration form.
     *
     * @return \Illuminate\View\View
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
        //return view('errors.exception');
    }

    /**
     * Handle a registration request for the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        // Validação inline
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone_number' => [
                'required',
                'string',
                'regex:/^(25882\d{7}|25883\d{7}|83\d{7}|82\d{7})$/',
                'unique:users', // AQUI garante que o telefone é único
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'phone_number.regex' => 'O contacto deve começar por 25882, 25883, 83 ou 82, e ter 7 dígitos depois do 82 ou 83.',
            'phone_number.unique' => 'Este número de contacto já está registado.',
            'email.unique' => 'Este email já está registado.',
        ]);

        $validator->validate(); // Dispara erro se inválido

        // Criar usuário
        $user = \App\Models\User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone_number' => $request->input('phone_number'),
            'usertype' => 'Cliente',
            'password' => Hash::make($request->input('password')),
        ]);

        // Disparar evento de registro
        event(new Registered($user));

        // Logar o usuário criado
        $this->guard()->login($user);

        // Se existir algum método "registered" que retorne algo, retorna aqui
        if ($response = $this->registered($request, $user)) {
            return $response;
        }

        return $request->wantsJson()
            ? new JsonResponse([], 201)
            : redirect($this->redirectPath());
    }

    /**
     * Get the guard to be used during registration.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return Auth::guard();
    }

    /**
     * The user has been registered.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function registered(Request $request, $user)
    {
        //
    }
}
