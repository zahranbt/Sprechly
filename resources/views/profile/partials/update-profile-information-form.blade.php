<section>
    <header>
        <h2 class="text-lg font-bold text-slate-900">
            {{ __('Profile Information') }}
        </h2>
        <p class="mt-0.5 text-sm text-slate-500">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-4 space-y-4">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <input id="name" name="name" type="text" class="input-pill mt-1" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
            <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <input id="email" name="email" type="email" class="input-pill mt-1" value="{{ old('email', $user->email) }}" required autocomplete="username" />
            <x-input-error class="mt-1.5" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-xs text-slate-700">
                        {{ __('Your email address is unverified.') }}
                        <button form="send-verification" class="underline font-semibold text-[#1b3358] hover:text-[#12223c]">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-1.5 font-medium text-xs text-emerald-700">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        @if(!Auth::user()->isAdmin())
            <div>
                <x-input-label for="proficiency_level" :value="__('Proficiency Level')" />
                <select id="proficiency_level" name="proficiency_level" class="input-pill mt-1">
                    <option value="Beginner" @selected($user->proficiency_level === 'Beginner')>Beginner</option>
                    <option value="Intermediate" @selected($user->proficiency_level === 'Intermediate')>Intermediate</option>
                    <option value="Advanced" @selected($user->proficiency_level === 'Advanced')>Advanced</option>
                </select>
                <x-input-error class="mt-1.5" :messages="$errors->get('proficiency_level')" />
            </div>
        @endif

        <div class="flex items-center gap-3 pt-1">
            <button type="submit" class="btn-primary text-sm">{{ __('Save') }}</button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-medium text-emerald-700"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
