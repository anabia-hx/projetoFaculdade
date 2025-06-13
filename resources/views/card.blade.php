<x-layouts.app :title="__('Cartão de Membro')">
    <div class="container max-w-2xl mx-auto mt-6 space-y-6">
        <h2 class="text-2xl font-semibold mb-4">Painel do Cartão de Membro</h2>

        <div class="bg-white shadow rounded p-4">
            <p><strong>Nome:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Tipo de Conta:</strong> {{ ucfirst($user->type) }}</p>
        </div>

        @if ($card)
            <div class="bg-green-100 border border-green-300 p-4 rounded">
                <h3 class="text-lg font-semibold mb-2">Informações do Cartão</h3>
                <p><strong>Número do Cartão:</strong> {{ $card->card_number }}</p>
                <p><strong>Saldo:</strong> €{{ number_format($card->balance, 2) }}</p>

                @if ($user->type === 'pending_member')
                    <div class="mt-6 bg-yellow-50 border border-yellow-300 p-4 rounded">
                        <p class="text-yellow-800 mb-3">⚠️ Ainda não és membro do clube.</p>
                        <p class="mb-4">Para desbloquear funcionalidades exclusivas, deves pagar a taxa de inscrição.</p>
                        
                        <a href="{{ route('membership.payment') }}"
   class="block w-full text-center mt-5 bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded shadow-lg transition-all duration-150 ease-in-out">
   👉 Tornar-se Membro (€100)
</a>

                    </div>
                @elseif ($user->type === 'member')
                    <div class="mt-4 space-y-2">
                        <a href="{{ route('user.card.operations') }}"
                           class="block text-blue-600 underline">Ver Histórico de Transações</a>
                        <a href="{{ route('user.card.topup.form') }}"
                           class="block text-green-600 underline">Carregar Saldo</a>
                    </div>
                @endif
            </div>
        @else
            <div class="bg-red-100 border border-red-300 p-4 rounded">
                <p>❌ Erro: cartão não encontrado.</p>
            </div>
        @endif
    </div>
</x-layouts.app>
