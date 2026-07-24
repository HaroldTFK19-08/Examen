<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Province;

class ProvinceController extends Controller
{
    //
    public function create(){
        return view('provinces.create');
    }
    public function store(Request $request){
        Province::create($request->all());
        return redirect()->route('provinces.index');
    }
    public function index(){
        $provincias = Province::all();
        return view('provinces.index',compact('provincias'));
    }
    public function show(int $id){
        $provincia = Province::find($id);
        return view('provinces.show',compact('provincia'));
    }
    public function edit(Province $provincias){
        return view('provinces.edit', compact('provincias'));
    }
    public function update(Request $request, Province $provincias){
    //metodo mas sencillo sin nesecidad de poner todo lo que pertenece a esa tabla
        $provincias->update($request->all());
        return redirect()->route('provinces.index');
    }
    //Destroy se encuentra el registro para luego eliminarlo..
    public function destroy(Province $provincias){
        $provincias->delete();
        return redirect()->route('provinces.index');
    }
}
