<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // Iniciamos a query base
        $query = User::query();

        // Lógica de Pesquisa (Search) por nome ou e-mail
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }

        // Lógica de Filtro por Role (admin ou editor)
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Paginação nativa do Laravel (10 resultados por página)
        $users = $query->paginate(10)->withQueryString(); // withQueryString mantém os parâmetros de pesquisa na paginação

        return view('admin.users.index', compact('users'));
    }
    
    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,editor',
            'status' => 'required|boolean',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Usuário criado com sucesso!');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:admin,editor',
            'status' => 'required|boolean',
            'password' => 'nullable|string|min:8', // Senha é opcional na edição
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->status = $request->status;

        // Apenas atualiza a senha se o admin tiver preenchido o campo
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Usuário atualizado com sucesso!');
    }

    public function destroy(User $user)
    {
        // Impede que o usuário exclua a si mesmo
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.users.index')->withErrors(['Você não pode excluir sua própria conta.']);
        }

        $user->delete(); // Soft delete

        return redirect()->route('admin.users.index')->with('success', 'Usuário removido com sucesso!');
    }
}