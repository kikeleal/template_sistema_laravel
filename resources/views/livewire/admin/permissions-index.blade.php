<div class="p-6 max-w-5xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Permisos</h1>

    <div class="bg-white rounded-xl shadow p-4 mb-6">
        <form wire:submit.prevent="createPermission" class="flex gap-3 items-start">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700">Nuevo permiso</label>
                <input type="text" wire:model.defer="newPermission" class="mt-1 w-full border rounded-lg p-2" placeholder="ej. users.view">
                @error('newPermission') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="pt-6">
                <button class="px-4 py-2 rounded-lg bg-blue-600 text-white">Crear</button>
            </div>
        </form>
    </div>

    <div class="flex items-center gap-3 mb-4">
        <input type="text" wire:model.live="q" class="border rounded-lg p-2 w-full" placeholder="Buscar permiso...">
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left text-xs font-semibold text-gray-600 p-3">Permiso</th>
                    <th class="text-left text-xs font-semibold text-gray-600 p-3">Guard</th>
                    <th class="text-left text-xs font-semibold text-gray-600 p-3">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($permissions as $perm)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3">{{ $perm->name }}</td>
                        <td class="p-3 text-sm text-gray-600">{{ $perm->guard_name }}</td>
                        <td class="p-3">
                            <button wire:click="deletePermission({{ $perm->id }})"
                                    class="px-2 py-1 rounded bg-red-600 text-white text-sm"
                                    onclick="return confirm('¿Eliminar permiso?')">
                                Eliminar
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="p-3">
            {{ $permissions->links() }}
        </div>
    </div>
</div>