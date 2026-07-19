<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ProfileController extends Controller
{
    // Exibe a página de perfil
    public function index()
    {
        return view('admin.profile');
    }

    // Processa a atualização dos dados
    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'nullable|string|min:8',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user->name = $request->name;

        // Apenas atualiza a palavra-passe se o campo for preenchido
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Processamento da imagem com Intervention Image v3
        if ($request->hasFile('avatar')) {
            // Cria a instância do ImageManager com o driver GD
            $manager = new ImageManager(new Driver());
            
            $file = $request->file('avatar');
            $filename = $user->id . '_' . time() . '.jpg';
            
            // Lê a imagem original
            $image = $manager->read($file->getRealPath());
            
            // Recorta para 300x300 (versão principal)
            $imgMain = clone $image;
            $imgMain->cover(300, 300);
            Storage::disk('public')->put('avatars/main/' . $filename, (string) $imgMain->toJpeg(80));
            
            // Recorta para 80x80 (miniatura)
            $imgThumb = clone $image;
            $imgThumb->cover(80, 80);
            Storage::disk('public')->put('avatars/thumb/' . $filename, (string) $imgThumb->toJpeg(80));
            
            // Apaga as imagens antigas para não acumular lixo no servidor
            if ($user->avatar) {
                Storage::disk('public')->delete('avatars/main/' . $user->avatar);
                Storage::disk('public')->delete('avatars/thumb/' . $user->avatar);
            }

            // Guarda apenas o nome do ficheiro na base de dados
            $user->avatar = $filename;
        }

        $user->save();

        return back()->with('success', 'Perfil atualizado com sucesso!');
    }
}