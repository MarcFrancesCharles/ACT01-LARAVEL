<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\usuario;
class UserController extends Controller
{
    public function store(Request $request){
        $request->validate([
            'nombre'=> 'required|max:9'
        ]);
        $usuario = new usuario;
        $usuario -> nombre = $request ->nombre;
        $usuario -> save();
        return redirect() -> route('usuarios')->with('success', 'Usuario creado');
    }
}
