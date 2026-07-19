<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        // Retornará o painel administrativo logado
        return view('admin.dashboard');
    }
}