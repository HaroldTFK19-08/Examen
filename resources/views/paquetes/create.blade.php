@extends('layout.app')

@section('content')
<div class="min-h-screen flex justify-center items-center py-10">
    <div class="w-full max-w-lg bg-white rounded-xl shadow-lg p-8">
        <h2 class="text-3xl font-bold text-blue-950 text-center mb-8">
            Registrar Paquete
        </h2>
        <form action="{{ route('paquetes.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Descripcion
                </label>
                <input
                    type="text"
                    name="descripcion"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-900"
                    placeholder="Ingrese la fecha de la compra">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Direccion
                </label>
                <input
                    type="text"
                    name="direccion"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-900"
                    placeholder="Ingrese el precio del automovil">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Usuario
                </label>
                <select
                    name="user_id"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-900">
                    @if($usuarios->isEmpty())
                        <option disabled selected>No hay usuarios registrados</option>
                    @else
                        <option disabled selected>Seleccione un usuario</option>
                        @foreach($usuarios as $usuario)
                            <option value="{{ $usuario->id }}">
                                {{ $usuario->name }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Provincia
                </label>
                <select
                    name="province_id"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-900">
                    @if($provincias->isEmpty())
                        <option disabled selected>No hay provincias registrados</option>
                    @else
                        <option disabled selected>Seleccione una provincia</option>
                        @foreach($provincias as $provincia)
                            <option value="{{ $provincia->id }}">
                                {{ $provincia->name }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Camionero
                </label>
                <select
                    name="trucker_id"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-900">
                    @if($camioneros->isEmpty())
                        <option disabled selected>No hay camioneros registrados</option>
                    @else
                        <option disabled selected>Seleccione un camionero</option>
                        @foreach($camioneros as $camionero)
                            <option value="{{ $camionero->id }}">
                                {{ $camionero->name }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
            <button
                type="submit"
                class="w-full bg-blue-950 text-white py-3 rounded-lg font-semibold hover:bg-blue-800 transition duration-300">
                Registrar Compra
            </button>
        </form>
    </div>
</div>
@endsection