<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

#[Layout('layouts.app')]
class Users extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    public string $roleFilter = '';

    public bool $showModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $role = '';

    #[Computed]
    public function roles(): \Illuminate\Database\Eloquent\Collection
    {
        return Role::orderBy('name')->get();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedRoleFilter(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->resetValidation();
        $this->reset(['editingId', 'name', 'email', 'password', 'role']);
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $this->resetValidation();
        $user = User::findOrFail($id);
        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->password = '';
        $this->role = $user->roles->first()?->name ?? '';
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->authorize($this->editingId ? 'users.edit' : 'users.create');

        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $this->editingId],
            'password' => $this->editingId
                ? ['nullable', 'string', 'min:8']
                : ['required', 'string', 'min:8'],
            'role' => ['nullable', 'exists:roles,name'],
        ]);

        $user = $this->editingId
            ? User::findOrFail($this->editingId)
            : new User();

        $user->name = $data['name'];
        $user->email = $data['email'];
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        $user->syncRoles($data['role'] ? [$data['role']] : []);

        $wasEditing = $this->editingId !== null;
        $this->showModal = false;
        $this->reset(['editingId', 'name', 'email', 'password', 'role']);
        session()->flash('status', $wasEditing ? 'User updated successfully.' : 'User created successfully.');
    }

    public function delete(int $id): void
    {
        $this->authorize('users.delete');

        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            session()->flash('error', 'You cannot delete your own account.');
            return;
        }

        $user->delete();
        session()->flash('status', 'User deleted successfully.');
    }

    public function render()
    {
        $this->authorize('users.view');

        $users = User::query()
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            }))
            ->when($this->roleFilter, fn ($q) => $q->role($this->roleFilter))
            ->latest()
            ->paginate(5);

        return view('livewire.users', [
            'users' => $users,
        ]);
    }
}
