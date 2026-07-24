@extends('layout.app')

@section('content')
<div class="min-h-screen py-10 px-6">
    <!-- Tarjeta del cliente -->
    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Encabezado -->
        <div class="bg-blue-950 px-6 py-4 flex justify-between items-center">
            <h2 class="text-2xl font-bold text-white">
                Información de la Provincia
            </h2>
            <a href="{{ route('provinces.index') }}"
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
                    {{ $provincia->name }}
                </p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase">
                    Correo Electrónico
                </h3>
                <p class="text-lg text-gray-800 mt-1">
                    {{ $provincia->direccion }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection