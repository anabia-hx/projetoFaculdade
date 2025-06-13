<x-layouts.app :title="__('Dashboard')">

    <div class="p-6 space-y-6">

        <h1 class="text-2xl font-bold mb-6">Dashboard - Grocery Store</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Total Vendas Mês -->
            <div class="bg-white dark:bg-zinc-800 p-6 rounded-lg shadow text-center">
                <h2 class="text-gray-500 dark:text-gray-400 mb-2">Total de Vendas (mês)</h2>
                <p class="text-3xl font-extrabold text-green-600">€{{ number_format($salesThisMonth, 2) }}</p>
            </div>

            <!-- Membros Ativos -->
            <div class="bg-white dark:bg-zinc-800 p-6 rounded-lg shadow text-center">
                <h2 class="text-gray-500 dark:text-gray-400 mb-2">Membros Ativos</h2>
                <p class="text-3xl font-extrabold text-blue-600">{{ $activeMembers }}</p>
            </div>

            <!-- Produtos com Stock Baixo -->
            <div class="bg-white dark:bg-zinc-800 p-6 rounded-lg shadow text-center">
                <h2 class="text-gray-500 dark:text-gray-400 mb-2">Produtos com Stock Baixo</h2>
                <p class="text-3xl font-extrabold text-red-600">{{ $lowStockCount }}</p>
            </div>

        </div>

        <div class="w-full max-w-md mx-auto">
            <h3 class="text-lg font-semibold mb-4">Vendas últimos 6 meses</h3>
            @php
                $maxSales = $salesByMonth->max();
            @endphp
            @foreach($salesByMonth as $index => $sales)
                <div class="mb-2">
                    <div class="flex justify-between text-sm mb-1">
                        <span>{{ $last6Months[$index] }}</span>
                        <span>€{{ number_format($sales, 2) }}</span>
                    </div>
                    <div class="bg-gray-300 rounded h-4">
                        <div class="bg-green-600 h-4 rounded" style="width: {{ min(100, ($sales / $maxSales * 100)) }}%">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="bg-white dark:bg-neutral-800 p-4 rounded-xl shadow-md">
            <canvas id="salesChart" class="w-full" height="150"></canvas>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const ctx = document.getElementById('salesChart').getContext('2d');

                const labels = {!! json_encode($last6Months->values()) !!};
                const salesData = {!! json_encode($salesByMonth->values()) !!};

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Vendas (€)',
                            data: salesData,
                            backgroundColor: '#22c55e',
                            borderRadius: 4,
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: true },
                            title: {
                                display: true,
                                text: 'Vendas dos últimos 6 meses'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function (value) {
                                        return '€' + value;
                                    }
                                }
                            }
                        }
                    }
                });
            });
        </script>
        <div class="bg-white dark:bg-neutral-800 p-4 rounded-xl shadow-md mt-8">
            <h2 class="text-xl font-bold mb-4">Produtos por Categoria</h2>
            <canvas id="categoryChart" height="150"></canvas>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const ctx = document.getElementById('categoryChart').getContext('2d');

                const categoryLabels = {!! json_encode($categoryLabels) !!};
                const productCounts = {!! json_encode($categoryProductCounts) !!};

                new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: categoryLabels,
                        datasets: [{
                            label: 'Produtos por Categoria',
                            data: productCounts,
                            backgroundColor: [
                                '#22c55e', '#3b82f6', '#f59e0b', '#ef4444', '#8b5cf6',
                                '#14b8a6', '#e11d48', '#f97316', '#0ea5e9'
                            ],
                            borderColor: '#fff',
                            borderWidth: 2,
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'bottom' },
                            title: {
                                display: true,
                                text: 'Distribuição de Produtos por Categoria'
                            }
                        }
                    }
                });
            });
        </script>
    </div>
</x-layouts.app>