<?php

namespace App\Livewire\Catalogs;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;
use App\Models\Catalog;
use App\Models\CatalogItem;

class Items extends Component
{
    use WithPagination;

    public Catalog $catalog;

    public string $q = '';
    public bool $showForm = false;
    public ?int $editingId = null;

    // form
    public ?string $code = null;
    public string $label = '';
    public bool $is_active = true;
    public string $meta_json = ''; // JSON manual (simple y flexible)

    protected $queryString = ['q'];

    public function mount(Catalog $catalog)
    {
        abort_unless(auth()->user()->can('catalogs.view'), 403);
        $this->catalog = $catalog;
    }

    public function updatedQ() { $this->resetPage(); }

    public function openCreate(): void
    {
        abort_unless(auth()->user()->can('catalogs.create'), 403);
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        abort_unless(auth()->user()->can('catalogs.update'), 403);
        $i = CatalogItem::where('catalog_id', $this->catalog->id)->findOrFail($id);
        $this->editingId = $i->id;
        $this->code = $i->code;
        $this->label = $i->label;
        $this->is_active = (bool) $i->is_active;
        $this->meta_json = $i->meta ? json_encode($i->meta, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) : '';
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'code' => [
                'nullable','max:100',
                Rule::unique('catalog_items','code')
                    ->where('catalog_id', $this->catalog->id)
                    ->ignore($this->editingId),
            ],
            'label' => ['required','min:2','max:255'],
            'is_active' => ['boolean'],
            'meta_json' => ['nullable','json'],
        ]);

        $payload = [
            'catalog_id' => $this->catalog->id,
            'code'       => $this->code ?: null,
            'label'      => trim($this->label),
            'is_active'  => $this->is_active,
            'meta'       => $this->meta_json ? json_decode($this->meta_json, true) : null,
        ];

        if ($this->editingId) {
            abort_unless(auth()->user()->can('catalogs.update'), 403);
            CatalogItem::findOrFail($this->editingId)->update($payload);
            $msg = 'Item actualizado';
        } else {
            abort_unless(auth()->user()->can('catalogs.create'), 403);
            CatalogItem::create($payload);
            $msg = 'Item creado';
        }

        $this->resetForm();
        $this->showForm = false;
        $this->dispatch('notify', $msg);
    }

    public function delete(int $id): void
    {
        abort_unless(auth()->user()->can('catalogs.delete'), 403);
        CatalogItem::where('catalog_id', $this->catalog->id)->findOrFail($id)->delete();
        $this->dispatch('notify', 'Item eliminado');
    }

    protected function resetForm(): void
    {
        $this->editingId = null;
        $this->code = null;
        $this->label = '';
        $this->is_active = true;
        $this->meta_json = '';
    }

    public function render()
    {
        $items = CatalogItem::query()
            ->where('catalog_id', $this->catalog->id)
            ->when($this->q, fn($q) =>
                $q->where(fn($w)=>$w->where('label','like',"%{$this->q}%")
                                    ->orWhere('code','like',"%{$this->q}%"))
            )
            ->orderBy('label')
            ->paginate(15);

        return view('livewire.catalogs.items', [
            'items' => $items,
            'catalog' => $this->catalog,
        ]);
    }
}