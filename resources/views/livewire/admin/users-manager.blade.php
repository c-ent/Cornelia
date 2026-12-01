<div>
    <div class="cn-page-header" data-reveal>
        <div>
            <span class="cn-eyebrow">Directory</span>
            <h1 class="cn-page-title">User Management</h1>
            <p class="cn-page-subtitle">Manage {{ $totalCount }} library member and administrator accounts.</p>
        </div>
        <button type="button" wire:click="openCreateModal" class="group cn-btn cn-btn-primary cn-btn-pill">
            <span>Add User</span>
            <span class="cn-btn-circle"><i class="ph-light ph-user-plus" aria-hidden="true"></i></span>
        </button>
    </div>

    @if ($feedbackMessage)
        <div
            x-data="{ show: true }"
            x-show="show"
            x-transition
            class="cn-alert cn-alert-success flex items-center justify-between"
            role="status"
        >
            <div class="flex items-center gap-2.5">
                <i class="ph-light ph-check-circle text-lg" aria-hidden="true"></i>
                <span>{{ $feedbackMessage }}</span>
            </div>
            <button type="button" x-on:click="show = false" class="text-current opacity-60 hover:opacity-100" aria-label="Dismiss">
                <i class="ph-light ph-x text-base"></i>
            </button>
        </div>
    @endif

    <section class="cn-card" data-reveal data-reveal-delay="1">
        <div class="cn-card-core">
            <div class="cn-toolbar">
                <div class="cn-search-wrap">
                    <i class="ph-light ph-magnifying-glass cn-search-icon" aria-hidden="true"></i>
                    <input
                        type="search"
                        wire:model.live.debounce.250ms="search"
                        class="cn-search-input"
                        placeholder="Search by name or email..."
                        aria-label="Search users"
                        data-filter-input
                    >
                </div>

                @if ($isSuperAdmin)
                    <div class="cn-filter-pills" role="group" aria-label="Filter by role">
                        <button type="button" wire:click="setRoleFilter('all')" class="cn-filter-pill {{ $roleFilter === 'all' ? 'is-active' : '' }}">All</button>
                        <button type="button" wire:click="setRoleFilter('3')" class="cn-filter-pill {{ $roleFilter === '3' ? 'is-active' : '' }}">Members</button>
                        <button type="button" wire:click="setRoleFilter('2')" class="cn-filter-pill {{ $roleFilter === '2' ? 'is-active' : '' }}">Admins</button>
                        <button type="button" wire:click="setRoleFilter('1')" class="cn-filter-pill {{ $roleFilter === '1' ? 'is-active' : '' }}">Super Admins</button>
                    </div>
                @endif
            </div>

            @if ($users->isEmpty())
                <div class="cn-empty">
                    <i class="ph-light ph-users" aria-hidden="true"></i>
                    <p class="cn-empty-title">{{ $search !== '' || $roleFilter !== 'all' ? 'No matching users' : 'No users found' }}</p>
                </div>
            @else
                <div class="cn-table-wrap" wire:loading.class="opacity-60 transition-opacity">
                    <table class="cn-table">
                        <thead>
                            <tr>
                                <th wire:click="sortBy('id')" class="cursor-pointer select-none">ID @if($sortField === 'id') <i class="ph-light ph-caret-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-xs"></i> @endif</th>
                                <th wire:click="sortBy('name')" class="cursor-pointer select-none">Name @if($sortField === 'name') <i class="ph-light ph-caret-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-xs"></i> @endif</th>
                                <th wire:click="sortBy('email')" class="cursor-pointer select-none">Email @if($sortField === 'email') <i class="ph-light ph-caret-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-xs"></i> @endif</th>
                                <th wire:click="sortBy('role_id')" class="cursor-pointer select-none">Role @if($sortField === 'role_id') <i class="ph-light ph-caret-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-xs"></i> @endif</th>
                                <th wire:click="sortBy('borrowing_limit')" class="cursor-pointer select-none">Borrow Limit @if($sortField === 'borrowing_limit') <i class="ph-light ph-caret-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-xs"></i> @endif</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                @php
                                    $roleLabel = $user->role_id === 1 ? 'Super Admin' : ($user->role_id === 2 ? 'Admin' : 'Member');
                                    $roleBadge = $user->role_id === 1 ? 'cn-badge-danger' : ($user->role_id === 2 ? 'cn-badge-warning' : 'cn-badge-success');
                                    $canModify = $user->role_id !== 1 && (auth()->user()->role_id === 1 || $user->role_id === 3);
                                @endphp
                                <tr wire:key="manage-user-{{ $user->id }}">
                                    <td class="font-mono text-xs font-medium tabular-nums">#{{ $user->id }}</td>
                                    <td class="font-semibold">{{ $user->name }}</td>
                                    <td class="text-[var(--cn-text-secondary)]">{{ $user->email }}</td>
                                    <td><span class="cn-badge {{ $roleBadge }}">{{ $roleLabel }}</span></td>
                                    <td class="font-mono text-xs tabular-nums">{{ $user->borrowing_limit }}</td>
                                    <td class="text-right">
                                        <div class="cn-actions">
                                            @if ($canModify)
                                                <a href="{{ route('user.details', $user->id) }}" wire:navigate class="cn-icon-btn" title="View user" aria-label="View {{ $user->name }}">
                                                    <i class="ph-light ph-eye" aria-hidden="true"></i>
                                                </a>
                                                <button type="button" wire:click="openEditModal({{ $user->id }})" class="cn-icon-btn" title="Edit user" aria-label="Edit {{ $user->name }}">
                                                    <i class="ph-light ph-pencil-simple" aria-hidden="true"></i>
                                                </button>
                                                <button type="button" wire:click="confirmDelete({{ $user->id }})" class="cn-icon-btn cn-icon-btn--danger" title="Delete user" aria-label="Delete {{ $user->name }}">
                                                    <i class="ph-light ph-trash" aria-hidden="true"></i>
                                                </button>
                                            @else
                                                <span class="text-xs text-[var(--cn-text-muted)]">Protected</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div class="mt-6">
                        {{ $users->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>

    @if ($showFormModal)
        <div
            x-data
            x-on:keydown.escape.window="$wire.set('showFormModal', false)"
            class="cn-modal-backdrop"
            role="dialog"
            aria-modal="true"
            aria-labelledby="userFormModalTitle"
        >
            <div class="cn-modal-panel max-w-lg">
                <div class="cn-modal-header">
                    <h2 id="userFormModalTitle" class="cn-card-title">{{ $editingUserId ? 'Edit User' : 'Add New User' }}</h2>
                    <button type="button" wire:click="$set('showFormModal', false)" class="cn-icon-btn" aria-label="Close">
                        <i class="ph-light ph-x"></i>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label for="userName" class="cn-label">Full Name</label>
                        <input id="userName" type="text" wire:model="name" class="cn-input" required>
                        @error('name') <span class="cn-field-error">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="userEmail" class="cn-label">Email Address</label>
                        <input id="userEmail" type="email" wire:model="email" class="cn-input" required>
                        @error('email') <span class="cn-field-error">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="userPassword" class="cn-label">Password {{ $editingUserId ? '(leave blank to keep current)' : '' }}</label>
                        <input id="userPassword" type="password" wire:model="password" class="cn-input" @if(! $editingUserId) required @endif>
                        @error('password') <span class="cn-field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="userRole" class="cn-label">Role</label>
                            <select id="userRole" wire:model="role_id" class="cn-select" required>
                                <option value="3">Member</option>
                                @if ($isSuperAdmin)
                                    <option value="2">Admin</option>
                                @endif
                            </select>
                            @error('role_id') <span class="cn-field-error">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="userBorrowLimit" class="cn-label">Borrowing Limit</label>
                            <input id="userBorrowLimit" type="number" min="0" wire:model="borrowing_limit" class="cn-input tabular-nums" required>
                            @error('borrowing_limit') <span class="cn-field-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="cn-modal-footer">
                        <button type="button" wire:click="$set('showFormModal', false)" class="cn-btn cn-btn-secondary cn-btn-sm">Cancel</button>
                        <button type="submit" class="cn-btn cn-btn-primary cn-btn-sm">
                            <span wire:loading.remove wire:target="save">{{ $editingUserId ? 'Save Changes' : 'Create User' }}</span>
                            <span wire:loading wire:target="save">Saving...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($confirmingDeleteId)
        <div
            x-data
            x-on:keydown.escape.window="$wire.cancelDelete()"
            class="cn-modal-backdrop"
            role="dialog"
            aria-modal="true"
            aria-labelledby="deleteUserTitle"
        >
            <div class="cn-modal-panel max-w-md">
                <div class="cn-modal-header">
                    <h2 id="deleteUserTitle" class="cn-card-title">Confirm deletion</h2>
                    <button type="button" wire:click="cancelDelete" class="cn-icon-btn" aria-label="Close">
                        <i class="ph-light ph-x"></i>
                    </button>
                </div>
                <p class="mb-0 text-sm text-[var(--cn-text-secondary)]">
                    Are you sure you want to delete <strong>"{{ $confirmingDeleteName }}"</strong>? This action cannot be undone.
                </p>
                <div class="cn-modal-footer">
                    <button type="button" wire:click="cancelDelete" class="cn-btn cn-btn-secondary cn-btn-sm">Cancel</button>
                    <button type="button" wire:click="deleteUser" class="cn-btn cn-btn-return cn-btn-sm">Delete</button>
                </div>
            </div>
        </div>
    @endif
</div>
