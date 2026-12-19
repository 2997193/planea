<x-guest-layout>
    <h2 class="h3 text-white mb-1">{{ __('Log in') }}</h2>
    <p class="text-body-secondary mb-4">Accede para guardar tus planes favoritos.</p>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')"
                          :invalid="$errors->has('email')" placeholder="tu@correo.com"
                          required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Password -->
        <div class="mb-3">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password"
                          :invalid="$errors->has('password')"
                          required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Remember Me -->
        <div class="form-check mb-4">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            <label for="remember_me" class="form-check-label">{{ __('Remember me') }}</label>
        </div>

        <div class="d-grid gap-3">
            <x-primary-button>{{ __('Log in') }}</x-primary-button>

            @if (Route::has('password.request'))
                <a class="link-primary text-center small" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>
    </form>

    @if (Route::has('register'))
        <hr class="my-4">
        <p class="text-center small text-body-secondary mb-0">
            ¿No tienes cuenta?
            <a class="link-primary fw-semibold" href="{{ route('register') }}">{{ __('Register') }}</a>
        </p>
    @endif
</x-guest-layout>
