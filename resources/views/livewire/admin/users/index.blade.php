<div class="p-6 max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Usuarios</h1>

        <div class="flex items-center gap-3">
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" wire:model="showTrashed">
                <span>Ver dados de baja</span>
            </label>
            @can('users.create')
                <button wire:click="openCreate" class="px-3 py-2 rounded bg-blue-600 text-white text-sm">Nuevo usuario</button>
            @endcan
        </div>
    </div>

    @if($lastGeneratedPassword)
        <div class="mb-4 rounded border border-amber-300 bg-amber-50 p-3 text-sm">
            <strong>Contraseña temporal:</strong>
            <code class="px-2 py-1 bg-amber-100 rounded">{{ $lastGeneratedPassword }}</code>
            <span class="text-gray-600">— guárdala y compártela con el usuario.</span>
        </div>
    @endif

    <div class="mb-4">
        <input type="text" wire:model.live="q" class="w-full border rounded-lg p-2" placeholder="Buscar por nombre o email...">
    </div>

    {{-- Crear --}}
    @if($showCreate)
        <div class="bg-white rounded-xl shadow p-4 mb-6">
            <h2 class="font-semibold mb-3">Crear usuario</h2>
            <div class="grid md:grid-cols-3 gap-4">
                <div>
                    <label class="text-sm text-gray-700">Nombre</label>
                    <input type="text" wire:model.defer="name" class="w-full border rounded p-2 mt-1">
                    @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-sm text-gray-700">Email</label>
                    <input type="email" wire:model.defer="email" class="w-full border rounded p-2 mt-1">
                    @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-sm text-gray-700">Contraseña (opcional)</label>
                    <input type="text" wire:model.defer="password" class="w-full border rounded p-2 mt-1" placeholder="Deja vacío para generar una">
                    @error('password') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="mt-4 flex gap-2">
                <button wire:click="saveCreate" class="px-3 py-2 rounded bg-green-600 text-white text-sm">Guardar</button>
                <button wire:click="$set('showCreate', false)" class="px-3 py-2 rounded bg-gray-200 text-sm">Cancelar</button>
            </div>
        </div>
    @endif

    {{-- Editar --}}
    @if($showEdit)
        <div class="bg-white rounded-xl shadow p-4 mb-6">
            <h2 class="font-semibold mb-3">Editar usuario</h2>
            <div class="grid md:grid-cols-3 gap-4">
                <div>
                    <label class="text-sm text-gray-700">Nombre</label>
                    <input type="text" wire:model.defer="name" class="w-full border rounded p-2 mt-1">
                    @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-sm text-gray-700">Email</label>
                    <input type="email" wire:model.defer="email" class="w-full border rounded p-2 mt-1">
                    @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-sm text-gray-700">Nueva contraseña (opcional)</label>
                    <input type="text" wire:model.defer="password" class="w-full border rounded p-2 mt-1" placeholder="Dejar vacío para mantener">
                    @error('password') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="mt-4 flex gap-2">
                <button wire:click="saveEdit" class="px-3 py-2 rounded bg-green-600 text-white text-sm">Guardar</button>
                <button wire:click="$set('showEdit', false)" class="px-3 py-2 rounded bg-gray-200 text-sm">Cancelar</button>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left text-xs font-semibold text-gray-600 p-3">Nombre</th>
                    <th class="text-left text-xs font-semibold text-gray-600 p-3">Email</th>
                    <th class="text-left text-xs font-semibold text-gray-600 p-3">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($users as $u)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3">
                            <div class="font-medium">
                                {{ $u->name }}
                                @if(method_exists($u, 'trashed') && $u->trashed())
                                    <span class="ml-2 text-xs px-2 py-0.5 rounded bg-gray-200">Baja</span>
                                @endif
                                @if($u->hasRole('super-admin'))
                                    <span class="ml-2 text-xs px-2 py-0.5 rounded bg-purple-100 text-purple-700">super-admin</span>
                                @endif
                            </div>
                        </td>
                        <td class="p-3 text-sm text-gray-600">{{ $u->email }}</td>
                        <td class="p-3">
                            <div class="flex flex-wrap gap-2">
                                @if(!$showTrashed)
                                    @can('users.update')
                                        <button wire:click="editUser({{ $u->id }})" class="px-2 py-1 rounded bg-gray-200 text-sm">Editar</button>
                                        <button wire:click="resetPassword({{ $u->id }})"
                                                class="px-2 py-1 rounded bg-yellow-500 text-white text-sm"
                                                onclick="return confirm('¿Resetear contraseña?')">Reset pass</button>
                                    @endcan
                                    <button wire:click="toggleOpen({{ $u->id }})"
                                            class="px-2 py-1 rounded bg-indigo-600 text-white text-sm">
                                        {{ $openUserId === $u->id ? 'Ocultar' : 'Roles/Permisos' }}
                                    </button>
                                    @can('users.delete')
                                        <button wire:click="deleteUser({{ $u->id }})"
                                                class="px-2 py-1 rounded bg-red-600 text-white text-sm"
                                                onclick="return confirm('¿Dar de baja a este usuario?')">
                                            Baja
                                        </button>
                                    @endcan
                                @else
                                    @can('users.delete')
                                        <button wire:click="restoreUser({{ $u->id }})"
                                                class="px-2 py-1 rounded bg-green-600 text-white text-sm">
                                            Restaurar
                                        </button>
                                    @endcan
                                @endif
                            </div>
                        </td>
                    </tr>

                    @if ($openUserId === $u->id && !$showTrashed)
                        <tr>
                            <td colspan="3" class="bg-gray-50 p-3">
                                <div class="grid md:grid-cols-2 gap-6">
                                    <div class="bg-white rounded-lg border p-3">
                                        <h2 class="font-semibold mb-2">Roles</h2>
                                        <div class="space-y-2 max-h-60 overflow-auto pr-1">
                                            @foreach ($rolesAll as $rname)
                                                <label class="flex items-center gap-2">
                                                    <input type="checkbox" value="{{ $rname }}" wire:model="rolesSelected">
                                                    <span class="text-sm">{{ $rname }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                        @can('users.update')
                                            <button wire:click="saveRoles({{ $u->id }})"
                                                    class="mt-3 px-3 py-1 rounded bg-blue-600 text-white text-sm">Guardar roles</button>
                                        @endcan
                                    </div>

                                    <div class="bg-white rounded-lg border p-3">
                                        <h2 class="font-semibold mb-2">Permisos directos</h2>
                                        <p class="text-xs text-gray-500 mb-2">(Se suman a los permisos otorgados por roles.)</p>
                                        <div class="space-y-2 max-h-60 overflow-auto pr-1">
                                            @foreach ($permsAll as $pname)
                                                <label class="flex items-center gap-2">
                                                    <input type="checkbox" value="{{ $pname }}" wire:model="permsSelected">
                                                    <span class="text-sm">{{ $pname }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                        @can('users.update')
                                            <button wire:click="savePerms({{ $u->id }})"
                                                    class="mt-3 px-3 py-1 rounded bg-blue-600 text-white text-sm">Guardar permisos</button>
                                        @endcan
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>

        <div class="p-3">
            {{ $users->links() }}
        </div>
    </div>
</div>