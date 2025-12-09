<x-guest-layout>

    <div class="mb-3 text-gray-700">
        Obrigado por se registrar!  
        Antes de começar, confirme seu e-mail clicando no link enviado.
        Se não recebeu, podemos enviar outro.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-3 text-green-600">
            Um novo link foi enviado para seu e-mail.
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="px-4 py-2">
                Reenviar e-mail
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="underline text-sm">
                Sair
            </button>
        </form>

    </div>

</x-guest-layout>
