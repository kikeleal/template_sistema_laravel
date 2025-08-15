<?php

namespace App\Livewire\Catalogs;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\Catalog;

class Index extends Component
{
    use WithPagination;

    public string $q = '';
    public bool $showForm = false;
    public ?int $editingId = null;

    // form
    public string $name = '';
    public string $slug = '';
    public string $description = '';
    public bool $is_active = true;

    protected $queryString = ['q'];

    public function mount()
    {
        abort_unless(auth()->user()->can('catalogs.view'), 403);
    }

    public function updatedQ() { $this->resetPage(); }
    public function updatedName() { if (!$this->editingId) $this->slug = Str::slug($this->name); }

    public function openCreate(): void
    {
        abort_unless(auth()->user()->can('catalogs.create'), 403);
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        abort_unless(auth()->user()->can('catalogs.update'), 403);
        $c = Catalog::findOrFail($id);
        $this->editingId = $c->id;
        $this->name = $c->name;
        $this->slug = $c->slug;
        $this->description = $c->description ?? '';
        $this->is_active = (bool) $c->is_active;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'name' => ['required','min:3'],
            'slug' => [
                'required',
                Rule::unique('catalogs','slug')->ignore($this->editingId),
            ],
            'description' => ['nullable','max:1000'],
            'is_active' => ['boolean'],
        ]);

        if ($this->editingId) {
            abort_unless(auth()->user()->can('catalogs.update'), 403);
            Catalog::findOrFail($this->editingId)->update([
                'name' => trim($this->name),
                'slug' => trim(Str::slug($this->slug)),
                'description' => $this->description ?: null,
                'is_active' => $this->is_active,
            ]);
            $msg = 'Catálogo actualizado';
        } else {
            abort_unless(auth()->user()->can('catalogs.create'), 403);
            Catalog::create([
                'name' => trim($this->name),
                'slug' => trim(Str::slug($this->slug)),
                'description' => $this->description ?: null,
                'is_active' => $this->is_active,
            ]);
            $msg = 'Catálogo creado';
        }

        $this->resetForm();
        $this->showForm = false;
        $this->dispatch('notify', $msg);
    }

    public function toggleActive(int $id): void
    {
        abort_unless(auth()->user()->can('catalogs.update'), 403);
        $c = Catalog::findOrFail($id);
        $c->is_active = ! $c->is_active;
        $c->save();
    }

    public function delete(int $id): void
    {
        abort_unless(auth()->user()->can('catalogs.delete'), 403);
        Catalog::findOrFail($id)->delete();
        $this->dispatch('notify', 'Catálogo eliminado');
    }

    protected function resetForm(): void
    {
        $this->editingId = null;
        $this->name = '';
        $this->slug = '';
        $this->description = '';
        $this->is_active = true;
    }

    public function render()
    {
        $catalogs = Catalog::query()
            ->when($this->q, fn($q) =>
                $q->where(fn($w) => $w->where('name','like',"%{$this->q}%")
                                      ->orWhere('slug','like',"%{$this->q}%"))
            )
            ->orderBy('name')
            ->paginate(12);

        return view('livewire.catalogs.index', compact('catalogs'));
    }
}