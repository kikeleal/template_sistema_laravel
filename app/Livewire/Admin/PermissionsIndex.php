<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionsIndex extends Component
{
    use WithPagination;

    public string $q = '';
    public string $guard = 'web';
    public string $newPermission = '';

    protected $queryString = ['q'];

    public function mount()
    {
        abort_unless(auth()->user()->hasRole('super-admin'), 403);
    }

    public function updatedQ()
    {
        $this->resetPage();
    }

    public function createPermission(): void
    {
        $this->validate([
            'newPermission' => [
                'required','min:3',
                Rule::unique('permissions', 'name')->where('guard_name', $this->guard),
            ],
        ]);

        Permission::create([
            'name' => trim($this->newPermission),
            'guard_name' => $this->guard,
        ]);

        $this->newPermission = '';
        $this->refreshSpatieCache();
        $this->dispatch('notify', 'Permiso creado');
    }

    public function deletePermission(int $permId): void
    {
        $perm = Permission::findOrFail($permId);
        $perm->delete();
        $this->refreshSpatieCache();
        $this->dispatch('notify', 'Permiso eliminado');
    }

    protected function refreshSpatieCache(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function render()
    {
        $permissions = Permission::query()
            ->where('guard_name', $this->guard)
            ->when($this->q, fn($q) => $q->where('name', 'like', "%{$this->q}%"))
            ->orderBy('name')
            ->paginate(20);

        return view('livewire.admin.permissions-index', compact('permissions'));
    }
}