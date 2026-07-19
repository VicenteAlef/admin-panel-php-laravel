@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Dashboard</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Bem-vindo de volta, {{ auth()->user()->name }}!
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300">Status do Sistema</h3>
            <p class="mt-2 text-3xl font-bold text-green-500">Operacional</p>
        </div>
        
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300">Seu Nível de Acesso</h3>
            <p class="mt-2 text-xl font-medium text-blue-500 capitalize">{{ auth()->user()->role }}</p>
        </div>

        @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.users.index') }}"  class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700  dark:hover:bg-gray-700">
            <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300">Gerenciar Usuários</h3>
            <p class="mt-2 text-xl font-medium text-blue-500 capitalize">
                Usuários
            </p>
        </a>
        @endif
        
        
    </div>
    
@endsection