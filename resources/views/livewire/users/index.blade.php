<div class="max-w-5xl mx-auto pb-16 space-y-6">
    <!-- Toast Notifications -->
    @if (session()->has('success'))
        <div x-data="{ show: true }"
             x-show="show"
             x-init="setTimeout(() => show = false, 5000)"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="card-surface p-4 border-l-4 border-l-green flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="h-8 w-8 rounded-full bg-green/10 text-green flex items-center justify-center shrink-0">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <p class="text-sm font-medium text-ink">{{ session('success') }}</p>
            </div>
            <button type="button" @click="show = false" class="text-ink-light hover:text-ink" aria-label="Dismiss notification">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="card-surface p-4 border-l-4 border-l-danger flex items-center gap-3">
            <span class="text-sm font-medium text-danger">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-line">
        <div>
            <span class="eyebrow-pill">Administration</span>
            <h1 class="mt-3 text-2xl sm:text-3xl font-bold tracking-tight text-ink">Users &amp; Roles</h1>
            <p class="mt-1.5 text-sm text-ink-muted">
                Manage staff access using name and 4-character PIN.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <button type="button" wire:click="openRoleModal" class="btn btn--secondary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                </svg>
                <span>Manage Role</span>
            </button>

            <button type="button" wire:click="openCreateModal" class="btn btn--primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Add Staff</span>
            </button>
        </div>
    </div>

    <!-- Search & Summary Bar -->
    <div class="card-surface p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="relative w-full sm:max-w-xs">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-ink-light">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <input type="text"
                   wire:model.live.debounce.250ms="search"
                   placeholder="Search staff name…"
                   class="ds-input pl-9"
                   style="padding-left: 2.25rem;"
                   aria-label="Search staff name">
        </div>

        <div class="flex items-center gap-2 text-xs text-ink-muted">
            <span class="badge badge--neutral tabular-nums">{{ $staffCount }} {{ $staffCount === 1 ? 'Staff' : 'Staff' }}</span>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card-surface overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-muted/60 text-[11px] font-semibold uppercase tracking-wider text-ink-muted border-b border-slate-100">
                        <th class="px-5 py-3.5">Name</th>
                        <th class="px-5 py-3.5">Role</th>
                        <th class="px-5 py-3.5">PIN</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr class="hover:bg-surface-muted/50 transition-colors" wire:key="user-row-{{ $user->id }}">
                            <td class="px-5 py-3.5 font-medium text-ink">
                                <div class="flex items-center gap-3">
                                    <div class="h-8 w-8 rounded-full bg-surface-muted border border-line flex items-center justify-center text-xs font-semibold text-ink shrink-0">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <span>{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                @if ($user->isAdmin())
                                    <span class="badge badge--neutral">Admin</span>
                                @else
                                    <span class="badge badge--success">Staff</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-ink-muted font-mono text-xs tracking-widest">
                                ••••
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button"
                                            wire:click="openEditModal({{ $user->id }})"
                                            class="btn btn--accent btn--sm">
                                        Edit
                                    </button>
                                    @if (!$user->isAdmin() && $user->id !== auth()->id())
                                        <button type="button"
                                                wire:click="confirmDelete({{ $user->id }})"
                                                class="btn btn--sm border border-red-200 bg-red-50 text-red-600 hover:bg-red-100">
                                            Delete
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-sm text-ink-muted">
                                No staff found. Click <span class="font-semibold text-ink">Add Staff</span> to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add / Edit Staff Modal -->
    @if ($showFormModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" style="background: rgba(0, 0, 0, 0.45);" role="dialog" aria-modal="true" aria-labelledby="user-modal-title">
            <div class="fixed inset-0" wire:click="closeFormModal"></div>
            <div class="relative z-10 w-full max-w-md bg-surface rounded-2xl border border-line shadow-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-line flex items-center justify-between">
                    <h3 id="user-modal-title" class="text-base font-bold text-ink">
                        {{ $editingUserId ? 'Edit Staff' : 'Add Staff' }}
                    </h3>
                    <button type="button" wire:click="closeFormModal" class="inline-flex h-8 w-8 items-center justify-center rounded-full text-ink-muted hover:bg-surface-muted hover:text-ink" aria-label="Close modal">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="p-6 space-y-4">
                    @if ($pinConflictMessage !== '')
                        <div class="p-3 rounded-xl border border-danger/30 bg-danger/10 text-danger flex items-start gap-2.5 text-xs" role="alert">
                            <svg class="h-4 w-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                            </svg>
                            <div>
                                <p class="font-semibold">PIN Already In Use</p>
                                <p class="mt-0.5 text-danger/90">{{ $pinConflictMessage }}</p>
                            </div>
                        </div>
                    @endif

                    <div>
                        <label for="staff_name" class="block text-sm font-semibold text-ink mb-1.5">Name</label>
                        <input id="staff_name"
                               type="text"
                               wire:model="name"
                               class="ds-input"
                               placeholder="Enter staff name"
                               autocomplete="off"
                               autofocus>
                        @error('name')
                            <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="staff_pin" class="block text-sm font-semibold text-ink mb-1.5">
                            PIN (4 characters)
                            @if ($editingUserId)
                                <span class="font-normal text-xs text-ink-muted">(leave blank to keep current PIN)</span>
                            @endif
                        </label>
                        <input id="staff_pin"
                               type="password"
                               wire:model="pin"
                               maxlength="4"
                               class="ds-input font-mono tracking-widest"
                               placeholder="••••"
                               autocomplete="new-password">
                        @error('pin')
                            <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <span class="text-xs font-medium text-ink-muted">Role</span>
                        <span class="badge badge--success">Staff</span>
                    </div>

                    <div class="pt-4 border-t border-line flex items-center justify-end gap-2">
                        <button type="button" wire:click="closeFormModal" class="btn btn--secondary btn--sm">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn--primary btn--sm" wire:loading.attr="disabled" wire:target="save">
                            <span wire:loading.remove wire:target="save">{{ $editingUserId ? 'Save Changes' : 'Create Staff' }}</span>
                            <span wire:loading wire:target="save">Saving…</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Manage Role Modal -->
    @if ($showRoleModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" style="background: rgba(0, 0, 0, 0.45);" role="dialog" aria-modal="true" aria-labelledby="role-modal-title">
            <div class="fixed inset-0" wire:click="closeRoleModal"></div>
            <div class="relative z-10 w-full max-w-2xl bg-surface rounded-2xl border border-line shadow-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-line flex items-center justify-between">
                    <div>
                        <h3 id="role-modal-title" class="text-base font-bold text-ink">Manage Role &amp; Menu Access</h3>
                        <p class="text-xs text-ink-muted mt-0.5">Configure which navigation menus are visible for Staff and review Admin access.</p>
                    </div>
                    <button type="button" wire:click="closeRoleModal" class="inline-flex h-8 w-8 items-center justify-center rounded-full text-ink-muted hover:bg-surface-muted hover:text-ink" aria-label="Close modal">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="saveRolePermissions" class="p-6 space-y-5 max-h-[75vh] overflow-y-auto">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Admin Role Card -->
                        <div class="rounded-xl border border-line bg-surface-muted/50 p-4 space-y-3">
                            <div class="flex items-center justify-between border-b border-line pb-2.5">
                                <div>
                                    <h4 class="text-sm font-bold text-ink">Admin</h4>
                                    <p class="text-[11px] text-ink-muted">Full system access</p>
                                </div>
                                <span class="badge badge--neutral">Always Full</span>
                            </div>
                            <ul class="space-y-2.5">
                                @foreach ($menuDefinitions as $menuKey => $menu)
                                    <li class="flex items-start gap-2.5 text-xs">
                                        <span class="mt-0.5 inline-flex h-4 w-4 items-center justify-center rounded bg-green/15 text-green shrink-0">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                        <div>
                                            <p class="font-semibold text-ink">{{ $menu['label'] }}</p>
                                            <p class="text-[11px] text-ink-muted leading-snug">{{ $menu['description'] }}</p>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Staff Role Card -->
                        <div class="rounded-xl border border-line bg-surface p-4 space-y-3">
                            <div class="flex items-center justify-between border-b border-line pb-2.5">
                                <div>
                                    <h4 class="text-sm font-bold text-ink">Staff</h4>
                                    <p class="text-[11px] text-ink-muted">Selectable menu visibility</p>
                                </div>
                                <span class="badge badge--success">Role: Staff</span>
                            </div>
                            <div class="space-y-2.5">
                                @foreach ($menuDefinitions as $menuKey => $menu)
                                    <label class="flex items-start gap-2.5 text-xs cursor-pointer select-none">
                                        <input type="checkbox"
                                               wire:model="staffPermissions.{{ $menuKey }}"
                                               @if(!auth()->user()->isAdmin()) disabled @endif
                                               class="mt-0.5 h-4 w-4 rounded border-line text-accent focus:ring-accent">
                                        <div>
                                            <p class="font-semibold text-ink">{{ $menu['label'] }}</p>
                                            <p class="text-[11px] text-ink-muted leading-snug">{{ $menu['description'] }}</p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-line flex items-center justify-end gap-2">
                        <button type="button" wire:click="closeRoleModal" class="btn btn--secondary btn--sm">
                            Close
                        </button>
                        @if(auth()->user()->isAdmin())
                            <button type="submit" class="btn btn--primary btn--sm" wire:loading.attr="disabled" wire:target="saveRolePermissions">
                                <span wire:loading.remove wire:target="saveRolePermissions">Save Role Permissions</span>
                                <span wire:loading wire:target="saveRolePermissions">Saving…</span>
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Delete Confirmation Modal -->
    @if ($showDeleteModal)
        <style>
            @keyframes drUserModalIn {
                from { opacity: 0; transform: translateY(6px); }
                to { opacity: 1; transform: translateY(0); }
            }
            @keyframes drUserSpin {
                to { transform: rotate(360deg); }
            }
        </style>
        <div style="position:fixed;inset:0;z-index:50;display:flex;align-items:center;justify-content:center;padding:20px;background:rgba(0,0,0,0.45);"
             x-data="{ loading: false }"
             role="dialog"
             aria-modal="true"
             aria-labelledby="delete-staff-title">
            <div style="position:fixed;inset:0;" @click="if(!loading) $wire.cancelDelete()"></div>
            <div style="position:relative;z-index:10;width:100%;max-width:300px;background:#fff;border-radius:24px;padding:24px;text-align:center;animation:drUserModalIn .2s ease;">
                <div style="width:36px;height:36px;margin:0 auto 12px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;color:#ef4444;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="width:18px;height:18px;" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v5"/>
                        <path d="M12 16h.01"/>
                    </svg>
                </div>

                <h3 id="delete-staff-title" style="font-size:16px;font-weight:600;color:#222;margin:0 0 6px;">Delete staff</h3>

                <p style="font-size:11px;line-height:1.5;color:#6b7280;margin:0 0 20px;">
                    Are you sure you want to delete <strong style="color:#374151;">{{ $userNameToDelete }}</strong>?<br>
                    This action cannot be undone.
                </p>

                <div style="display:flex;gap:8px;">
                    <button type="button"
                            @click="$wire.cancelDelete()"
                            :disabled="loading"
                            style="flex:1;height:34px;border:none;border-radius:999px;font-size:11px;cursor:pointer;background:#f0f1f2;color:#374151;">
                        Cancel
                    </button>
                    <button type="button"
                            @click="loading = true; $wire.deleteConfirmed().finally(() => loading = false)"
                            :disabled="loading"
                            style="flex:1;height:34px;border:none;border-radius:999px;font-size:11px;cursor:pointer;background:#ef4444;color:#fff;display:inline-flex;align-items:center;justify-content:center;gap:5px;">
                        <svg x-show="loading" x-cloak viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:12px;height:12px;animation:drUserSpin .7s linear infinite;">
                            <circle cx="12" cy="12" r="9" opacity="0.25"/>
                            <path d="M21 12a9 9 0 0 0-9-9"/>
                        </svg>
                        <span x-text="loading ? 'Deleting...' : 'Delete'">Delete</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
