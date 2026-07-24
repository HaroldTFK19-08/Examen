@extends('layout.app')

@section('content')
<div class="min-h-screen py-10 px-6">
    <!-- Tarjeta del cliente -->
    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Encabezado -->
        <div class="bg-blue-950 px-6 py-4 flex justify-between items-center">
            <h2 class="text-2xl font-bold text-white">
                Información del Camionero
            </h2>
            <a href="{{ route('trucks.index') }}"
                class="bg-white text-blue-950 px-4 py-2 rounded-lg font-semibold hover:bg-gray-200 transition">
                Volver
            </a>
        </div>
        <!-- Información -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-8">
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase">
                    Nombre
                </h3>
                <p class="text-lg text-gray-800 mt-1">
                    {{ $camionero->name }}
                </p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase">
                    Teléfono
                </h3>
                <p class="text-lg text-gray-800 mt-1">
                    {{ $camionero->cellphone }}
                </p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase">
                    Poblacion
                </h3>
                <p class="text-lg text-gray-800 mt-1">
                    {{ $camionero->poblacion }}
                </p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase">
                    Salario
                </h3>
                <p class="text-lg text-gray-800 mt-1">
                    {{ $camionero->salario }}
                </p>
            </div>
            <div>
                    <label class="block text-gray-500 font-semibold mb-2">
                        Camion
                    </label>
                    <div class="border border-gray-300 rounded-lg px-4 py-3 bg-gray-50">
                        {{ $camionero->truck->placa ?? 'Sin camion' }}
                    </div>
            </div>
        </div>
    </div>
    <table class="w-full text-center border-collapse">
            <thead class="bg-blue-950 text-white">
                <tr>
                    <th class="px-6 py-3">Paquetes</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($camionero->packages as $consulta)
                    <tr class="border-b hover:bg-gray-100 transition">
                        <td class="px-6 py-4">
                            {{ $camionero->packages->descripcion }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="py-6 text-gray-500 italic">
                            No hay registros.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection