@extends('layout.app')
@section('content')
<div class="min-h-screen flex justify-center items-center py-10">
    <div class="w-full max-w-lg bg-white rounded-xl shadow-lg p-8">
        <h2 class="text-3xl font-bold text-blue-950 text-center mb-8">
            Editar Usuario
        </h2>
        <form action="{{ route('truckers.update', $camioneros) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Nombre
                </label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $camioneros->name) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-900"
                    placeholder="Ingrese su nombre">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Teléfono
                </label>
                <input
                    type="text"
                    name="cellphone"
                    value="{{ old('cellphone', $camioneros->cellphone) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-900"
                    placeholder="Teléfono">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Poblacion
                </label>
                <input
                    type="text"
                    name="poblacion"
                    value="{{ old('poblacion', $camioneros->poblacion) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-900"
                    placeholder="Teléfono">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Salario
                </label>
                <input
                    type="text"
                    name="cellphone"
                    value="{{ old('salario', $camioneros->salario) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-900"
                    placeholder="Teléfono">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Camionero
                </label>
                <select
                    name="trucker_id"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-900">
                    @foreach($camioneros as $camionero)
                        <option
                            value="{{ $camionero->id }}"
                            @selected($paquetes->paquete_id == $camionero->id)>
                            {{ $camionero->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex justify-between gap-4">
                <a href="{{ route('users.index') }}" class="w-1/2 text-center bg-gray-300 text-gray-800 py-3 rounded-lg font-semibold hover:bg-gray-400 transition">
                    Cancelar
                </a>
                <button
                    type="submit"
                    class="w-1/2 bg-blue-950 text-white py-3 rounded-lg font-semibold hover:bg-blue-800 transition">
                    <a href="{{route('users.index')}}">Actualizar</a>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection