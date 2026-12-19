<x-guest-layout>
    <h2 class="h3 text-white mb-3">{{ __('Forgot your password?') }}</h2>

    <p class="text-body-secondary small mb-4">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </p>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf

        <!-- Email Address -->
        <div class="mb-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')"
                          :invalid="$errors->has('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="d-grid">
            <x-primary-button>{{ __('Email Password Reset Link') }}</x-primary-button>
        </div>
    </form>

    <p class="text-center small mt-4 mb-0">
        <a class="link-primary" href="{{ route('login') }}">&larr; {{ __('Log in') }}</a>
    </p>
</x-guest-layout>
