<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-gray-50 dark:bg-gray-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acesso Restrito - {{ config('app.name', 'Laravel') }}</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-800 dark:text-gray-200 min-h-screen flex items-center justify-center bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('hero-banner.jpg') }}');">
    
    <div class="w-full max-w-md p-8 bg-white/90 bg-cover bg-center bg-no-repeat dark:bg-gray-800 rounded-lg shadow-lg border border-gray-100 dark:border-gray-700">
        <div class="text-center mb-8">
            <img src="{{asset('profile.png')}}" alt="" class="w-40 mx-auto rounded-full mb-4">
            <h1 class="text-2xl font-bold">{{ config('app.name', 'Laravel') }}</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Login - Admin Panel</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400 rounded-md text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
        
        <div class="flex justify-center ">

            <a href="https://vicentedeveloper.com" class="top-25 text-center text-white relative">VicenteDevFreela&copy;</a>
        </div>
    </div>

</body>
</html>