<section>
    <h2 class="text-xl font-extrabold tracking-tight">Foto dan data diri</h2>

    @if (session('status') === 'profile-updated')
        <x-auth-session-status class="mt-4" status="Profilmu sudah disimpan." />
    @endif

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-5 space-y-5">
        @csrf
        @method('patch')

        <fieldset>
            <legend class="form-label">Foto profil</legend>
            <div class="mt-3 grid grid-cols-3 gap-x-2 gap-y-4 sm:grid-cols-6">
                @foreach (config('sprechly.languages') as $code => $language)
                    <label class="pick">
                        <input type="radio" name="avatar" value="{{ $code }}" @checked(old('avatar', $user->avatar) === $code)>
                        <x-avatar :code="$code" class="h-16 w-16 sm:h-14 sm:w-14" />
                        <span>{{ $language['character'] }}</span>
                    </label>
                @endforeach
                <label class="pick">
                    <input type="radio" name="avatar" value="" @checked(! old('avatar', $user->avatar))>
                    <x-avatar :user="new App\Models\User(['name' => $user->name])" class="h-16 w-16 !text-lg sm:h-14 sm:w-14" />
                    <span>Inisial</span>
                </label>
            </div>
            <x-input-error :messages="$errors->get('avatar')" />
        </fieldset>

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <input id="name" name="name" type="text" class="input-pill" value="{{ old('name', $user->name) }}" required autocomplete="name">
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <input id="email" name="email" type="email" class="input-pill" value="{{ old('email', $user->email) }}" required autocomplete="username">
            <x-input-error :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <p class="mt-2 text-sm">
                    Email ini belum diverifikasi.
                    <button form="send-verification" class="text-link">Kirim ulang tautannya</button>
                </p>

                @if (session('status') === 'verification-link-sent')
                    <x-auth-session-status class="mt-2" status="Tautan baru sudah kami kirim ke emailmu." />
                @endif
            @endif
        </div>

        @unless ($user->isAdmin())
            <fieldset>
                <legend class="form-label">Level</legend>
                <div class="grid grid-cols-3 gap-1 rounded-full bg-slate-100 p-1">
                    @foreach (config('sprechly.levels') as $value => $label)
                        <label class="segment">
                            <input type="radio" name="proficiency_level" value="{{ $value }}" @checked(old('proficiency_level', $user->proficiency_level) === $value)>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
                <x-input-error :messages="$errors->get('proficiency_level')" />
            </fieldset>
        @endunless

        <button type="submit" class="btn-primary w-full">Simpan profil</button>
    </form>
</section>
