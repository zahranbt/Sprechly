<section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="min-w-0">
        <h2 class="text-lg font-bold text-slate-900">
            {{ __('Delete Account') }}
        </h2>
        <p class="mt-0.5 text-sm text-slate-500">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted.') }}
        </p>
    </div>

    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex items-center justify-center rounded-full px-5 min-h-[44px] text-sm font-semibold text-white bg-rose-600 hover:bg-rose-700 active:scale-[0.98] transition shrink-0"
    >{{ __('Delete Account') }}</button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-slate-900">
                {{ __('Are you sure you want to delete your account?') }}
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
            </p>

            <div class="mt-5">
                <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="input-pill"
                    placeholder="{{ __('Password') }}"
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1.5" />
            </div>

            <div class="mt-5 flex justify-end gap-2.5">
                <button type="button" class="btn-secondary text-sm" x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </button>
                <button type="submit" class="inline-flex items-center justify-center rounded-full px-5 min-h-[44px] text-sm font-semibold text-white bg-rose-600 hover:bg-rose-700 active:scale-[0.98] transition">
                    {{ __('Delete Account') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
