@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Meu Perfil</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Atualize as suas informações pessoais e palavra-passe.
        </p>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-400 rounded-md text-sm border border-green-200 dark:border-green-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 max-w-2xl">
        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="p-6" x-data="{ loading: false, avatarPreview: null }" @submit="loading = true">
            @csrf

            <div class="mb-6 flex items-center gap-6">
                <div class="shrink-0 relative">
                    <label for="avatar" class="relative cursor-pointer group" title="Alterar foto de perfil">
                        <div class="relative h-30 w-30 rounded-full">
                            <img x-show="!avatarPreview" class="h-30 w-30 object-cover rounded-full border-2 border-gray-200 dark:border-gray-700 group-hover:brightness-75 transition-all" 
                                 src="{{ auth()->user()->avatar ? asset('storage/avatars/main/' . auth()->user()->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&size=96&background=3b82f6&color=fff' }}" 
                                 alt="Avatar atual">
                            
                            <img x-show="avatarPreview" :src="avatarPreview" class="h-30 w-30 object-cover rounded-full border-2 border-gray-200 dark:border-gray-700 group-hover:brightness-75 transition-all" style="display: none;">

                            <div class="absolute inset-0 bg-black/50 bg-opacity-50 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </label>
                    <input type="file" name="avatar" id="avatar" accept="image/*" class="hidden"
                           @change="
                                let reader = new FileReader();
                                reader.onload = (e) => { avatarPreview = e.target.result };
                                reader.readAsDataURL($event.target.files[0]);
                           ">
                </div>
                <div>
                    <h3 class="text-lg font-medium text-gray-800 dark:text-gray-200">Foto de Perfil</h3>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">JPG, PNG ou WEBP. Máx. 2MB.</p>
                    @error('avatar') 
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p> 
                    @enderror
                </div>
            </div>

            <hr class="border-gray-200 dark:border-gray-700 mb-6">

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium mb-1">Nome Completo</label>
                <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name) }}" required
                    class="w-full px-4 py-2 border rounded-md dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('name') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label for="password" class="block text-sm font-medium mb-1">Nova Senha</label>
                <input type="password" name="password" id="password"
                    class="w-full px-4 py-2 border rounded-md dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Deixe em branco para manter a senha atual">
                @error('password') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit" :disabled="loading"
                    class="flex justify-center items-center px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md transition-colors disabled:opacity-70 disabled:cursor-not-allowed">
                    <span x-show="!loading">Guardar Alterações</span>
                    <span x-show="loading" style="display: none;">A guardar...</span>
                </button>
            </div>
        </form>
    </div>
@endsection