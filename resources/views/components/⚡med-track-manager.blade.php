<?php

use App\Models\Category;
use App\Models\Item;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;

new class extends Component {
    #[Url]
    public string $tab = 'items';

    #[Url]
    public string $filter = '';

    public string $search = '';

    public ?int $editingItemId = null;
    public string $item_code = '';
    public string $batch_number = '';
    public string $name = '';
    public string $category_id = '';
    public int $quantity = 0;
    public string $status = 'Available';
    public ?string $expiration_date = null;
    public string $notes = '';

    public ?int $editingCategoryId = null;
    public string $category_code = '';
    public string $category_name = '';
    public string $category_description = '';

    private function assertOwnsItem(Item $item): void
    {
        abort_if((int) $item->user_id !== (int) Auth::id(), 403);
    }

    public function setTab(string $tab): void
    {
        $this->tab = in_array($tab, ['items', 'categories'], true) ? $tab : 'items';
    }

    public function clearFilter(): void
    {
        $this->filter = '';
    }

    public function resetItemForm(): void
    {
        $this->editingItemId = null;
        $this->item_code = '';
        $this->batch_number = '';
        $this->name = '';
        $this->category_id = '';
        $this->quantity = 0;
        $this->status = 'Available';
        $this->expiration_date = null;
        $this->notes = '';
        $this->resetValidation();
    }

    public function editItem(int $id): void
    {
        $item = Item::findOrFail($id);
        $this->assertOwnsItem($item);

        $this->editingItemId = $item->id;
        $this->item_code = (string) $item->item_code;
        $this->batch_number = (string) ($item->batch_number ?? '');
        $this->name = (string) $item->name;
        $this->category_id = (string) $item->category_id;
        $this->quantity = (int) $item->quantity;
        $this->status = (string) $item->status;
        $this->expiration_date = $item->expiration_date
            ? Carbon::parse($item->expiration_date)->format('Y-m-d')
            : null;
        $this->notes = (string) ($item->notes ?? '');
        $this->tab = 'items';
    }

    public function saveItem(): void
    {
        $validated = $this->validate(
            [
                'item_code' => ['required', 'string', 'max:50'],
                'batch_number' => ['nullable', 'string', 'max:50'],
                'name' => ['required', 'string', 'max:255'],
                'category_id' => ['required', 'exists:categories,id'],
                'quantity' => ['required', 'integer', 'min:0'],
                'status' => ['required', 'string', 'max:50'],
                'expiration_date' => ['nullable', 'date'],
                'notes' => ['nullable', 'string'],
            ],
            [],
            [
                'item_code' => 'item code',
                'batch_number' => 'batch number',
                'category_id' => 'category',
                'expiration_date' => 'expiration date',
            ]
        );

        $payload = [
            'item_code' => trim($validated['item_code']),
            'batch_number' => filled($validated['batch_number']) ? trim($validated['batch_number']) : null,
            'name' => trim($validated['name']),
            'category_id' => (int) $validated['category_id'],
            'quantity' => (int) $validated['quantity'],
            'status' => $validated['status'],
            'expiration_date' => filled($validated['expiration_date']) ? $validated['expiration_date'] : null,
            'notes' => filled($validated['notes']) ? trim($validated['notes']) : null,
        ];

        if ($this->editingItemId) {
            $item = Item::findOrFail($this->editingItemId);
            $this->assertOwnsItem($item);
            $item->update($payload);
            session()->flash('message', 'Medical item updated.');
        } else {
            $payload['user_id'] = Auth::id();
            Item::create($payload);
            session()->flash('message', 'Medical item saved.');
        }

        $this->resetItemForm();
    }

    public function deleteItem(int $id): void
    {
        $item = Item::findOrFail($id);
        $this->assertOwnsItem($item);
        $item->delete();

        if ($this->editingItemId === $id) {
            $this->resetItemForm();
        }

        session()->flash('message', 'Medical item deleted.');
    }

    public function resetCategoryForm(): void
    {
        $this->editingCategoryId = null;
        $this->category_code = '';
        $this->category_name = '';
        $this->category_description = '';
        $this->resetValidation();
    }

    public function editCategory(int $id): void
    {
        $category = Category::findOrFail($id);

        $this->editingCategoryId = $category->id;
        $this->category_code = (string) $category->code;
        $this->category_name = (string) $category->name;
        $this->category_description = (string) ($category->description ?? '');
        $this->tab = 'categories';
    }

    public function saveCategory(): void
    {
        $validated = $this->validate(
            [
                'category_code' => ['required', 'string', 'max:30'],
                'category_name' => ['required', 'string', 'max:255'],
                'category_description' => ['nullable', 'string'],
            ],
            [],
            [
                'category_code' => 'category code',
                'category_name' => 'category name',
                'category_description' => 'description',
            ]
        );

        $payload = [
            'code' => strtoupper(trim($validated['category_code'])),
            'name' => trim($validated['category_name']),
            'description' => filled($validated['category_description']) ? trim($validated['category_description']) : null,
        ];

        if ($this->editingCategoryId) {
            Category::findOrFail($this->editingCategoryId)->update($payload);
            session()->flash('message', 'Category updated.');
        } else {
            Category::create($payload);
            session()->flash('message', 'Category saved.');
        }

        $this->resetCategoryForm();
    }

    public function deleteCategory(int $id): void
    {
        Category::findOrFail($id)->delete();

        if ($this->editingCategoryId === $id) {
            $this->resetCategoryForm();
        }

        session()->flash('message', 'Category deleted.');
    }

    public function with(): array
    {
        $userId = Auth::id();
        $categories = Category::orderBy('name')->get();

        $itemsQuery = Item::query()
            ->with('category')
            ->where('user_id', $userId)
            ->when(filled($this->search), function ($query) {
                $term = '%' . trim($this->search) . '%';
                $query->where(function ($q) use ($term) {
                    $q->where('item_code', 'like', $term)
                        ->orWhere('batch_number', 'like', $term)
                        ->orWhere('name', 'like', $term);
                });
            })
            ->when($this->filter === 'expiring', function ($query) {
                $query->whereNotNull('expiration_date')
                    ->whereDate('expiration_date', '<=', Carbon::today()->addDays(30));
            });

        $items = $itemsQuery->latest()->get();

        return [
            'categories' => $categories,
            'items' => $items,
            'itemsCount' => Item::where('user_id', $userId)->count(),
            'categoriesCount' => Category::count(),
        ];
    }
};
?>

