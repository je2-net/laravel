<?php

namespace App\Livewire;

use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

#[Layout('layouts.app')]
class Roles extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    public bool $showModal = false;

    public ?int $editingId = null;

    public string $name = '';

    /** @var array<int, string> */
    public array $permissions = [];

    #[Computed]
    public function allPermissions(): \Illuminate\Database\Eloquent\Collection
    {
        return Permission::orderBy('name')->get();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->resetValidation();
        $this->reset(['editingId', 'name', 'permissions']);
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $this->resetValidation();
        $role = Role::findOrFail($id);
        $this->editingId = $role->id;
        $this->name = $role->name;
        $this->permissions = $role->permissions->pluck('name')->all();
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->authorize($this->editingId ? 'roles.edit' : 'roles.create');

        $data = $this->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name,' . $this->editingId],
            'permissions' => ['array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $role = $this->editingId
            ? Role::findOrFail($this->editingId)
            : new Role();

        $role->name = $data['name'];
        $role->guard_name = 'web';
        $role->save();

        $role->syncPermissions($data['permissions']);

        $wasEditing = $this->editingId !== null;
        $this->showModal = false;
        $this->reset(['editingId', 'name', 'permissions']);
        session()->flash('status', $wasEditing ? 'Role updated successfully.' : 'Role created successfully.');
    }

    public function delete(int $id): void
    {
        $this->authorize('roles.delete');

        $role = Role::findOrFail($id);

        if ($role->name === 'Admin') {
            session()->flash('error', 'The Admin role cannot be deleted.');
            return;
        }

        if ($role->users()->count() > 0) {
            session()->flash('error', 'Cannot delete a role that is assigned to users.');
            return;
        }

        $role->delete();
        session()->flash('status', 'Role deleted successfully.');
    }

    public function render()
    {
        $this->authorize('roles.view');

        $roles = Role::query()
            ->when($this->search, fn ($q) => $q->where('name', 'like', '%' . $this->search . '%'))
            ->withCount('users')
            ->orderBy('name')
            ->paginate(5);

        return view('livewire.roles', [
            'roles' => $roles,
        ]);
    }
}
