<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl font-bold">Edit User</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if ($errors->any())
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="card-surface p-6 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-semibold text-brand-text-secondary uppercase mb-1">Name</label>
                    <input name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-xl border-brand-border" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-text-secondary uppercase mb-1">Email</label>
                    <input name="email" type="email" value="{{ old('email', $user->email) }}" class="w-full rounded-xl border-brand-border" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-text-secondary uppercase mb-1">Password</label>
                    <input name="password" type="password" class="w-full rounded-xl border-brand-border" placeholder="Leave blank to keep current password">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-brand-text-secondary uppercase mb-1">Role</label>
                        <select name="role" class="w-full rounded-xl border-brand-border" required>
                            <option value="user" @selected(old('role', $user->role) === 'user')>User</option>
                            <option value="admin" @selected(old('role', $user->role) === 'admin' || $user->is_admin)>Admin</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-brand-text-secondary uppercase mb-1">Proficiency Level</label>
                        <select name="proficiency_level" class="w-full rounded-xl border-brand-border">
                            @foreach(['Beginner', 'Intermediate', 'Advanced'] as $level)
                                <option value="{{ $level }}" @selected(old('proficiency_level', $user->proficiency_level) === $level)>{{ $level }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex items-center gap-4 pt-2">
                    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-4 py-2 rounded-xl border border-brand-border text-sm font-medium text-brand-text-secondary hover:bg-brand-bg transition duration-150 ease-in-out">
                        Back
                    </a>
                    <button type="submit" class="btn-primary">
                        Save
                    </button>
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-brand-text cursor-pointer select-none">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true)) class="w-4 h-4 rounded border-brand-border text-[#1b3358] focus:ring-[#1b3358]/20 focus:ring-2">
                        <span>Active</span>
                    </label>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
