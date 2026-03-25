<x-guest-layout>
    <div style="
        background: url('{{ asset('images/moto1.jpg') }}') no-repeat center center fixed;
        background-size: cover;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    ">
        <div style="
            background: url('{{ asset('images/carroo.jpg') }}') no-repeat center center;
            background-size: cover;
            border-radius: 12px;
            padding: 30px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.4);
        ">
            <!-- Logo visible directamente -->
            <div style="text-align: center; margin-bottom: 15px;">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('images/logo.png') }}" alt="Motrix" style="height: 70px; width: auto; display: block; margin: 0 auto;">
                </a>
            </div>

            <x-validation-errors class="mb-4" />
            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600">
                    {{ session('status') }}
                </div>
            @endif
            <form method="POST" action="{{ route('login') }}" style="background: rgba(0,0,0,0.5); padding: 20px; border-radius: 10px;">
                @csrf
                <div>
                    <x-label for="email" value="{{ __('Correo electrónico') }}" style="color: white;" />
                    <x-input id="email" class="block mt-1 w-full"
                             type="email" name="email"
                             :value="old('email')" required autofocus
                             autocomplete="username" />
                </div>
                <div class="mt-4">
                    <x-label for="password" value="{{ __('Contraseña') }}" style="color: white;" />
                    <x-input id="password" class="block mt-1 w-full"
                             type="password"
                             name="password"
                             required
                             autocomplete="current-password" />
                </div>
                <div class="block mt-4">
                    <label for="remember_me" class="flex items-center">
                        <x-checkbox id="remember_me" name="remember" />
                        <span class="ms-2 text-sm text-white">{{ __('Recuérdame') }}</span>
                    </label>
                </div>
                <div class="flex items-center justify-end mt-4">
                    @if (Route::has('password.request'))
                        <a class="underline text-sm text-white hover:text-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                           href="{{ route('password.request') }}">
                            {{ __('¿Olvidaste tu contraseña?') }}
                        </a>
                    @endif
                    <x-button class="ms-4">
                        {{ __('Iniciar sesión') }}
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>