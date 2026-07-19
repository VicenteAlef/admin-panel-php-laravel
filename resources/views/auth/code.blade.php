@extends('layouts.auth')

@section('content')
    <div class="text-center mb-6">
        <p class="text-sm text-gray-600 dark:text-gray-400">
            Enviamos um código de 6 dígitos para o seu e-mail. Por favor, insira-o abaixo para continuar.
        </p>
    </div>

    <form action="{{ route('login.code') }}" method="POST" x-data="{ loading: false }" @submit="loading = true">
        @csrf

        <div class="mb-6">
            <label for="code" class="block text-sm font-medium mb-1 text-center">Código de Verificação</label>
            <input type="text" name="code" id="code" required autofocus maxlength="6"
                class="w-full text-center text-2xl tracking-widest px-4 py-3 border rounded-md dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="000000">
        </div>

        <button type="submit" :disabled="loading"
            class="w-full flex justify-center items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md transition-colors disabled:opacity-70 disabled:cursor-not-allowed">
            
            <span x-show="!loading">Confirmar Acesso</span>
            
            <svg x-show="loading" class="animate-spin h-5 w-5 text-white" style="display: none;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span x-show="loading" class="ml-2" style="display: none;">Verificando...</span>
            
        </button>
        
        <div class="mt-4 text-center">
            <a href="{{ route('login') }}" class="text-sm text-blue-500 hover:text-blue-600 dark:hover:text-blue-400">
                Voltar ao início
            </a>
        </div>
    </form>
@endsection