<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-cover bg-center" 
         style="background-image: url('https://images.unsplash.com/photo-1503376780353-7e6692767b70');">

        <div class="w-full max-w-md bg-white/95 backdrop-blur rounded-xl shadow-2xl p-8">

            <!-- Logo -->
            <div class="flex justify-center mb-4">
                <x-authentication-card-logo />
            </div>

            <!-- Título -->
            <h2 class="text-2xl font-bold text-center text-gray-800 mb-4">
                Recuperar contrase&ntilde;a
            </h2>

            <!-- Texto -->
            <div class="mb-4 text-sm text-gray-600 text-center">
                Olvidaste tu contrase&ntilde;a? No hay problema. Ingresa tu correo electr&oacute;nico y te enviaremos un enlace para restablecerla.
            </div>

            @session('status')
                <div class="mb-4 font-medium text-sm text-green-600 text-center">
                    {{ $value }}
                </div>
            @endsession

            <x-validation-errors class="mb-4" />

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <!-- Email -->
                <div class="block">
                    <label class="block text-sm font-medium text-gray-700">
                        Correo electronico
                    </label>

                    <input id="email"
                           class="block mt-1 w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required autofocus>
                </div>

                <!-- Botón -->
                <div class="flex items-center justify-end mt-6">
                    <button type="submit"
                        class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                        Enviar enlace de recuperacion
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-guest-layout>