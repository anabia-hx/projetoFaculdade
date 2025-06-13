<x-layouts.app :title="__('Dashboard')">

    <div class="p-6 space-y-6">

        <h1 class="text-2xl font-bold mb-6">Dashboard - Grocery Store</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Saldo do cartão -->
            @if($card)
                <div
                    class="p-6 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl shadow-lg text-white transform hover:scale-105 transition-transform duration-300">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-sm font-medium opacity-80">SALDO DISPONÍVEL</h3>
                            <p class="text-3xl font-bold mt-1">{{ number_format($card->balance, 2) }}€</p>
                        </div>
                        <div class="bg-white/20 p-2 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-white/20 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-sm">Atualizado em {{ now()->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            @endif

            <!-- Gastos mensais -->
            <div class="p-4 bg-white shadow rounded">
                <h3 class="text-lg font-semibold mb-2">Gastos Mensais</h3>
                <canvas id="monthlySpendingChart"></canvas>
            </div>

            <!-- Quantidade de produtos -->
            <div class="p-4 bg-white shadow rounded">
                <h3 class="text-lg font-semibold mb-2">Produtos Comprados por Mês</h3>
                <canvas id="productsQuantityChart"></canvas>
            </div>
        </div>
        <div class="p-4 shadow rounded w-full">
            <h3 class="text-lg font-semibold mb-4">Categorias Mais Compradas</h3>
            <canvas id="topCategoriesChart"></canvas>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const months = @json($monthlyLabels);
            const spending = @json($monthlySpending);
            const quantities = @json($monthlyQuantities);
            const topCategories = @json($topCategories);
            const topCategoryCounts = @json($topCategoryCounts);

            new Chart(document.getElementById('monthlySpendingChart'), {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Gastos (€)',
                        data: spending,
                        borderColor: 'rgb(75, 192, 192)',
                        tension: 0.2
                    }]
                }
            });

            new Chart(document.getElementById('productsQuantityChart'), {
                type: 'bar',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Quantidade Comprada',
                        data: quantities,
                        backgroundColor: 'rgb(54, 162, 235)'
                    }]
                }
            });

            new Chart(document.getElementById('topCategoriesChart'), {
                type: 'doughnut',
                data: {
                    labels: topCategories,
                    datasets: [{
                        label: 'Mais Compradas',
                        data: topCategoryCounts,
                        backgroundColor: ['#4CAF50', '#FFC107', '#F44336', '#3F51B5', '#009688']
                    }]
                }
            });
        </script>
    </div>
</x-layouts.app>