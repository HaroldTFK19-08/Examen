@extends('layout.app')

@section('content')
<div class="min-h-screen py-10 px-6">
    <br>
    <div class="max-w-6xl mx-auto bg-white shadow-lg rounded-xl overflow-hidden">
        <div class="bg-blue-950 px-6 py-4 flex justify-between items-center">
            <h2 class="text-2xl font-bold text-white">
                Lista de Usuarios
            </h2>
            <a href="{{ route('users.create') }}" class="bg-white text-blue-950 px-4 py-2 rounded-lg font-semibold hover:bg-gray-200 transition">
                + Nuevo usuario
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-6 py-4">Nombre</th>
                        <th class="px-6 py-4">Direccion</th>
                        <th class="px-6 py-4">Teléfono</th>
                        <th class="px-6 py-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usuario)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $usuario->name }}</td>
                            <td class="px-6 py-4">{{ $usuario->location }}</td>
                            <td class="px-6 py-4">{{ $usuario->cellphone }}</td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2">
                                    <!-- Ver -->
                                    <a href="{{ route('users.show', $usuario->id) }}" class="bg-blue-600 text-white px-3 py-2 rounded-lg hover:bg-blue-700 transition">
                                        Ver
                                    </a>
                                    <!-- Editar -->
                                    <a href="{{ route('users.edit', $usuario->id) }}" class="bg-yellow-500 text-white px-3 py-2 rounded-lg hover:bg-yellow-600 transition">
                                        Editar
                                    </a>
                                    <!-- Eliminar -->
                                    <form action="{{ route('users.destroy', $usuario->id) }}" method="POST">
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
                            <td colspan="4" class="text-center py-8 text-gray-500">
                                No hay clientes registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection