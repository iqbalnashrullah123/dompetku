<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard DompetKu</h2>
            <a href="{{ route('transactions.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">+ Catat Transaksi</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Kartu Ringkasan -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-6 border-l-4 border-indigo-600">
                    <p class="text-sm text-gray-500">Total Saldo Saat Ini</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">Rp {{ number_format($balance, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <p class="text-sm text-gray-500">Pemasukan ({{ now()->format('F Y') }})</p>
                    <p class="text-2xl font-bold text-green-600 mt-1">+ Rp {{ number_format($monthlyIncome, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500">
                    <p class="text-sm text-gray-500">Pengeluaran ({{ now()->format('F Y') }})</p>
                    <p class="text-2xl font-bold text-red-600 mt-1">- Rp {{ number_format($monthlyExpense, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Grafik & Status Anggaran -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-base font-semibold text-gray-800 mb-4">Pengeluaran per Kategori ({{ now()->format('F Y') }})</h3>
                    @if ($chartData->isEmpty())
                        <p class="text-gray-400 text-sm text-center py-12">Belum ada data pengeluaran bulan ini untuk ditampilkan pada grafik.</p>
                    @else
                        <div class="max-w-xs mx-auto">
                            <canvas id="expenseChart"></canvas>
                        </div>
                    @endif
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-base font-semibold text-gray-800">Status Target Anggaran Bulan Ini</h3>
                        <a href="{{ route('budgets.index') }}" class="text-xs text-indigo-600 hover:underline">Kelola Anggaran ?</a>
                    </div>
                    @if ($budgets->isEmpty())
                        <p class="text-gray-400 text-sm text-center py-12">Belum ada target anggaran bulan ini.</p>
                    @else
                        <div class="space-y-4">
                            @foreach ($budgets as $budget)
                                @php
                                    $barColor = $budget->percentage > 100 ? 'bg-red-600' : ($budget->percentage >= 80 ? 'bg-yellow-500' : 'bg-green-600');
                                @endphp
                                <div>
                                    <div class="flex justify-between text-xs mb-1">
                                        <span class="font-medium text-gray-700">{{ $budget->category->name }}</span>
                                        <span class="text-gray-600">Rp {{ number_format($budget->spent, 0, ',', '.') }} / Rp {{ number_format($budget->amount_limit, 0, ',', '.') }} ({{ $budget->percentage }}%)</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="{{ $barColor }} h-2 rounded-full" style="width: {{ min($budget->percentage, 100) }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Transaksi Terbaru -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-base font-semibold text-gray-800">5 Transaksi Terbaru</h3>
                    <a href="{{ route('transactions.index') }}" class="text-xs text-indigo-600 hover:underline">Lihat Semua ?</a>
                </div>
                @if ($recentTransactions->isEmpty())
                    <p class="text-gray-400 text-sm text-center py-4">Belum ada transaksi tercatat.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($recentTransactions as $trx)
                                    <tr>
                                        <td class="py-2.5 text-gray-600">{{ $trx->transaction_date->format('d M Y') }}</td>
                                        <td class="py-2.5">
                                            <span class="px-2 py-0.5 text-xs font-semibold rounded-full text-white" style="background-color: {{ $trx->category->color }}">
                                                {{ $trx->category->name }}
                                            </span>
                                        </td>
                                        <td class="py-2.5 text-gray-700">{{ $trx->description ?? '-' }}</td>
                                        <td class="py-2.5 text-right font-semibold {{ $trx->category->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $trx->category->type === 'income' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if ($chartData->isNotEmpty())
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('expenseChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        data: @json($chartData),
                        backgroundColor: @json($chartColors),
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });
        </script>
    @endif
</x-app-layout>
