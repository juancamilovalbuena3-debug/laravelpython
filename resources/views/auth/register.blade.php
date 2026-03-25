<x-guest-layout>
    <!-- FONDO GLOBAL de toda la pantalla -->
    <div style="
        background: url('{{ asset('images/fondo-general.jpg') }}') no-repeat center center fixed;
        background-size: cover;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 30px;
    ">
        <x-authentication-card>
            <x-slot name="logo">
                <div style="text-align: center;">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('images/logo.png') }}" alt="Motrix" style="height: 80px; width: auto;">
                    </a>
                </div>
            </x-slot>

            <!-- Caja semi-transparente con fondo autonegro.jpg -->
            <div class="bg-white/80 overflow-hidden shadow-xl sm:rounded-lg flex p-6 bg-cover bg-center"
                 style="background-image: url('{{ asset('images/autonegro.jpg') }}');">

                <x-validation-errors class="mb-4" />

                <form method="POST" action="{{ route('register') }}" class="w-full">
                    @csrf

                    <div>
                        <x-label for="name" value="{{ __('Nombre') }}" class="text-white" />
                        <x-input id="name" class="block mt-1 w-full"
                                 type="text" name="name"
                                 :value="old('name')" required autofocus
                                 autocomplete="name" />
                    </div>

                    <div class="mt-4">
                        <x-label for="email" value="{{ __('Correo electrónico') }}" class="text-white" />
                        <x-input id="email" class="block mt-1 w-full"
                                 type="email" name="email"
                                 :value="old('email')" required
                                 autocomplete="username" />
                    </div>

                    <div class="mt-4">
                        <x-label for="password" value="{{ __('Contraseña') }}" class="text-white" />
                        <x-input id="password" class="block mt-1 w-full"
                                 type="password"
                                 name="password"
                                 required autocomplete="new-password" />
                    </div>

                    <div class="mt-4">
                        <x-label for="password_confirmation" value="{{ __('Confirmar contraseña') }}" class="text-white" />
                        <x-input id="password_confirmation" class="block mt-1 w-full"
                                 type="password"
                                 name="password_confirmation" required
                                 autocomplete="new-password" />
                    </div>

                    @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                        <div class="mt-4">
                            <x-label for="terms" class="text-white">
                                <div class="flex items-center">
                                    <x-checkbox name="terms" id="terms" required />
                                    <div class="ms-2">
                                        {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                                'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="underline text-sm text-white hover:text-gray-200 rounded-md">'.__('Terms of Service').'</a>',
                                                'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="underline text-sm text-white hover:text-gray-200 rounded-md">'.__('Privacy Policy').'</a>',
                                        ]) !!}
                                    </div>
                                </div>
                            </x-label>
                        </div>
                    @endif

                    <div class="flex items-center justify-end mt-4">
                        <a class="underline text-sm text-white hover:text-gray-200 rounded-md"
                           href="{{ route('login') }}">
                            {{ __('¿Ya tienes cuenta?') }}
                        </a>
                        <x-button class="ms-4">
                            {{ __('Registrarse') }}
                        </x-button>
                    </div>
                </form>
            </div>
        </x-authentication-card>
    </div>
</x-guest-layout>