<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Truck;

class TruckController extends Controller
{
    //
    public function create(){
        return view('trucks.create');
    }
    public function store(Request $request){
        Truck::create($request->all());
        return redirect()->route('trucks.index');
    }
    public function index(){
        $camiones = Truck::all();
        return view('trucks.index',compact('camiones'));
    }
    public function show(int $id){
        $camion = Truck::with(['trucker.packages'])->find($id);
        return view('trucks.show',compact('camion'));
    }
    public function edit(Truck $camiones){
        return view('trucks.edit', compact('camiones'));
    }
    public function update(Request $request,Truck $camiones){
    //metodo mas sencillo sin nesecidad de poner todo lo que pertenece a esa tabla
        $camiones->update($request->all());
        return redirect()->route('trucks.index');
    }
    //Destroy se encuentra el registro para luego eliminarlo..
    public function destroy(Truck $camiones){
        $camiones->delete();
        return redirect()->route('trucks.index');
    }
}
