<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="page-section">
        <div class="page-container profile-panels">
            <div class="profile-panel">
                <div class="profile-panel__content">
                    <livewire:profile.update-profile-information-form />
                </div>
            </div>

            <div class="profile-panel">
                <div class="profile-panel__content">
                    <livewire:profile.update-password-form />
                </div>
            </div>

            <div class="profile-panel">
                <div class="profile-panel__content">
                    <livewire:profile.delete-user-form />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
