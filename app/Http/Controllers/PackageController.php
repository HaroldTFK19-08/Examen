<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\Trucker;
use App\Models\Province;
use App\Models\User;

class PackageController extends Controller
{
    //
    public function index(){
        $paquetes = Package::all();
        return view('paquetes.index',compact('paquetes'));
    }
    public function store(Request $request){
        Package::create($request->all());
        return redirect()->route('paquetes.index');
    }
    public function create(){
        $camioneros = Trucker::all();
        $usuarios = User::all();
        $provincias = Province::all();
        return view('paquetes.create', compact('camioneros','usuarios','provincias'));
    }
    public function show(int $id){
        $paquete = Package::with(['trucker'])->findOrFail($id);
        return view('paquetes.show', compact('paquete'));
    }
    public function edit(Package $paquetes){
        $camioneros = Trucker::all();
        $usuarios = User::all();
        $provincias = Province::all();
        return view('paquetes.edit', compact('camioneros','usuarios','provincias','paquetes'));
    }
    public function update(Request $request, Package $paquetes){
        $paquetes->update($request->all());
        return redirect()->route('paquetes.index');
    }
    public function destroy(Package $paquetes){
        $paquetes->delete();
        return redirect()->route('paquetes.index');
    }
}
