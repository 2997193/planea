<x-app-layout>
    <x-slot name="header">
        <h1 class="h3 mb-0">{{ __('Profile') }}</h1>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-8 d-grid gap-4">
            <div class="card"><div class="card-body p-4">@include('profile.partials.update-profile-information-form')</div></div>
            <div class="card"><div class="card-body p-4">@include('profile.partials.update-password-form')</div></div>
            <div class="card border-danger-subtle"><div class="card-body p-4">@include('profile.partials.delete-user-form')</div></div>
        </div>
    </div>
</x-app-layout>
