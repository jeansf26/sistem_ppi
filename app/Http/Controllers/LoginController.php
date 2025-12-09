<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function store(Request $request)
    {
        // Validação
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ],
        [
            'email.required' => 'O email é obrigatório',
            'email.email' => 'Por favor, insira um email válido',
            'password.required' => 'A senha é obrigatória',
        ]);

        

        // Correto → pega os campos email e password do formulário
        $credentials = $request->only('email', 'password');

        // Tenta autenticar
        if (!Auth::attempt($credentials)) {
            return redirect()->route('login')
                ->with('error', 'Credenciais inválidas');
        }

        return redirect()->route('logged')
            ->with('success', 'Login realizado com sucesso!');
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}