<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Truck;
use App\Models\Trucker;

class TruckerController extends Controller
{
    //
    public function index(){
        $camioneros = Trucker::all();
        return view('truckers.index',compact('camioneros'));
    }
    public function store(Request $request){
        Trucker::create($request->all());
        return redirect()->route('truckers.index');
    }
    public function create(){
        $camiones= Truck::all();
        return view('truckers.create', compact('camiones'));
    }
    public function show (int $id){
        $camionero=Trucker::find($id);
        return view('truckers.show',compact('camionero'));
    }
    public function edit(Trucker $camioneros){
        // Traemos todos los registros de las tablas foráneas
        $camiones=Truck::all();
        //  Enviamos todo a la vista con compact
        return view('truckers.edit', compact('camioneros', 'camiones'));
    }
    public function update(Request $request, Trucker $camioneros){
    //metodo mas sencillo sin nesecidad de poner todo lo que pertenece a esa tabla
        $camioneros->update($request->all());
        return redirect()->route('truckers.index');
    }
    //Destroy se encuentra el registro para luego eliminarlo..
    public function destroy(Trucker $camioneros){
        $camioneros->delete();
        return redirect()->route('truckers.index');
    }
}
