<x-guest-layout>

    <div class="mb-3 text-gray-700">
        Confirme sua senha antes de continuar.
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div>
            <x-input-label for="password" value="Senha" />
            <x-text-input id="password" type="password"
                          name="password" class="mt-1 block w-full"
                          required autofocus />
            <x-input-error :messages="$errors->get('password')" class="mt-2"/>
        </div>

        <div class="flex justify-end mt-4">
            <button class="px-4 py-2">
                Confirmar
            </button>
        </div>

    </form>

</x-guest-layout>
