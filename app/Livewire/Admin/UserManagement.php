<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class UserManagement extends Component
{
    use WithPagination;

    public string $search = '';
    public string $name = '';
    public ?string $nip = '';
    public string $email = '';
    public string $jabatan = '';
    public string $role = 'guru';
    public string $password = '';
    public ?int $editingId = null;
    public bool $showForm = false;

    public function updatingSearch() { $this->resetPage(); }

    public function openCreate()
    {
        $this->reset(['name', 'nip', 'email', 'jabatan', 'role', 'password', 'editingId']);
        $this->showForm = true;
    }

    public function edit(int $id)
    {
        $user = User::findOrFail($id);
        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->nip = $user->nip;
        $this->email = $user->email;
        $this->jabatan = $user->jabatan ?? '';
        $this->role = $user->role;
        $this->password = '';
        $this->showForm = true;
    }

    public function save()
    {
        if (trim((string) $this->nip) === '-' || trim((string) $this->nip) === '') {
            $this->nip = null;
        }

        $rules = [
            'name' => 'required|string|max:255',
            'nip' => 'nullable|string|max:20|unique:users,nip,' . $this->editingId,
            'email' => 'required|email|unique:users,email,' . $this->editingId,
            'jabatan' => 'nullable|string|max:100',
            'role' => 'required|in:admin,guru',
        ];

        if (!$this->editingId) {
            $rules['password'] = 'required|string|min:8';
        } else {
            $rules['password'] = 'nullable|string|min:8';
        }

        $this->validate($rules);

        $data = [
            'name' => $this->name,
            'nip' => $this->nip,
            'email' => $this->email,
            'jabatan' => $this->jabatan ?: null,
            'role' => $this->role,
        ];

        if ($this->password) {
            $data['password'] = bcrypt($this->password);
        }

        if ($this->editingId) {
            User::findOrFail($this->editingId)->update($data);
            $this->dispatch('toast', message: 'User berhasil diperbarui!', type: 'success');
        } else {
            User::create($data);
            $this->dispatch('toast', message: 'User berhasil ditambahkan!', type: 'success');
        }

        $this->showForm = false;
        $this->reset(['name', 'nip', 'email', 'jabatan', 'role', 'password', 'editingId']);
    }

    public function toggleActive(int $id)
    {
        $user = User::findOrFail($id);
        /** @var User $currentUser */
        $currentUser = Auth::user();
        if ($user->id === $currentUser->id) {
            $this->dispatch('toast', message: 'Tidak bisa menonaktifkan diri sendiri!', type: 'error');
            return;
        }
        $user->update(['is_active' => !$user->is_active]);
        $this->dispatch('toast', message: $user->is_active ? 'User diaktifkan.' : 'User dinonaktifkan.', type: 'success');
    }

    public function cancel() { $this->showForm = false; }

    public function render()
    {
        $users = User::when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('nip', 'like', '%'.$this->search.'%')
                  ->orWhere('email', 'like', '%'.$this->search.'%');
            }))
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.admin.user-management', compact('users'));
    }
}
