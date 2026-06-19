<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Mis Sitios Favoritos
            </h2>
            <a href="{{ route('sitios.create') }}" style="background-color: #4f46e5; color: white; padding: 8px 16px; border-radius: 6px; font-size: 14px; font-weight: 600; text-decoration: none;">
                + Agregar sitio
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Buscador y filtros --}}
            <div class="bg-white shadow rounded-lg p-4">
                <form method="GET" action="{{ route('sitios.index') }}" class="flex flex-wrap gap-3 items-end">
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm text-gray-600 mb-1">Buscar por título</label>
                        <input type="text" name="buscar" value="{{ request('buscar') }}"
                               placeholder="Ej: Laravel..."
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div class="min-w-[180px]">
                        <label class="block text-sm text-gray-600 mb-1">Filtrar por categoría</label>
                        <select name="categoria" class="w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Todas las categorías</option>
                            @foreach ($categorias as $cat)
                                <option value="{{ $cat }}" {{ request('categoria') === $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display: flex; align-items: flex-end;">
                        <button type="submit" style="background-color: #4f46e5; color: white; padding: 8px 16px; border-radius: 6px; font-size: 14px; font-weight: 600; border: none; cursor: pointer;">
                            Buscar
                        </button>
                    </div>
                    @if(request('buscar') || request('categoria'))
                        <div style="display: flex; align-items: flex-end;">
                            <a href="{{ route('sitios.index') }}" style="background-color: #6b7280; color: white; padding: 8px 16px; border-radius: 6px; font-size: 14px; font-weight: 600; text-decoration: none; display: inline-block;">
                                Limpiar
                            </a>
                        </div>
                    @endif
                </form>
            </div>

            {{-- Tabla de sitios --}}
            <div class="bg-white shadow rounded-lg overflow-hidden">
                @if($sitios->isEmpty())
                    <div style="text-align: center; padding: 60px 20px;">
                        <p style="font-size: 40px; margin-bottom: 12px;">🔖</p>
                        @if(request('buscar') || request('categoria'))
                            <p style="font-size: 16px; font-weight: 600; color: #374151; margin-bottom: 8px;">No se encontraron sitios con ese criterio de búsqueda.</p>
                            <a href="{{ route('sitios.index') }}" style="color: #4f46e5; font-size: 14px;">Ver todos mis sitios</a>
                        @else
                            <p style="font-size: 16px; font-weight: 600; color: #374151; margin-bottom: 8px;">No tienes sitios favoritos aún.</p>
                            <a href="{{ route('sitios.create') }}" style="color: #4f46e5; font-size: 14px;">Agregar el primero</a>
                        @endif
                    </div>
                @else
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Título</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Categoría</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">URL</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Destacado</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach ($sitios as $sitio)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ $sitio->titulo }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-block px-2 py-0.5 text-xs rounded-full bg-indigo-100 text-indigo-700">
                                        {{ $sitio->categoria }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-blue-600">
                                    <a href="{{ $sitio->url }}" target="_blank" class="hover:underline truncate block max-w-xs">
                                        {{ $sitio->url }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-sm text-center">
                                    @if($sitio->destacado)
                                        <span class="text-yellow-500 text-lg" title="Destacado">★</span>
                                    @else
                                        <span class="text-gray-300 text-lg">☆</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right text-sm space-x-2">
                                    <a href="{{ route('sitios.edit', $sitio) }}"
                                    onmouseover="this.style.backgroundColor='#d97706'"
                                    onmouseout="this.style.backgroundColor='#f59e0b'"
                                    style="background-color: #f59e0b; color: white; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-block;">
                                        Editar
                                    </a>
                                    <form action="{{ route('sitios.destroy', $sitio) }}" method="POST" style="display: inline-block;"
                                        onsubmit="return confirm('¿Seguro que deseas eliminar este sitio?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onmouseover="this.style.backgroundColor='#b91c1c'"
                                                onmouseout="this.style.backgroundColor='#ef4444'"
                                                style="background-color: #ef4444; color: white; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600; border: none; cursor: pointer;">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="px-6 py-4">
                        {{ $sitios->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>