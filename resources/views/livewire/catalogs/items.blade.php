<div class="p-6 max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <div>
            <a href="{{ route('catalogs.index') }}" class="text-sm text-indigo-600">&larr; Catálogos</a>
            <h1 class="text-2xl font-bold">Items: {{ $catalog->name }}</h1>
            <p class="text-xs text-gray-500">Slug: {{ $catalog->slug }}</p>
        </div>
        @can('catalogs.create')
        <button wire:click="openCreate" class="px-3 py-2 rounded bg-blue-600 text-white text-sm">Nuevo item</button>
        @endcan
    </div>

    <input type="text" wire:model.live="q" class="w-full border rounded p-2 mb-4" placeholder="Buscar por etiqueta o código...">

    {{-- Formulario item --}}
    @if($showForm)
    <div class="bg-white rounded-xl shadow p-4 mb-6">
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm text-gray-700">Código (opcional)</label>
                <input type="text" wire:model.defer="code" class="w-full border rounded p-2 mt-1">
                @error('code') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm text-gray-700">Etiqueta</label>
                <input type="text" wire:model.defer="label" class="w-full border rounded p-2 mt-1">
                @error('label') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="text-sm text-gray-700">Meta (JSON opcional)</label>
                <textarea wire:model.defer="meta_json" rows="6" class="w-full border rounded p-2 mt-1"
                    placeholder='{"color":"negro","capacidad":5}'></textarea>
                @error('meta_json') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                <p class="text-xs text-gray-500 mt-1">Puedes guardar datos libres por catálogo (p. ej. { "precio": 100, "unidad": "km" }).</p>
            </div>

            <div class="flex items-center gap-2">
                <input id="act" type="checkbox" wire:model="is_active">
                <label for="act" class="text-sm text-gray-700">Activo</label>
            </div>
        </div>

        <div class="mt-4 flex gap-2">
            <button wire:click="save" class="px-3 py-2 rounded bg-green-600 text-white text-sm">Guardar</button>
            <button wire:click="$set('showForm', false)" class="px-3 py-2 rounded bg-gray-200 text-sm">Cancelar</button>
        </div>
    </div>
    @endif

    {{-- Tabla de items --}}
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left text-xs text-gray-600 p-3">Código</th>
                    <th class="text-left text-xs text-gray-600 p-3">Etiqueta</th>
                    <th class="text-left text-xs text-gray-600 p-3">Estado</th>
                    <th class="text-left text-xs text-gray-600 p-3">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($items as $i)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3 text-sm">{{ $i->code }}</td>
                        <td class="p-3">
                            <div class="font-medium">{{ $i->label }}</div>
                            @if($i->meta)
                                <pre class="text-xs text-gray-500 mt-1 overflow-auto max-h-24">{{ json_encode($i->meta, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>
                            @endif
                        </td>
                        <td class="p-3">
                            <span class="text-xs px-2 py-1 rounded {{ $i->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ $i->is_active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="p-3">
                            <div class="flex flex-wrap gap-2">
                                @can('catalogs.update')
                                <button wire:click="edit({{ $i->id }})" class="px-2 py-1 rounded bg-gray-200 text-sm">Editar</button>
                                @endcan
                                @can('catalogs.delete')
                                <button wire:click="delete({{ $i->id }})"
                                        onclick="return confirm('¿Eliminar item?')"
                                        class="px-2 py-1 rounded bg-red-600 text-white text-sm">Eliminar</button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="p-3">
            {{ $items->links() }}
        </div>
    </div>
</div>