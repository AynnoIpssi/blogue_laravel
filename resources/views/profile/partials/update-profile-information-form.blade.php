<section class="profile-form-section">
    <header>
        <h2>{{ __('Profile Information') }}</h2>
        <p>{{ __("Update your account's profile information and email address.") }}</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="profile-form" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div class="form-group">
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="form-input" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="form-error" :messages="$errors->get('name')" />
        </div>

        <div class="form-group">
            <x-input-label for="picture_profil" :value="__('Photo de profile')" />
            <x-text-input id="picture_profil" name="picture_profil" type="file" class="form-input-file" />
            <x-input-error class="form-error" :messages="$errors->get('picture_profil')"/>
        </div>

        <div class="form-group">
            <x-input-label for="description" :value="__('Bio :')" />
            <textarea id="description" name="description" class="form-textarea">{{ $user->description }} </textarea>
            <x-input-error class="form-error" :messages="$errors->get('description')" />
        </div>

        <div class="form-group">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="form-input" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="form-error" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="verification-notice">
                    <p>
                        {{ __('Your email address is unverified.') }}
                        <button form="send-verification" class="verification-link">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="verification-sent">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="form-actions">
            <x-primary-button class="btn-save">{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="form-saved"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>