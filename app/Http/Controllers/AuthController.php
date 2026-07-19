<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Mail\TwoFactorCodeMail;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    // Exibe o formulário de login (Passo 1)
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Processa credenciais e gera o código (Passo 1)
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        // Verifica credenciais e se o usuário está ativo
        if (!$user || !Hash::check($request->password, $user->password) || !$user->status) {
            return back()->withErrors(['email' => 'Credenciais inválidas ou usuário inativo.']);
        }

        // Gera código de 6 dígitos e validade de 15 minutos
        $code = rand(100000, 999999);
        $user->update([
            'two_factor_code' => $code,
            'two_factor_expires_at' => now()->addMinutes(15),
        ]);

        // Guarda o ID do usuário na sessão para o passo 2
        session(['auth_user_id' => $user->id]);

        // Envia o e-mail com o código
        Mail::to($user->email)->send(new TwoFactorCodeMail($code));

        return redirect()->route('login.code');
    }

    // Exibe formulário do código (Passo 2)
    public function showCodeForm()
    {
        if (!session('auth_user_id')) {
            return redirect()->route('login');
        }
        return view('auth.code');
    }

    // Valida o código e autentica (Passo 2)
    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => 'required|numeric',
        ]);

        $user = User::find(session('auth_user_id'));

        if (!$user) {
            return redirect()->route('login');
        }

        // Checa se o código está correto e se não expirou
        if ($request->code !== $user->two_factor_code || now()->greaterThan($user->two_factor_expires_at)) {
            return back()->withErrors(['code' => 'Código inválido ou expirado.']);
        }

        // Limpa o código do banco e a sessão temporária
        $user->update([
            'two_factor_code' => null,
            'two_factor_expires_at' => null,
        ]);
        session()->forget('auth_user_id');

        // Autentica de fato
        Auth::login($user);

        return redirect()->route('admin.dashboard');
    }

    // Encerra a sessão
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}