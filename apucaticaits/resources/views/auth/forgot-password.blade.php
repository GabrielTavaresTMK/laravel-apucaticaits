<x-guest-layout>

    <div class="mb-3 text-gray-700">
        Digite seu e-mail e enviaremos um link para redefinir sua senha.
    </div>

    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email"
                          class="mt-1 block w-full"
                          :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2"/>
        </div>

        <div class="flex justify-end mt-4">
            <button class="px-4 py-2">
                Enviar link
            </button>
        </div>
    </form>

</x-guest-layout>
