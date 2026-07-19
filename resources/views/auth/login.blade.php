@extends('layouts.auth')

@section('content')
    <form action="{{ route('login') }}" method="POST" x-data="{ loading: false, showPassword: false }" @submit="loading = true">
        @csrf

        <div class="mb-4">
            <label for="email" class="block text-sm font-medium mb-1">E-mail</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                class="w-full px-4 py-2 border rounded-md dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="admin@exemplo.com">
        </div>

        <div class="mb-6 relative">
            <label for="password" class="block text-sm font-medium mb-1">Senha</label>
            <input :type="showPassword ? 'text' : 'password'" name="password" id="password" required
                class="w-full px-4 py-2 border rounded-md dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 pr-10"
                placeholder="••••••••">
            <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 top-7 px-3 flex items-center text-gray-500 dark:text-gray-400">
                <svg x-show="!showPassword" class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <svg x-show="showPassword" class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 .95-3.122 3.53-5.458 6.542-6.375m1.556 0A17.25 17.25 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.05 10.05 0 01-1.302 3.825" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.5 10.5L3 3m12 12l-1.5-1.5" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </button>
        </div>

        <button type="submit" :disabled="loading"
            class="w-full flex justify-center items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md transition-colors disabled:opacity-70 disabled:cursor-not-allowed">
            
            <span x-show="!loading">Entrar</span>
            
            <svg x-show="loading" class="animate-spin h-5 w-5 text-white" style="display: none;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span x-show="loading" class="ml-2" style="display: none;">Validando...</span>
            
        </button>
    </form>
@endsection