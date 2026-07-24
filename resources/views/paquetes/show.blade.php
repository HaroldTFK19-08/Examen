@extends('layout.app')

@section('content')
<div class="min-h-screen py-10 px-6">

    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">

        <div class="bg-blue-950 px-6 py-4 flex justify-between items-center">
            <h2 class="text-2xl font-bold text-white">
                Información del paquete
            </h2>
            <a href="{{ route('paquetes.index') }}" class="bg-white text-blue-950 px-4 py-2 rounded-lg font-semibold hover:bg-gray-200 transition">
                Volver
            </a>
        </div>
        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-gray-500 font-semibold mb-2">
                        Descripcion
                    </label>
                    <div class="border border-gray-300 rounded-lg px-4 py-3 bg-gray-50">
                        {{ $paquete->descripcion }}
                    </div>
                </div>
                <div>
                    <label class="block text-gray-500 font-semibold mb-2">
                        Direccion
                    </label>
                    <div class="border border-gray-300 rounded-lg px-4 py-3 bg-gray-50">
                        {{ $paquete->direccion }}
                    </div>
                </div>
                <div>
                    <label class="block text-gray-500 font-semibold mb-2">
                        Usuario
                    </label>
                    <div class="border border-gray-300 rounded-lg px-4 py-3 bg-gray-50">
                        {{ $paquete->user->name ?? 'Sin usuario' }}
                    </div>
                </div>
                <div>
                    <label class="block text-gray-500 font-semibold mb-2">
                        Provincia
                    </label>
                    <div class="border border-gray-300 rounded-lg px-4 py-3 bg-gray-50">
                        {{ $paquete->province->name ?? 'Sin provincia' }}
                    </div>
                </div>
                <div>
                    <label class="block text-gray-500 font-semibold mb-2">
                        Camionero
                    </label>
                    <div class="border border-gray-300 rounded-lg px-4 py-3 bg-gray-50">
                        {{ $paquete->trucker->name ?? 'Sin camionero' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection