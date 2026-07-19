<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verifica se o utilizador está autenticado e se é administrador
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        // Se não for admin, redireciona de volta ao dashboard com um aviso
        return redirect()->route('admin.dashboard')->withErrors(['Acesso negado. Apenas administradores podem gerir utilizadores.']);
    }
}