<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="h3 mb-1">MedTrack Inventory &amp; Records Management</h1>
            <p class="text-muted mb-0">Manage medical categories and inventory items with real-time validation.</p>
        </div>

        <div class="btn-group" role="group" aria-label="View switcher">
            <button
                type="button"
                wire:click="setTab('items')"
                class="btn {{ $tab === 'items' ? 'btn-primary' : 'btn-outline-primary' }}"
            >
                Medical Items ({{ $itemsCount }})
            </button>
            <button
                type="button"
                wire:click="setTab('categories')"
                class="btn {{ $tab === 'categories' ? 'btn-primary' : 'btn-outline-primary' }}"
            >
                Categories ({{ $categoriesCount }})
            </button>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($tab === 'items')
        @if ($filter !== 'expiring')
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h5 mb-3">{{ $editingItemId ? 'Edit Medical Item' : 'Add Medical Item' }}</h2>

                    <form wire:submit="saveItem" class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Item Code</label>
                            <input type="text" wire:model="item_code" class="form-control" placeholder="e.g. TRK-001">
                            @error('item_code') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Batch No.</label>
                            <input type="text" wire:model="batch_number" class="form-control" placeholder="e.g. BCH-01">
                            @error('batch_number') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Item Name</label>
                            <input type="text" wire:model="name" class="form-control" placeholder="e.g. Digital Thermometer">
                            @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Category</label>
                            <select wire:model="category_id" class="form-select">
                                <option value="">-- Select Category --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->name }} ({{ $category->code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Quantity</label>
                            <input type="number" wire:model="quantity" min="0" class="form-control">
                            @error('quantity') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select wire:model="status" class="form-select">
                                <option value="Available">Available</option>
                                <option value="Low Stock">Low Stock</option>
                                <option value="Out of Stock">Out of Stock</option>
                            </select>
                            @error('status') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Expiration Date (Optional)</label>
                            <input type="date" wire:model="expiration_date" class="form-control">
                            @error('expiration_date') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Notes (Optional)</label>
                            <textarea wire:model="notes" rows="3" class="form-control"></textarea>
                            @error('notes') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                {{ $editingItemId ? 'Update Item' : 'Save Item' }}
                            </button>
                            @if ($editingItemId)
                                <button type="button" wire:click="resetItemForm" class="btn btn-outline-secondary">
                                    Cancel
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h2 class="h5 mb-0">Inventory List</h2>

                        @if ($filter === 'expiring')
                            <span class="badge text-bg-warning">Filter: Expiring Soon (&lt;= 30 days)</span>
                            <button type="button" wire:click="clearFilter" class="btn btn-sm btn-outline-secondary">
                                Clear Filter
                            </button>
                        @endif
                    </div>

                    <input
                        type="search"
                        wire:model.live.debounce.300ms="search"
                        class="form-control w-auto"
                        placeholder="Search code, batch, item..."
                    >
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Batch</th>
                                <th>Item Name</th>
                                <th>Category</th>
                                <th>Qty</th>
                                <th>Exp. Date</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($items as $item)
                                <tr wire:key="item-{{ $item->id }}">
                                    <td>{{ $item->item_code }}</td>
                                    <td>{{ $item->batch_number ?: '—' }}</td>
                                    <td class="fw-semibold">{{ $item->name }}</td>
                                    <td>{{ $item->category?->name ?? '—' }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ $item->expiration_date ? Carbon::parse($item->expiration_date)->format('Y-m-d') : '—' }}</td>
                                    <td>
                                        <span class="badge {{ $item->status === 'Low Stock' ? 'text-bg-warning' : ($item->status === 'Out of Stock' ? 'text-bg-danger' : 'text-bg-success') }}">
                                            {{ $item->status }}
                                        </span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <button type="button" wire:click="editItem({{ $item->id }})" class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </button>
                                        <button
                                            type="button"
                                            wire:click="deleteItem({{ $item->id }})"
                                            wire:confirm="Delete this medical item?"
                                            class="btn btn-sm btn-outline-danger"
                                        >
                                            Del
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">No medical items found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">{{ $editingCategoryId ? 'Edit Category' : 'Add Category' }}</h2>

                <form wire:submit="saveCategory" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Category Code</label>
                        <input type="text" wire:model="category_code" class="form-control" placeholder="e.g. MED">
                        @error('category_code') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Category Name</label>
                        <input type="text" wire:model="category_name" class="form-control" placeholder="e.g. Medicines">
                        @error('category_name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description (Optional)</label>
                        <textarea wire:model="category_description" rows="2" class="form-control"></textarea>
                        @error('category_description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            {{ $editingCategoryId ? 'Update Category' : 'Save Category' }}
                        </button>
                        @if ($editingCategoryId)
                            <button type="button" wire:click="resetCategoryForm" class="btn btn-outline-secondary">
                                Cancel
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h5 mb-3">Category List</h2>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $category)
                                <tr wire:key="category-{{ $category->id }}">
                                    <td>{{ $category->code }}</td>
                                    <td class="fw-semibold">{{ $category->name }}</td>
                                    <td>{{ $category->description ?: '—' }}</td>
                                    <td class="text-end text-nowrap">
                                        <button type="button" wire:click="editCategory({{ $category->id }})" class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </button>
                                        <button
                                            type="button"
                                            wire:click="deleteCategory({{ $category->id }})"
                                            wire:confirm="Delete this category?"
                                            class="btn btn-sm btn-outline-danger"
                                        >
                                            Del
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No categories found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>