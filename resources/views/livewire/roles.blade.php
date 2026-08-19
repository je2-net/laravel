<div>
    <div class="dga-card" style="margin-bottom: 24px;">
        <div class="dga-card-header">
            <div>
                <h2 class="dga-text-lg dga-w-semibold" style="color: var(--text-typography);">Roles</h2>
                <p class="dga-text-sm" style="color: var(--gray-500); margin-top: 2px;">Manage roles and their permissions.</p>
            </div>
            @can('roles.create')
                <button type="button" class="btn-primary" wire:click="openCreate">Add Role</button>
            @endcan
        </div>

        @if (session('status'))
            <div class="dga-alert dga-alert-success" style="margin: 16px 20px 0;">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="dga-alert dga-alert-danger" style="margin: 16px 20px 0;">
                {{ session('error') }}
            </div>
        @endif

        <div style="padding: 16px 20px; border-bottom: 1px solid var(--gray-100);">
            <div style="display: grid; grid-template-columns: 1fr auto; gap: 16px; align-items: end;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Search</label>
                    <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search by role name...">
                </div>
                <div style="display: flex; gap: 8px; margin-bottom: 0;">
                    <button type="button" class="btn-secondary" wire:click="$set('search', '')">Reset</button>
                </div>
            </div>
        </div>

        <div class="dga-card-body" style="padding: 0;">
            <table class="dga-table" id="roles-table">
                <thead>
                    <tr>
                        <th>Role</th>
                        <th>Users</th>
                        <th>Permissions</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($roles as $role)
                        <tr wire:key="role-{{ $role->id }}">
                            <td>
                                <span class="dga-w-medium" style="color: var(--gray-800);">{{ $role->name }}</span>
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $role->users_count }} user{{ $role->users_count === 1 ? '' : 's' }}</span>
                            </td>
                            <td>
                                <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                                    @forelse ($role->permissions->take(4) as $permission)
                                        <span class="badge" style="background-color: var(--gray-100); color: var(--gray-600);">{{ $permission->name }}</span>
                                    @empty
                                        <span class="dga-text-sm" style="color: var(--gray-400);">No permissions</span>
                                    @endforelse
                                    @if ($role->permissions->count() > 4)
                                        <span class="dga-text-sm" style="color: var(--gray-500);">+{{ $role->permissions->count() - 4 }} more</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                    @can('roles.edit')
                                        <button type="button" class="icon-btn" title="Edit" aria-label="Edit {{ $role->name }}" wire:click="openEdit({{ $role->id }})">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.862 4.487Zm0 0L19.5 7.125" /></svg>
                                        </button>
                                    @endcan
                                    @can('roles.delete')
                                        <button type="button" class="icon-btn icon-btn-danger" title="Delete" aria-label="Delete {{ $role->name }}" wire:click="delete({{ $role->id }})" wire:confirm="Are you sure you want to delete this role?">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 40px; color: var(--gray-500);">No roles found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="dga-card-footer">
            <span class="dga-text-sm" style="color: var(--gray-500);">
                Showing {{ $roles->firstItem() ?? 0 }}-{{ $roles->lastItem() ?? 0 }} of {{ $roles->total() }} roles
            </span>
            <div style="display: flex; gap: 8px;">
                <button class="btn-secondary btn-sm" wire:click="previousPage" @disabled($roles->onFirstPage())>Previous</button>
                <button class="btn-secondary btn-sm" wire:click="nextPage" @disabled(! $roles->hasMorePages())>Next</button>
            </div>
        </div>
    </div>

    @if ($showModal)
        <div style="position: fixed; inset: 0; z-index: 100; display: flex; align-items: center; justify-content: center; background-color: rgba(16, 24, 40, 0.5); padding: 24px;" wire:click.self="$set('showModal', false)">
            <div class="dga-card" style="width: 100%; max-width: 480px; max-height: 90vh; overflow-y: auto;">
                <div class="dga-card-header">
                    <h2 class="dga-text-lg dga-w-semibold" style="color: var(--text-typography);">
                        {{ $editingId ? 'Edit Role' : 'Add Role' }}
                    </h2>
                    <button type="button" class="icon-btn" wire:click="$set('showModal', false)" aria-label="Close">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <div class="dga-card-body">
                    <form wire:submit="save">
                        <div class="form-group">
                            <label for="role-name" class="form-label">Role Name</label>
                            <input type="text" id="role-name" wire:model="name">
                            @error('name') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Permissions</label>
                            <div style="display: grid; grid-template-columns: 1fr; gap: 4px; max-height: 240px; overflow-y: auto; padding: 8px; border: 1px solid var(--gray-200); border-radius: 6px;">
                                @foreach ($this->allPermissions as $permission)
                                    <label style="display: flex; align-items: center; gap: 8px; padding: 4px 0; font-size: 0.875rem; color: var(--gray-700); cursor: pointer;">
                                        <input type="checkbox" value="{{ $permission->name }}" wire:model="permissions" style="margin: 0;">
                                        {{ $permission->name }}
                                    </label>
                                @endforeach
                            </div>
                            @error('permissions') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 24px;">
                            <button type="button" class="btn-secondary" wire:click="$set('showModal', false)">Cancel</button>
                            <button type="submit" class="btn-primary">{{ $editingId ? 'Update Role' : 'Create Role' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
