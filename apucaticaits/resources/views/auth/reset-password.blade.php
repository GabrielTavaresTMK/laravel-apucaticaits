<x-guest-layout>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email"
                          class="mt-1 block w-full"
                          :value="old('email', $request->email)" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2"/>
        </div>

        <div class="mt-3">
            <x-input-label for="password" value="Nova senha" />
            <x-text-input id="password" type="password" name="password"
                          class="mt-1 block w-full" required />
            <x-input-error :messages="$errors->get('password')" class="mt-2"/>
        </div>

        <div class="mt-3">
            <x-input-label for="password_confirmation" value="Confirmar senha" />
            <x-text-input id="password_confirmation" type="password"
                          name="password_confirmation"
                          class="mt-1 block w-full" required />
        </div>

        <div class="flex justify-end mt-4">
            <button class="px-4 py-2">
                Redefinir
            </button>
        </div>
    </form>

</x-guest-layout>
