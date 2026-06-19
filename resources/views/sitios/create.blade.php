<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Agregar Sitio Favorito
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">

                @if ($errors->any())
                    <div style="max-width: 600px; margin: 0 auto 20px auto; padding: 14px 20px; background-color: #fee2e2; border: 1px solid #f87171; color: #991b1b; border-radius: 8px; text-align: center; font-weight: 600; font-size: 15px;">
                        ❌ Por favor corrige los siguientes errores:
                        <ul style="margin-top: 8px; text-align: left; font-weight: 400; font-size: 14px; padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('sitios.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Título *</label>
                        <input type="text" name="titulo" value="{{ old('titulo') }}"
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                               placeholder="Ej: Laravel Documentation">
                        @error('titulo')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">URL *</label>
                        <input type="url" name="url" value="{{ old('url') }}"
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                               placeholder="https://ejemplo.com">
                        @error('url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Categoría *</label>
                        <select name="categoria" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Selecciona una categoría</option>
                            @foreach ($categorias as $cat)
                                <option value="{{ $cat }}" {{ old('categoria') === $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                        @error('categoria')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                        <textarea name="descripcion" rows="3"
                                  class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                  placeholder="Breve descripción del sitio (opcional, máx. 500 caracteres)">{{ old('descripcion') }}</textarea>
                        @error('descripcion')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex items-center space-x-2">
                        <input type="checkbox" name="destacado" id="destacado" value="1"
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                               {{ old('destacado') ? 'checked' : '' }}>
                        <label for="destacado" class="text-sm text-gray-700">Marcar como destacado ★</label>
                    </div>

                    <div class="flex justify-end space-x-3 pt-2">
                        <a href="{{ route('sitios.index') }}"
                        style="background-color: #6b7280; color: white; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600; text-decoration: none; display: inline-block;">
                            Cancelar
                        </a>
                        <button type="submit"
                                style="background-color: #4f46e5; color: white; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600; border: none; cursor: pointer;">
                            Guardar sitio
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>