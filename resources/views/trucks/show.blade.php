@extends('layout.app')

@section('content')
<div class="min-h-screen py-10 px-6">
    <!-- Tarjeta del cliente -->
    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Encabezado -->
        <div class="bg-blue-950 px-6 py-4 flex justify-between items-center">
            <h2 class="text-2xl font-bold text-white">
                Información del Camion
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
                    Placa
                </h3>
                <p class="text-lg text-gray-800 mt-1">
                    {{ $camion->placa }}
                </p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase">
                    Cilindraje
                </h3>
                <p class="text-lg text-gray-800 mt-1">
                    {{ $camion->cilindraje }}
                </p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase">
                    Modelo
                </h3>
                <p class="text-lg text-gray-800 mt-1">
                    {{ $camion->modelo }}
                </p>
            </div>
        </div>
    </div>
    <!-- Tabla -->
    <div class="max-w-3xl mx-auto mt-8 bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gray-100 px-6 py-4 border-b">
            <h3 class="text-xl font-semibold text-gray-800">
                Paquetes y provincia
            </h3>
        </div>
        <table class="w-full text-center border-collapse">
            <thead class="bg-blue-950 text-white">
                <tr>
                    <th class="px-6 py-3">Paquetes</th>
                    <th class="px-6 py-3">Provincia</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($camion->trucker as $consulta)
                    <tr class="border-b hover:bg-gray-100 transition">
                        <td class="px-6 py-4">
                            {{ $consulta->trucker->name }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $consulta->province->name }}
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