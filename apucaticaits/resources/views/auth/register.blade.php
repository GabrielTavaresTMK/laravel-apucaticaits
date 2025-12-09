<x-guest-layout>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="name" value="Nome" />
            <x-text-input id="name" type="text" name="name"
                          class="mt-1 block w-full"
                          :value="old('name')" required autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-2"/>
        </div>

        <div class="mt-3">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email"
                          class="mt-1 block w-full"
                          :value="old('email')" required />
            <x-input-error :messages="$errors->get('email')" class="mt-2"/>
        </div>

        <div class="mt-3">
            <x-input-label for="password" value="Senha" />
            <x-text-input id="password" type="password"
                          name="password" class="mt-1 block w-full"
                          required />
            <x-input-error :messages="$errors->get('password')" class="mt-2"/>
        </div>

        <div class="mt-3">
            <x-input-label for="password_confirmation" value="Confirmar senha" />
            <x-text-input id="password_confirmation" type="password"
                          name="password_confirmation"
                          class="mt-1 block w-full" required />
        </div>

        <div class="flex items-center justify-between mt-4">
            <a class="text-sm text-dark" href="{{ route('login') }}">
                Já tem conta?
            </a>

            <button class="px-4 py-2">
                Registrar
            </button>
        </div>

    </form>

</x-guest-layout>
