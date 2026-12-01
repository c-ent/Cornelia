<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class UsersManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $roleFilter = 'all';
    public string $sortField = 'id';
    public string $sortDirection = 'asc';

    public bool $showFormModal = false;
    public ?int $editingUserId = null;
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public int $role_id = 3;
    public int $borrowing_limit = 10;

    public ?int $confirmingDeleteId = null;
    public string $confirmingDeleteName = '';

    public ?string $feedbackMessage = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function setRoleFilter(string $role): void
    {
        $this->roleFilter = in_array($role, ['all', '1', '2', '3'], true) ? $role : 'all';
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        $allowed = ['id', 'name', 'email', 'role_id', 'borrowing_limit'];
        if (! in_array($field, $allowed, true)) {
            return;
        }

        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->showFormModal = true;
    }

    public function openEditModal(int $userId): void
    {
        $user = User::findOrFail($userId);
        $this->authorize('checkAccess', $user);

        $this->editingUserId = $user->id;
        $this->name = (string) $user->name;
        $this->email = (string) $user->email;
        $this->password = '';
        $this->role_id = (int) $user->role_id;
        $this->borrowing_limit = (int) $user->borrowing_limit;
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function save(): void
    {
        $allowedRoles = Auth::user()->role_id === 1 ? [2, 3] : [3];

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->editingUserId)],
            'role_id' => ['required', Rule::in($allowedRoles)],
            'borrowing_limit' => ['required', 'integer', 'min:0'],
        ];

        if (! $this->editingUserId) {
            $rules['password'] = ['required', 'string', 'min:6'];
        } else {
            $rules['password'] = ['nullable', 'string', 'min:6'];
        }

        $validated = $this->validate($rules);

        if ($this->editingUserId) {
            $user = User::findOrFail($this->editingUserId);
            $this->authorize('checkAccess', $user);

            $data = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role_id' => $validated['role_id'],
                'borrowing_limit' => $validated['borrowing_limit'],
            ];

            if (! empty($validated['password'])) {
                $data['password'] = $validated['password'];
            }

            $user->update($data);
            $this->feedbackMessage = 'User updated successfully.';
        } else {
            User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role_id' => $validated['role_id'],
                'borrowing_limit' => $validated['borrowing_limit'],
            ]);
            $this->feedbackMessage = 'User created successfully.';
        }

        $this->showFormModal = false;
        $this->resetForm();
    }

    public function confirmDelete(int $userId): void
    {
        $user = User::findOrFail($userId);
        $this->authorize('checkAccess', $user);
        $this->confirmingDeleteId = $user->id;
        $this->confirmingDeleteName = (string) $user->name;
    }

    public function deleteUser(): void
    {
        if ($this->confirmingDeleteId) {
            $user = User::findOrFail($this->confirmingDeleteId);
            $this->authorize('checkAccess', $user);
            $user->delete();
            $this->feedbackMessage = 'User deleted successfully.';
        }

        $this->confirmingDeleteId = null;
        $this->confirmingDeleteName = '';
    }

    public function cancelDelete(): void
    {
        $this->confirmingDeleteId = null;
        $this->confirmingDeleteName = '';
    }

    private function resetForm(): void
    {
        $this->editingUserId = null;
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->role_id = 3;
        $this->borrowing_limit = 10;
        $this->resetValidation();
    }

    public function render()
    {
        $currentUser = Auth::user();
        $roleIdsToShow = $currentUser->role_id === 1 ? [1, 2, 3] : [3];

        $baseQuery = User::with('role')->whereIn('role_id', $roleIdsToShow);
        $totalCount = (clone $baseQuery)->count();

        if ($this->roleFilter !== 'all' && in_array((int) $this->roleFilter, $roleIdsToShow, true)) {
            $baseQuery->where('role_id', (int) $this->roleFilter);
        }

        if ($this->search !== '') {
            $term = '%' . trim($this->search) . '%';
            $baseQuery->where(function ($q) use ($term) {
                $q->where('id', 'like', $term)
                    ->orWhere('name', 'like', $term)
                    ->orWhere('email', 'like', $term);
            });
        }

        $users = $baseQuery->orderBy($this->sortField, $this->sortDirection)->paginate(15);

        return view('livewire.admin.users-manager', [
            'users' => $users,
            'totalCount' => $totalCount,
            'isSuperAdmin' => $currentUser->role_id === 1,
        ]);
    }
}
