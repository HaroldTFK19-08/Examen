@extends('layout.app')

@section('content')
<div class="min-h-screen flex justify-center items-center py-10">
    <div class="w-full max-w-lg bg-white rounded-xl shadow-lg p-8">
        <h2 class="text-3xl font-bold text-blue-950 text-center mb-8">
            Registrar Provincia
        </h2>
        <form action="{{ route('provinces.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Nombre
                </label>
                <input
                    type="text"
                    name="name"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-900"
                    placeholder="Ingrese su nombre">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Departamento
                </label>
                <input
                    type="text"
                    name="departamento"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-900"
                    placeholder="Departamento">
            </div>
            <button
                type="submit"
                class="w-full bg-blue-950 text-white py-3 rounded-lg font-semibold hover:bg-blue-800 transition duration-300">
                Registrarse
            </button>
        </form>
    </div>
</div>
@endsection