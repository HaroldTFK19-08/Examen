<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    //
    public function create(){
        return view('users.create');
    }
    public function store(Request $request){
        User::create($request->all());
        return redirect()->route('users.index');
    }
    public function index(){
        $usuarios = User::all();
        return view('users.index',compact('usuarios'));
    }
    public function show(int $id){
        $usuario = User::with(['packages.province'])->find($id);
        return view('users.show',compact('usuario'));
    }
    public function edit(User $usuarios){
        return view('users.edit', compact('usuarios'));
    }
    public function update(Request $request, User $usuarios){
    //metodo mas sencillo sin nesecidad de poner todo lo que pertenece a esa tabla
        $usuarios->update($request->all());
        return redirect()->route('users.index');
    }
    //Destroy se encuentra el registro para luego eliminarlo..
    public function destroy(User $usuarios){
        $usuarios->delete();
        return redirect()->route('users.index');
    }
}
