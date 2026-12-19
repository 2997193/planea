<section>
    <header class="mb-4">
        <h2 class="h4 text-white">{{ __('Delete Account') }}</h2>
        <p class="text-body-secondary small mb-0">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    {{-- Modal de Bootstrap: sustituye a x-modal (Alpine) de Breeze --}}
    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirm-user-deletion">
        {{ __('Delete Account') }}
    </button>

    <div class="modal fade" id="confirm-user-deletion" tabindex="-1" aria-labelledby="confirm-user-deletion-title"
         aria-hidden="true" data-open-on-error="{{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }}">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="{{ route('profile.destroy') }}" class="modal-content" novalidate>
                @csrf
                @method('delete')

                <div class="modal-header">
                    <h2 class="modal-title h5" id="confirm-user-deletion-title">
                        {{ __('Are you sure you want to delete your account?') }}
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Cancel') }}"></button>
                </div>

                <div class="modal-body">
                    <p class="text-body-secondary small">
                        {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                    </p>

                    <x-input-label for="password" value="{{ __('Password') }}" class="visually-hidden" />
                    <x-text-input id="password" name="password" type="password"
                                  :invalid="$errors->userDeletion->has('password')"
                                  placeholder="{{ __('Password') }}" />
                    <x-input-error :messages="$errors->userDeletion->get('password')" />
                </div>

                <div class="modal-footer">
                    <x-secondary-button data-bs-dismiss="modal">{{ __('Cancel') }}</x-secondary-button>
                    <x-danger-button>{{ __('Delete Account') }}</x-danger-button>
                </div>
            </form>
        </div>
    </div>
</section>
