<div class="p-6 max-w-6xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Roles</h1>

    {{-- Alta rápida de rol --}}
    <div class="bg-white rounded-xl shadow p-4 mb-6">
        <form wire:submit.prevent="createRole" class="flex gap-3 items-start">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700">Nuevo rol</label>
                <input type="text" wire:model.defer="newRole" class="mt-1 w-full border rounded-lg p-2" placeholder="ej. admin_contabilidad">
                @error('newRole') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="pt-6">
                <button class="px-4 py-2 rounded-lg bg-blue-600 text-white">Crear</button>
            </div>
        </form>
    </div>

    {{-- Buscador --}}
    <div class="flex items-center gap-3 mb-4">
        <input type="text" wire:model.live="q" class="border rounded-lg p-2 w-full" placeholder="Buscar rol...">
    </div>

    {{-- Tabla de roles --}}
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left text-xs font-semibold text-gray-600 p-3">Rol</th>
                    <th class="text-left text-xs font-semibold text-gray-600 p-3">Guard</th>
                    <th class="text-left text-xs font-semibold text-gray-600 p-3">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($roles as $role)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3">
                            @if($roleEditingId === $role->id)
                                <div class="flex gap-2">
                                    <input type="text" wire:model.defer="roleEditingName" class="border rounded p-1">
                                    <button wire:click="saveEdit" class="px-2 py-1 rounded bg-green-600 text-white text-sm">Guardar</button>
                                </div>
                                @error('roleEditingName') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            @else
                                <span class="font-medium">{{ $role->name }}</span>
                            @endif
                        </td>
                        <td class="p-3 text-sm text-gray-600">{{ $role->guard_name }}</td>
                        <td class="p-3">
                            <div class="flex items-center gap-2">
                                @if($roleEditingId !== $role->id)
                                    <button wire:click="startEdit({{ $role->id }})" class="px-2 py-1 rounded bg-gray-200 text-sm">Renombrar</button>
                                @endif
                                <button wire:click="toggleOpen({{ $role->id }})" class="px-2 py-1 rounded bg-indigo-600 text-white text-sm">
                                    {{ $openRoleId === $role->id ? 'Ocultar' : 'Permisos' }}
                                </button>
                                @if(!in_array($role->name, ['superadmin']))
                                    <button wire:click="deleteRole({{ $role->id }})" class="px-2 py-1 rounded bg-red-600 text-white text-sm"
                                        onclick="return confirm('¿Eliminar rol?')">Eliminar</button>
                                @endif
                            </div>
                        </td>
                    </tr>

                    {{-- Permisos del rol (acordeón) --}}
                    @if($openRoleId === $role->id)
                        <tr>
                            <td colspan="3" class="bg-gray-50 p-3">
                                @if ($permissions->isEmpty())
                                    <p class="text-sm text-gray-600">No hay permisos creados aún.</p>
                                @else
                                    <div class="grid md:grid-cols-3 gap-2">
                                        @foreach ($permissions as $perm)
                                            <label class="flex items-center gap-2 p-2 bg-white rounded border">
                                                <input type="checkbox"
                                                    @checked($role->hasPermissionTo($perm->name))
                                                    wire:click="togglePerm({{ $role->id }}, '{{ $perm->name }}')">
                                                <span class="text-sm">{{ $perm->name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endif

                @endforeach
            </tbody>
        </table>

        <div class="p-3">
            {{ $roles->links() }}
        </div>
    </div>
</div>