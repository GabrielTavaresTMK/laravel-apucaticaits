<x-guest-layout>

    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email"
                          class="mt-1 block w-full"
                          :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2"/>
        </div>

        <div class="mt-3">
            <x-input-label for="password" value="Senha" />
            <x-text-input id="password" type="password"
                          name="password" class="mt-1 block w-full"
                          required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2"/>
        </div>

        <div class="block mt-4">
            <label class="flex items-center">
                <input type="checkbox" name="remember" class="rounded">
                <span class="ms-2 text-sm">Lembrar-me</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-4">
            @if (Route::has('password.request'))
                <a class="text-sm text-dark" href="{{ route('password.request') }}">
                    Esqueci a senha
                </a>
            @endif

            <button class="px-4 py-2">
                Entrar
            </button>
        </div>

    </form>

</x-guest-layout>
