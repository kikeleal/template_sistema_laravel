<?php

namespace App\Livewire\Admin\Users;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Validation\Rule;

class Index extends Component
{
    use WithPagination;

    // listado / filtro
    public string $q = '';
    public bool $showTrashed = false;

    // acordeón
    public ?int $openUserId = null;

    // catálogos
    public array $rolesAll = [];
    public array $permsAll = [];

    // selección del usuario abierto
    public array $rolesSelected = [];
    public array $permsSelected = [];

    // crear/editar
    public bool $showCreate = false;
    public bool $showEdit = false;
    public ?int $editingId = null;
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public ?string $lastGeneratedPassword = null;

    protected $queryString = ['q','showTrashed'];

    public function mount()
    {
        abort_unless(auth()->user()->can('users.view'), 403);
        $this->rolesAll = Role::orderBy('name')->pluck('name')->toArray();
        $this->permsAll = Permission::orderBy('name')->pluck('name')->toArray();
    }

    public function updatedQ(){ $this->resetPage(); }
    public function updatedShowTrashed(){ $this->resetPage(); $this->openUserId = null; }

    /* ====== Alta ====== */
    public function openCreate(): void
    {
        abort_unless(auth()->user()->can('users.create'), 403);
        $this->resetForm();
        $this->showCreate = true;
    }

    public function saveCreate(): void
    {
        abort_unless(auth()->user()->can('users.create'), 403);

        $this->validate([
            'name' => ['required','min:3'],
            'email' => ['required','email', Rule::unique('users','email')],
            'password' => ['nullable','min:8'],
        ]);

        $plain = $this->password ?: Str::password(12);

        User::create([
            'name' => trim($this->name),
            'email' => trim($this->email),
            'password' => $plain, // se hashea por cast
        ]);

        $this->lastGeneratedPassword = $this->password ? null : $plain;
        $this->resetForm();
        $this->showCreate = false;
        $this->dispatch('notify', 'Usuario creado');
    }

    /* ====== Actualización ====== */
    public function editUser(int $id): void
    {
        abort_unless(auth()->user()->can('users.update'), 403);
        $u = $this->queryBase()->findOrFail($id);
        $this->editingId = $u->id;
        $this->name = $u->name;
        $this->email = $u->email;
        $this->password = '';
        $this->lastGeneratedPassword = null;
        $this->showEdit = true;
    }

    public function saveEdit(): void
    {
        abort_unless(auth()->user()->can('users.update'), 403);
        $u = $this->queryBase()->findOrFail($this->editingId);

        $this->validate([
            'name' => ['required','min:3'],
            'email' => ['required','email', Rule::unique('users','email')->ignore($u->id)],
            'password' => ['nullable','min:8'],
        ]);

        $u->name = trim($this->name);
        $u->email = trim($this->email);
        if ($this->password) $u->password = $this->password;
        $u->save();

        $this->resetForm();
        $this->showEdit = false;
        $this->dispatch('notify', 'Usuario actualizado');
    }

    public function resetPassword(int $id): void
    {
        abort_unless(auth()->user()->can('users.update'), 403);
        $u = $this->queryBase()->findOrFail($id);
        $plain = Str::password(12);
        $u->password = $plain;
        $u->save();
        $this->lastGeneratedPassword = $plain;
        $this->dispatch('notify', 'Contraseña restablecida');
    }

    /* ====== Baja (soft delete) / Restaurar ====== */
    public function deleteUser(int $id): void
    {
        abort_unless(auth()->user()->can('users.delete'), 403);

        if ($id === auth()->id()) {
            $this->dispatch('notify', 'No puedes darte de baja a ti mismo');
            return;
        }

        $u = User::findOrFail($id);

        // proteger super-admin de usuarios no super-admin
        if ($u->hasRole('super-admin') && !auth()->user()->hasRole('super-admin')) {
            $this->dispatch('notify', 'No puedes dar de baja a un super-admin');
            return;
        }

        $u->delete(); // soft delete
        $this->openUserId = null;
        $this->dispatch('notify', 'Usuario dado de baja');
    }

    public function restoreUser(int $id): void
    {
        abort_unless(auth()->user()->can('users.delete'), 403);
        $u = User::onlyTrashed()->findOrFail($id);
        $u->restore();
        $this->dispatch('notify', 'Usuario restaurado');
    }

    /* ====== Roles / Permisos directos ====== */
    public function toggleOpen(int $userId): void
    {
        $this->openUserId = $this->openUserId === $userId ? null : $userId;

        if ($this->openUserId) {
            $u = $this->queryBase()->findOrFail($userId);
            $this->rolesSelected = $u->roles()->pluck('name')->toArray();
            $this->permsSelected = $u->getDirectPermissions()->pluck('name')->toArray();
        }
    }

    public function saveRoles(int $userId): void
    {
        abort_unless(auth()->user()->can('users.update'), 403);
        $u = $this->queryBase()->findOrFail($userId);
        $u->syncRoles($this->rolesSelected);
        $this->dispatch('notify', 'Roles actualizados');
    }

    public function savePerms(int $userId): void
    {
        abort_unless(auth()->user()->can('users.update'), 403);
        $u = $this->queryBase()->findOrFail($userId);
        $u->syncPermissions($this->permsSelected);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $this->dispatch('notify', 'Permisos directos actualizados');
    }

    /* ====== Helpers ====== */
    protected function queryBase()
    {
        return $this->showTrashed ? User::onlyTrashed() : User::query();
    }

    protected function resetForm(): void
    {
        $this->editingId = null;
        $this->name = '';
        $this->email = '';
        $this->password = '';
    }

    public function render()
    {
        $users = $this->queryBase()
            ->when($this->q, fn($q) =>
                $q->where(fn($w) =>
                    $w->where('name','like',"%{$this->q}%")
                      ->orWhere('email','like',"%{$this->q}%")
                )
            )
            ->orderBy('name')
            ->paginate(12);

        return view('livewire.admin.users.index', compact('users'));
    }
}