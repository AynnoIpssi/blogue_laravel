<x-app-layout>
    <x-slot name="header">
        <h2>{{ __('Profile') }}</h2>
    </x-slot>

    <div class="profile-page">
        <div class="profile-container">
            <div class="profile-section">
                <div class="profile-section-inner">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="profile-section">
                <div class="profile-section-inner">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="profile-section profile-section-danger">
                <div class="profile-section-inner">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>