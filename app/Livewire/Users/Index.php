<?php

namespace App\Livewire\Users;

use App\Models\Hotel;
use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Users & Roles')]
class Index extends Component
{
    public string $search = '';

    public bool $showFormModal = false;
    public ?int $editingUserId = null;
    public string $name = '';
    public string $pin = '';
    public string $pinConflictMessage = '';

    public bool $showDeleteModal = false;
    public ?int $userIdToDelete = null;
    public ?string $userNameToDelete = null;

    public bool $showRoleModal = false;
    /** @var array<string, bool> */
    public array $staffPermissions = [];

    public function mount(): void
    {
        abort_unless(auth()->user()?->canAccessMenu('users'), 403);
        $this->staffPermissions = RolePermission::getMenuPermissions('user');
    }

    public function openRoleModal(): void
    {
        abort_unless(auth()->user()?->canAccessMenu('users'), 403);

        $this->staffPermissions = RolePermission::getMenuPermissions('user');
        $this->showRoleModal = true;
    }

    public function closeRoleModal(): void
    {
        $this->showRoleModal = false;
    }

    public function saveRolePermissions(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $menuKeys = array_keys(RolePermission::menuDefinitions());
        $clean = [];
        foreach ($menuKeys as $key) {
            $clean[$key] = (bool) ($this->staffPermissions[$key] ?? false);
        }

        RolePermission::updateOrCreate(
            ['role' => 'user'],
            ['permissions' => $clean]
        );

        $this->staffPermissions = $clean;
        $this->showRoleModal = false;

        session()->flash('success', 'Role menu permissions updated successfully.');
    }

    public function openCreateModal(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $this->resetValidation();
        $this->editingUserId = null;
        $this->name = '';
        $this->pin = '';
        $this->pinConflictMessage = '';
        $this->showFormModal = true;
    }

    public function openEditModal(int $userId): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $user = User::findOrFail($userId);

        $this->resetValidation();
        $this->editingUserId = $user->id;
        $this->name = $user->name;
        $this->pin = '';
        $this->pinConflictMessage = '';
        $this->showFormModal = true;
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->editingUserId = null;
        $this->name = '';
        $this->pin = '';
        $this->pinConflictMessage = '';
        $this->resetValidation();
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $this->pinConflictMessage = '';

        $isEditing = $this->editingUserId !== null;

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'pin' => $isEditing
                ? ['nullable', 'string', 'size:4']
                : ['required', 'string', 'size:4'],
        ];

        $this->validate($rules, [
            'name.required' => 'Staff name is required.',
            'pin.required' => '4-character PIN is required.',
            'pin.size' => 'PIN must be exactly 4 characters.',
        ]);

        if ($this->pin !== '') {
            $pinInUse = User::query()
                ->when($isEditing, fn ($q) => $q->where('id', '!=', $this->editingUserId))
                ->get()
                ->contains(fn (User $u) => Hash::check($this->pin, $u->password));

            if ($pinInUse) {
                $message = 'This PIN is already used by another user. Please choose a different PIN.';
                $this->pinConflictMessage = $message;
                $this->addError('pin', $message);
                return;
            }
        }

        if ($isEditing) {
            $user = User::findOrFail($this->editingUserId);
            $data = [
                'name' => trim($this->name),
            ];

            if ($this->pin !== '') {
                $data['password'] = Hash::make($this->pin);
            }

            $user->update($data);
            session()->flash('success', 'Staff updated successfully.');
        } else {
            $hotelId = auth()->user()->hotel_id ?? Hotel::value('id');

            User::create([
                'hotel_id' => $hotelId,
                'name' => trim($this->name),
                'email' => 'staff-' . Str::lower(Str::random(10)) . '@staff.local',
                'password' => Hash::make($this->pin),
                'role' => 'user',
            ]);

            session()->flash('success', 'Staff added successfully.');
        }

        $this->closeFormModal();
    }

    public function confirmDelete(int $userId): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $user = User::findOrFail($userId);

        if ($user->id === auth()->id() || $user->isAdmin()) {
            session()->flash('error', 'Admin account cannot be deleted.');
            return;
        }

        $this->userIdToDelete = $user->id;
        $this->userNameToDelete = $user->name;
        $this->showDeleteModal = true;
    }

    public function cancelDelete(): void
    {
        $this->showDeleteModal = false;
        $this->userIdToDelete = null;
        $this->userNameToDelete = null;
    }

    public function deleteConfirmed(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        if (!$this->userIdToDelete) {
            return;
        }

        $user = User::findOrFail($this->userIdToDelete);

        if ($user->id === auth()->id() || $user->isAdmin()) {
            $this->cancelDelete();
            session()->flash('error', 'Admin account cannot be deleted.');
            return;
        }

        $user->delete();
        $this->cancelDelete();

        session()->flash('success', 'Staff deleted successfully.');
    }

    public function render()
    {
        $query = User::query()
            ->orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")
            ->orderBy('name');

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where('name', 'like', $term);
        }

        $users = $query->get();
        $staffCount = User::where('role', 'user')->count();

        return view('livewire.users.index', [
            'users' => $users,
            'staffCount' => $staffCount,
            'menuDefinitions' => RolePermission::menuDefinitions(),
            'adminPermissions' => RolePermission::defaultPermissionsFor('admin'),
        ]);
    }
}
