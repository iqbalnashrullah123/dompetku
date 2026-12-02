<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Target Anggaran (Budgeting)</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ session('success') }}</div>
            @endif

            <!-- Form Tetapkan Anggaran -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-800 mb-4">Atur Batas Pengeluaran Bulanan</h3>
                @if ($expenseCategories->isEmpty())
                    <p class="text-sm text-yellow-700 bg-yellow-50 p-3 rounded">
                        Kamu belum punya kategori pengeluaran. <a href="{{ route('categories.create') }}" class="underline font-semibold">Tambah kategori pengeluaran dulu</a>.
                    </p>
                @else
                    <form action="{{ route('budgets.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                        @csrf
                        <div class="md:col-span-2">
                            <label class="block text-xs font-medium text-gray-600">Kategori Pengeluaran</label>
                            <select name="category_id" required class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                @foreach ($expenseCategories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600">Batas Anggaran (Rp)</label>
                            <input type="number" name="amount_limit" min="1000" required placeholder="500000" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600">Bulan & Tahun</label>
                            <div class="flex space-x-1 mt-1">
                                <select name="month" class="block w-full rounded-md border-gray-300 text-sm">
                                    @for ($m = 1; $m <= 12; $m++)
                                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ date('M', mktime(0, 0, 0, $m, 1)) }}</option>
                                    @endfor
                                </select>
                                <input type="number" name="year" value="{{ $year }}" class="w-20 rounded-md border-gray-300 text-sm">
                            </div>
                        </div>
                        <div>
                            <button type="submit" class="w-full px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">Simpan</button>
                        </div>
                    </form>
                @endif
            </div>

            <!-- Daftar Progress Anggaran -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-base font-semibold text-gray-800">Monitoring Anggaran ({{ date('F', mktime(0, 0, 0, $month, 1)) }} {{ $year }})</h3>
                    <form method="GET" action="{{ route('budgets.index') }}" class="flex space-x-2">
                        <select name="month" onchange="this.form.submit()" class="rounded-md border-gray-300 text-xs">
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                            @endfor
                        </select>
                        <input type="number" name="year" value="{{ $year }}" onchange="this.form.submit()" class="w-20 rounded-md border-gray-300 text-xs">
                    </form>
                </div>

                @if ($budgets->isEmpty())
                    <p class="text-gray-500 text-center py-6 text-sm">Belum ada target anggaran untuk bulan ini.</p>
                @else
                    <div class="space-y-4">
                        @foreach ($budgets as $budget)
                            @php
                                $barColor = $budget->percentage > 100 ? 'bg-red-600' : ($budget->percentage >= 80 ? 'bg-yellow-500' : 'bg-green-600');
                                $barWidth = min($budget->percentage, 100);
                            @endphp
                            <div class="border rounded-lg p-4">
                                <div class="flex justify-between items-center mb-1">
                                    <div class="flex items-center space-x-2">
                                        <span class="w-3 h-3 rounded-full" style="background-color: {{ $budget->category->color }}"></span>
                                        <span class="font-semibold text-gray-800">{{ $budget->category->name }}</span>
                                        @if ($budget->percentage > 100)
                                            <span class="px-2 py-0.5 text-xs bg-red-100 text-red-700 rounded-full font-medium">Overbudget!</span>
                                        @elseif ($budget->percentage >= 80)
                                            <span class="px-2 py-0.5 text-xs bg-yellow-100 text-yellow-800 rounded-full font-medium">Mendekati Limit</span>
                                        @endif
                                    </div>
                                    <form action="{{ route('budgets.destroy', $budget) }}" method="POST" onsubmit="return confirm('Hapus target anggaran ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </div>
                                <div class="flex justify-between text-xs text-gray-600 mb-2">
                                    <span>Terpakai: <strong>Rp {{ number_format($budget->spent, 0, ',', '.') }}</strong> dari Rp {{ number_format($budget->amount_limit, 0, ',', '.') }}</span>
                                    <span>{{ $budget->percentage }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="{{ $barColor }} h-2.5 rounded-full" style="width: {{ $barWidth }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
