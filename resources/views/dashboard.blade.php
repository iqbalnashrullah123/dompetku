<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h2 class="font-bold text-xl text-slate-800 leading-tight">Halo, {{ Auth::user()->name }}!</h2>
                <p class="text-xs text-slate-500 mt-0.5">Ringkasan aktivitas keuanganmu bulan {{ now()->translatedFormat('F Y') }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('budgets.index') }}" class="px-3.5 py-2 bg-white border border-slate-200 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-50 transition">Atur Anggaran</a>
                <a href="{{ route('transactions.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg shadow-sm shadow-indigo-200 hover:bg-indigo-700 transition">+ Catat Transaksi</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Kartu Ringkasan -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Total Saldo -->
                <div class="bg-gradient-to-br from-indigo-600 to-violet-600 text-white shadow-md shadow-indigo-100 rounded-2xl p-6 relative overflow-hidden">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wider text-indigo-100">Total Saldo Saat Ini</p>
                            <p class="text-3xl font-extrabold mt-2">Rp {{ number_format($balance, 0, ',', '.') }}</p>
                        </div>
                        <div class="p-2.5 bg-white/15 rounded-xl">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="3"/><path d="M2 10h20"/><circle cx="17" cy="14.5" r="1.5" fill="currentColor"/></svg>
                        </div>
                    </div>
                    <p class="text-xs text-indigo-200 mt-4">Akumulasi seluruh pemasukan dikurangi pengeluaran</p>
                </div>

                <!-- Pemasukan Bulan Ini -->
                <div class="bg-white shadow-sm border border-slate-200/80 rounded-2xl p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pemasukan Bulan Ini</p>
                            <p class="text-2xl font-extrabold text-emerald-600 mt-2">+ Rp {{ number_format($monthlyIncome, 0, ',', '.') }}</p>
                        </div>
                        <div class="p-2.5 bg-emerald-50 text-emerald-600 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 11l5-5m0 0l5 5m-5-5v12"/></svg>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-4">Periode {{ now()->format('F Y') }}</p>
                </div>

                <!-- Pengeluaran Bulan Ini -->
                <div class="bg-white shadow-sm border border-slate-200/80 rounded-2xl p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pengeluaran Bulan Ini</p>
                            <p class="text-2xl font-extrabold text-rose-600 mt-2">- Rp {{ number_format($monthlyExpense, 0, ',', '.') }}</p>
                        </div>
                        <div class="p-2.5 bg-rose-50 text-rose-600 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 13l-5 5m0 0l-5-5m5 5V6"/></svg>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-4">Periode {{ now()->format('F Y') }}</p>
                </div>
            </div>

            <!-- Grafik & Status Anggaran -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm border border-slate-200/80 rounded-2xl p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-base font-bold text-slate-800">Distribusi Pengeluaran ({{ now()->format('F Y') }})</h3>
                        <span class="text-xs px-2.5 py-1 bg-slate-100 text-slate-600 rounded-full font-medium">Chart.js</span>
                    </div>
                    @if ($chartData->isEmpty())
                        <div class="py-12 text-center">
                            <p class="text-slate-400 text-sm">Belum ada data pengeluaran bulan ini untuk ditampilkan pada grafik.</p>
                            <a href="{{ route('transactions.create') }}" class="inline-block mt-3 text-xs font-semibold text-indigo-600 hover:underline">+ Catat pengeluaran pertama</a>
                        </div>
                    @else
                        <div class="max-w-xs mx-auto py-2">
                            <canvas id="expenseChart"></canvas>
                        </div>
                    @endif
                </div>

                <div class="bg-white shadow-sm border border-slate-200/80 rounded-2xl p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-base font-bold text-slate-800">Monitoring Target Anggaran</h3>
                        <a href="{{ route('budgets.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Kelola Anggaran →</a>
                    </div>
                    @if ($budgets->isEmpty())
                        <div class="py-12 text-center">
                            <p class="text-slate-400 text-sm">Belum ada target anggaran bulan ini.</p>
                            <a href="{{ route('budgets.index') }}" class="inline-block mt-3 text-xs font-semibold text-indigo-600 hover:underline">+ Tetapkan batas anggaran</a>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($budgets as $budget)
                                @php
                                    $barColor = $budget->percentage > 100 ? 'bg-rose-600' : ($budget->percentage >= 80 ? 'bg-amber-500' : 'bg-emerald-500');
                                    $badgeStyle = $budget->percentage > 100 ? 'bg-rose-50 text-rose-700' : ($budget->percentage >= 80 ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700');
                                @endphp
                                <div class="p-3.5 rounded-xl bg-slate-50/80 border border-slate-100">
                                    <div class="flex justify-between items-center text-xs mb-1.5">
                                        <span class="font-bold text-slate-800">{{ $budget->category->name }}</span>
                                        <span class="px-2 py-0.5 rounded-full font-semibold {{ $badgeStyle }}">{{ $budget->percentage }}%</span>
                                    </div>
                                    <div class="text-xs text-slate-500 mb-2">
                                        Terpakai <strong class="text-slate-700">Rp {{ number_format($budget->spent, 0, ',', '.') }}</strong> dari Rp {{ number_format($budget->amount_limit, 0, ',', '.') }}
                                    </div>
                                    <div class="w-full bg-slate-200 rounded-full h-2">
                                        <div class="{{ $barColor }} h-2 rounded-full transition-all" style="width: {{ min($budget->percentage, 100) }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Transaksi Terbaru -->
            <div class="bg-white shadow-sm border border-slate-200/80 rounded-2xl p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-base font-bold text-slate-800">5 Transaksi Terbaru</h3>
                    <a href="{{ route('transactions.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Lihat Semua Riwayat →</a>
                </div>
                @if ($recentTransactions->isEmpty())
                    <p class="text-slate-400 text-sm text-center py-6">Belum ada transaksi tercatat.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100 text-sm">
                            <thead>
                                <tr class="text-left text-xs font-semibold text-slate-400 uppercase">
                                    <th class="pb-3">Tanggal</th>
                                    <th class="pb-3">Kategori</th>
                                    <th class="pb-3">Keterangan</th>
                                    <th class="pb-3 text-right">Nominal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($recentTransactions as $trx)
                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="py-3 text-slate-600">{{ $trx->transaction_date->format('d M Y') }}</td>
                                        <td class="py-3">
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full text-white shadow-xs" style="background-color: {{ $trx->category->color }}">
                                                {{ $trx->category->name }}
                                            </span>
                                        </td>
                                        <td class="py-3 text-slate-700">{{ $trx->description ?? '-' }}</td>
                                        <td class="py-3 text-right font-bold {{ $trx->category->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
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
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    cutout: '65%',
                    plugins: {
                        legend: { position: 'bottom', labels: { padding: 16, usePointStyle: true } }
                    }
                }
            });
        </script>
    @endif
</x-app-layout>