@extends('layout.app')
@section('content')
<div class="min-h-screen flex justify-center items-center py-10">
    <div class="w-full max-w-lg bg-white rounded-xl shadow-lg p-8">
        <h2 class="text-3xl font-bold text-blue-950 text-center mb-8">
            Editar Usuario
        </h2>
        <form action="{{ route('trucks.update', $camiones) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Marca
                </label>
                <input
                    type="text"
                    name="marca"
                    value="{{ old('placa', $camiones->marca) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-900"
                    placeholder="Ingrese su nombre">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Modelo
                </label>
                <input
                    type="text"
                    name="modelo"
                    value="{{ old('modelo', $camiones->modelo) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-900"
                    placeholder="Direccion">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Cilindraje
                </label>
                <input
                    type="text"
                    name="cilindraje"
                    value="{{ old('cellphone', $camiones->cilindraje) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-900"
                    placeholder="Teléfono">
            </div>
            <div class="flex justify-between gap-4">
                <a href="{{ route('trucks.index') }}" class="w-1/2 text-center bg-gray-300 text-gray-800 py-3 rounded-lg font-semibold hover:bg-gray-400 transition">
                    Cancelar
                </a>
                <button
                    type="submit"
                    class="w-1/2 bg-blue-950 text-white py-3 rounded-lg font-semibold hover:bg-blue-800 transition">
                    <a href="{{route('trucks.index')}}">Actualizar</a>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection