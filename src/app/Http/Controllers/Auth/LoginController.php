<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // Exibir tela de login
    public function index()
    {
        return view('auth.login');
    }


    // Realizar login
    public function login(Request $request)
    {
        // 1 - Validar dados
        $dados = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Informe seu e-mail.',
            'email.email' => 'Informe um e-mail válido.',
            'password.required' => 'Informe sua senha.',
        ]);


        // Os usuários do dump antigo têm a senha em texto puro. Migre-a para
        // bcrypt apenas depois de confirmar a senha informada.
        $usuario = User::query()
            ->where('email_usuarios', $dados['email'])
            ->where('status_usuarios', 'ATIVO')
            ->first();

        if ($usuario && Hash::info($usuario->getAuthPassword())['algoName'] === 'unknown') {
            if (! hash_equals((string) $usuario->getAuthPassword(), $dados['password'])) {
                return back()
                    ->withErrors(['email' => 'E-mail ou senha incorretos.'])
                    ->onlyInput('email');
            }

            $usuario->senha_usuarios = $dados['password'];
            $usuario->save();
        }

        // 2 - Tentar autenticar
        if (Auth::attempt([
            'email_usuarios' => $dados['email'],
            'password' => $dados['password'],
            'status_usuarios' => 'ATIVO',
        ])) {

            // Segurança: cria uma nova sessão
            $request->session()->regenerate();

            // Vai para a página solicitada ou dashboard
            return redirect()
                ->intended(route('dashboard'));
        }


        // 3 - Login inválido
        return back()
            ->withErrors([
                'email' => 'E-mail ou senha incorretos.',
            ])
            ->onlyInput('email');
    }


    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Logout realizado com sucesso.');
    }
}
