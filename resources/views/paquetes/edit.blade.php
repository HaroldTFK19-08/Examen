@extends('layout.app')

@section('content')
<div class="min-h-screen flex justify-center items-center py-10">
    <div class="w-full max-w-lg bg-white rounded-xl shadow-lg p-8">
        <h2 class="text-3xl font-bold text-blue-950 text-center mb-8">
            Editar Paquete
        </h2>
        <form action="{{ route('paquetes.update', $paquetes->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Descripcion
                </label>
                <input
                    type="text"
                    name="descripcion"
                    value="{{ old('descripcion', $paquetes->descripcion) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-900">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Direccion
                </label>
                <input
                    type="text"
                    name="direccion"
                    value="{{ old('direccion', $paquetes->direccion) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-900">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Usuario
                </label>
                <select
                    name="user_id"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-900">
                    @foreach($usuarios as $usuario)
                        <option
                            value="{{ $usuario->id }}"
                            @selected($paquetes->user_id == $usuario->id)>
                            {{ $usuario->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Provincia
                </label>
                <select
                    name="province_id"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-900">
                    @foreach($provincias as $provincia)
                        <option
                            value="{{ $provincia->id }}"
                            @selected($paquetes->provincia_id == $provincia->id)>
                            {{ $provincia->name }}
                        </option>
                    @endforeach
                </select>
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
                <a href="{{ route('paquetes.index') }}" class="w-1/2 text-center bg-gray-300 text-gray-800 py-3 rounded-lg font-semibold hover:bg-gray-400 transition">
                    Cancelar
                </a>
                <button
                    type="submit"
                    class="w-1/2 bg-blue-950 text-white py-3 rounded-lg font-semibold hover:bg-blue-800 transition">
                    Actualizar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection