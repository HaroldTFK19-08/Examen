@extends('layout.app')

@section('content')
<div class="min-h-screen py-10 px-6">
    <div class="max-w-7xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-blue-950 flex justify-between items-center px-6 py-4">
            <h2 class="text-2xl font-bold text-white">
                Paquetes
            </h2>
            <a href="{{ route('paquetes.create') }}" class="bg-white text-blue-950 px-4 py-2 rounded-lg font-semibold hover:bg-gray-200 transition">
                + Nuevo Paquete
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-6 py-4">Descripcion</th>
                        <th class="px-6 py-4">Direccion</th>
                        <th class="px-6 py-4">Usuario</th>
                        <th class="px-6 py-4">Provincia</th>
                        <th class="px-6 py-4">Camionero</th>
                        <th class="px-6 py-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paquetes as $paquete)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4">
                                {{ $paquete->descripcion }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $paquete->direccion }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $paquete->user->name ?? 'Sin cliente' }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $paquete->province->name ?? 'Sin provincia' }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $paquete->trucker->name ?? 'Sin camionero' }}
                            </td>
                            <td>
                                <div class="flex justify-center gap-4">
                                    <!-- Ver -->
                                    <a href="{{ route('paquetes.show', $paquete->id) }}" class="bg-blue-600 text-white px-3 py-2 rounded-lg hover:bg-blue-700 transition">
                                        Ver
                                    </a>
                                    <!-- Editar -->
                                    <a href="{{ route('paquetes.edit', $paquete->id) }}" class="bg-yellow-500 text-white px-3 py-2 rounded-lg hover:bg-yellow-600 transition">
                                        Editar
                                    </a>
                                    <!-- Eliminar -->
                                    <form action="{{ route('paquetes.destroy', $paquete->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            onclick="return confirm('¿Está seguro de eliminar este cliente?')"
                                            class="bg-red-600 text-white px-3 py-2 rounded-lg hover:bg-red-700 transition">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-gray-500">
                                No hay compras registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection