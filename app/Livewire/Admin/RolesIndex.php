<?php


namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesIndex extends Component
{
    use WithPagination;

    public string $q = '';
    public string $newRole = '';
    public string $guard = 'web';

    public ?int $openRoleId = null;        // para desplegar permisos por rol
    public ?int $roleEditingId = null;     // edición de nombre
    public string $roleEditingName = '';

    protected $queryString = ['q'];

    public function mount()
    {
        // Ya tienes la ruta protegida con 'role:super-admin', pero por si acaso:
        abort_unless(auth()->user()->hasRole('super-admin'), 403);
    }

    public function updatedQ()
    {
        $this->resetPage();
    }

    public function toggleOpen(int $roleId): void
    {
        $this->openRoleId = $this->openRoleId === $roleId ? null : $roleId;
    }

    public function createRole(): void
    {
        $this->validate([
            'newRole' => [
                'required','min:3',
                Rule::unique('roles', 'name')->where('guard_name', $this->guard),
            ],
        ]);

        Role::create([
            'name' => trim($this->newRole),
            'guard_name' => $this->guard,
        ]);

        $this->newRole = '';
        $this->refreshSpatieCache();
        $this->dispatch('notify', 'Rol creado');
    }

    public function startEdit(int $roleId): void
    {
        $role = Role::findOrFail($roleId);
        $this->roleEditingId = $role->id;
        $this->roleEditingName = $role->name;
    }

    public function saveEdit(): void
    {
        $role = Role::findOrFail($this->roleEditingId);

        if ($role->name === 'super-admin') {
            $this->dispatch('notify', 'No puedes renombrar el rol super-admin');
            return;
        }

        $this->validate([
            'roleEditingName' => [
                'required','min:3',
                Rule::unique('roles', 'name')
                    ->ignore($role->id)
                    ->where('guard_name', $role->guard_name),
            ],
        ]);

        $role->name = trim($this->roleEditingName);
        $role->save();

        $this->roleEditingId = null;
        $this->roleEditingName = '';
        $this->dispatch('notify', 'Rol actualizado');
    }

    public function deleteRole(int $roleId): void
    {
        $role = Role::findOrFail($roleId);

        if (in_array($role->name, ['super-admin'])) {
            $this->dispatch('notify', 'Ese rol no se puede eliminar');
            return;
        }

        $role->delete();
        $this->refreshSpatieCache();
        $this->dispatch('notify', 'Rol eliminado');
    }

    public function togglePerm(int $roleId, string $permName): void
    {
        $role = Role::findOrFail($roleId);
        $perm = Permission::where('name', $permName)
            ->where('guard_name', $role->guard_name)
            ->firstOrFail();

        if ($role->hasPermissionTo($perm)) {
            $role->revokePermissionTo($perm);
        } else {
            $role->givePermissionTo($perm);
        }

        $this->refreshSpatieCache();
        // sin mensaje para evitar spam; puedes emitir uno si quieres
    }

    protected function refreshSpatieCache(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function render()
    {
        $roles = Role::query()
            ->where('guard_name', $this->guard)
            ->when($this->q, fn($q) => $q->where('name', 'like', "%{$this->q}%"))
            ->orderBy('name')
            ->paginate(10);

        $permissions = Permission::where('guard_name', $this->guard)
            ->orderBy('name')
            ->get();

        return view('livewire.admin.roles-index', compact('roles', 'permissions'));
    }
}