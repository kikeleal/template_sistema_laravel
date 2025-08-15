<div class="p-6 max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Catálogos</h1>
        @can('catalogs.create')
        <button wire:click="openCreate" class="px-3 py-2 rounded bg-blue-600 text-white text-sm">Nuevo catálogo</button>
        @endcan
    </div>

    <input type="text" wire:model.live="q" class="w-full border rounded p-2 mb-4" placeholder="Buscar por nombre o slug...">

    {{-- Formulario (crear/editar) --}}
    @if($showForm)
    <div class="bg-white rounded-xl shadow p-4 mb-6">
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm text-gray-700">Nombre</label>
                <input type="text" wire:model.defer="name" class="w-full border rounded p-2 mt-1">
                @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm text-gray-700">Slug</label>
                <input type="text" wire:model.defer="slug" class="w-full border rounded p-2 mt-1">
                @error('slug') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-2">
                <label class="text-sm text-gray-700">Descripción</label>
                <textarea wire:model.defer="description" rows="2" class="w-full border rounded p-2 mt-1"></textarea>
                @error('description') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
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

    {{-- Tabla --}}
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left text-xs text-gray-600 p-3">Nombre</th>
                    <th class="text-left text-xs text-gray-600 p-3">Slug</th>
                    <th class="text-left text-xs text-gray-600 p-3">Estado</th>
                    <th class="text-left text-xs text-gray-600 p-3">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($catalogs as $c)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3">
                            <div class="font-medium">{{ $c->name }}</div>
                            @if($c->description)
                                <div class="text-xs text-gray-500">{{ $c->description }}</div>
                            @endif
                        </td>
                        <td class="p-3 text-sm">{{ $c->slug }}</td>
                        <td class="p-3">
                            <span class="text-xs px-2 py-1 rounded {{ $c->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ $c->is_active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="p-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('catalogs.items', $c) }}"
                                   class="px-2 py-1 rounded bg-indigo-600 text-white text-sm">Items</a>

                                @can('catalogs.update')
                                <button wire:click="edit({{ $c->id }})" class="px-2 py-1 rounded bg-gray-200 text-sm">Editar</button>
                                <button wire:click="toggleActive({{ $c->id }})" class="px-2 py-1 rounded bg-yellow-500 text-white text-sm">
                                    {{ $c->is_active ? 'Desactivar' : 'Activar' }}
                                </button>
                                @endcan

                                @can('catalogs.delete')
                                <button wire:click="delete({{ $c->id }})"
                                        onclick="return confirm('¿Eliminar catálogo? Esto elimina también sus items.')"
                                        class="px-2 py-1 rounded bg-red-600 text-white text-sm">Eliminar</button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="p-3">
            {{ $catalogs->links() }}
        </div>
    </div>
</div>