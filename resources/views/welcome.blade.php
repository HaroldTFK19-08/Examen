@extends('layout.app')

@section('content')
    <section class="bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 py-16 lg:py-24">
            <div class="grid lg:grid-cols-2 gap-10 items-center">
            {{-- Texto principal --}}
            <div>
                <span class="inline-block bg-blue-100 text-blue-700 text-sm font-semibold px-3 py-1 rounded-full">
                    +500 vehículos disponibles
                </span>
                <h1 class="mt-4 text-4xl lg:text-6xl font-bold text-gray-900 leading-tight">
                    Encuentra el auto ideal para ti
                </h1>
                <p class="mt-6 text-lg text-gray-600">
                    Nuevos y usados certificados, financiación rápida y garantía en cada compra.
                    Compara modelos, precios y agenda tu prueba de manejo en minutos.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row gap-4">
                    <a href=""
                    class="bg-blue-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-blue-700 transition text-center">
                        Ver inventario
                    </a>

                    <a href=""
                    class="border border-gray-300 text-gray-700 px-6 py-3 rounded-xl font-semibold hover:bg-gray-100 transition text-center">
                        Agendar prueba
                    </a>
                </div>
            </div>
            {{-- Imagen principal --}}
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=80"
                    alt="Auto deportivo"
                    class="w-full h-105 object-cover rounded-3xl shadow-2xl">
                <div class="absolute -bottom-6 left-6 bg-white rounded-2xl shadow-lg p-5">
                    <p class="text-sm text-gray-500">Desde</p>
                    <p class="text-2xl font-bold text-gray-900">$59.900.000</p>
                    <p class="text-sm text-gray-500">Financiación hasta 72 meses</p>
                </div>
            </div>
        </div>
    </div>
    </section>
    {{-- Sección de autos destacados --}}
    <section class="max-w-7xl mx-auto px-6 py-16">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Autos destacados</h2>
                <p class="text-gray-600 mt-1">Los modelos más buscados esta semana.</p>
            </div>
    ```
        <a href=""
        class="text-blue-600 font-semibold hover:underline">
            Ver todos
        </a>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        {{-- Tarjeta 1 --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition">
            <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=900&q=80"
                alt="Mazda CX-5"
                class="w-full h-52 object-cover">
            <div class="p-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Mazda CX-5</h3>
                        <p class="text-gray-500">2024 • 12.000 km • Automática</p>
                    </div>
                    <span class="text-sm font-semibold text-green-700 bg-green-100 px-2 py-1 rounded-lg">Garantía</span>
                </div>
                <div class="mt-5 flex items-center justify-between">
                    <span class="text-2xl font-bold text-gray-900">$128.900.000</span>
                    <a href="#" class="text-blue-600 font-semibold hover:underline">Ver detalle</a>
                </div>
            </div>
        </div>
        {{-- Tarjeta 2 --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition">
            <img src="https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&w=900&q=80"
                alt="Toyota Corolla"
                class="w-full h-52 object-cover">
            <div class="p-5">
                <h3 class="text-xl font-bold text-gray-900">Toyota Corolla</h3>
                <p class="text-gray-500 mt-1">2023 • 18.500 km • Automática</p>
                <div class="mt-5 flex items-center justify-between">
                    <span class="text-2xl font-bold text-gray-900">$98.500.000</span>
                    <a href="#" class="text-blue-600 font-semibold hover:underline">Ver detalle</a>
                </div>
            </div>
        </div>
        {{-- Tarjeta 3 --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition">
            <img src="https://images.unsplash.com/photo-1542282088-fe8426682b8f?auto=format&fit=crop&w=900&q=80"
                alt="Chevrolet Tracker"
                class="w-full h-52 object-cover">
            <div class="p-5">
                <h3 class="text-xl font-bold text-gray-900">Chevrolet Tracker</h3>
                <p class="text-gray-500 mt-1">2025 • 5.000 km • Automática</p>
                <div class="mt-5 flex items-center justify-between">
                    <span class="text-2xl font-bold text-gray-900">$112.000.000</span>
                    <a href="#" class="text-blue-600 font-semibold hover:underline">Ver detalle</a>
                </div>
            </div>
        </div>
    </div>
    </section>
@endsection