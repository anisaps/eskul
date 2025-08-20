<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Kas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('status'))
                        <div class="bg-green-100 text-green-800 p-2 rounded mb-4">{{ session('status') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="bg-red-100 text-red-800 p-2 rounded mb-4">
                            <ul class="list-disc pl-5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Filter Ekskul --}}
                    <form method="GET" action="{{ route('kas.index') }}" class="mb-4 flex items-center gap-2">
                        <label for="ekskul_id" class="mr-2">Pilih Ekskul:</label>
                        <select id="ekskul_id" name="ekskul_id" class="border p-2">
                            <option value="">-- Pilih --</option>
                            @foreach($eksuls as $e)
                                <option value="{{ $e->id }}" {{ (string)$ekskulId === (string)$e->id ? 'selected' : '' }}>{{ $e->nama_ekskul }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="bg-gray-800 text-white px-3 py-2 rounded">Terapkan</button>
                        @if($ekskulId)
                            <a href="{{ route('kas.export.csv', ['ekskul_id' => $ekskulId]) }}" class="ml-auto bg-blue-600 text-white px-3 py-2 rounded">Download CSV</a>
                            <a href="{{ route('kas.export.pdf', ['ekskul_id' => $ekskulId]) }}" class="bg-red-600 text-white px-3 py-2 rounded">Download PDF</a>
                            <a href="{{ route('kas.export.excel', ['ekskul_id' => $ekskulId]) }}" class="bg-green-600 text-white px-3 py-2 rounded">Download Excel</a>
                        @endif
                    </form>

                    @if($ekskulId)
                        {{-- Ringkasan --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                            <div class="p-4 border rounded">
                                <div class="text-gray-500">Total Pemasukan</div>
                                <div class="text-xl font-semibold">Rp {{ number_format($totalIncome, 2) }}</div>
                            </div>
                            <div class="p-4 border rounded">
                                <div class="text-gray-500">Total Pengeluaran</div>
                                <div class="text-xl font-semibold">Rp {{ number_format($totalExpense, 2) }}</div>
                            </div>
                            <div class="p-4 border rounded">
                                <div class="text-gray-500">Saldo</div>
                                <div class="text-xl font-semibold">Rp {{ number_format($balance, 2) }}</div>
                            </div>
                        </div>

                        {{-- Pengaturan Kas (sekali di awal, lalu terkunci) --}}
                        <div class="mb-8 p-4 border rounded">
                            <h2 class="font-semibold mb-3">Pengaturan Kas</h2>
                            @if($setting && $setting->locked)
                                <div class="text-sm text-gray-700">Pengaturan sudah dikunci pada {{ optional($setting->locked_at)->format('Y-m-d H:i') }}.</div>
                                <div class="text-sm">Frekuensi: {{ strtoupper($setting->frequency_type) }} setiap {{ $setting->interval_value }} periode, dimulai {{ optional($setting->start_date)->format('Y-m-d') }}, iuran/periode: Rp {{ number_format($setting->amount_per_period, 2) }}</div>
                            @else
                                <form method="POST" action="{{ route('kas.setting.save') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
                                    @csrf
                                    <input type="hidden" name="ekskul_id" value="{{ $ekskulId }}">
                                    <div>
                                        <label class="block text-sm">Frekuensi</label>
                                        <select name="frequency_type" class="border p-2 w-full">
                                            <option value="weekly">Weekly</option>
                                            <option value="monthly">Monthly</option>
                                            <option value="custom">Custom</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm">Interval</label>
                                        <input type="number" min="1" name="interval_value" class="border p-2 w-full" value="1">
                                    </div>
                                    <div>
                                        <label class="block text-sm">Tanggal Mulai</label>
                                        <input type="date" name="start_date" class="border p-2 w-full">
                                    </div>
                                    <div>
                                        <label class="block text-sm">Iuran/Periode</label>
                                        <input type="number" step="0.01" name="amount_per_period" class="border p-2 w-full" value="0">
                                    </div>
                                    <div>
                                        <button type="submit" class="bg-green-600 text-white px-3 py-2 rounded w-full">Simpan & Kunci</button>
                                    </div>
                                </form>
                            @endif
                        </div>

                        {{-- Form Pemasukan --}}
                        <div class="mb-8 p-4 border rounded">
                            <h2 class="font-semibold mb-3">Catat Pemasukan</h2>
                            <form method="POST" action="{{ route('kas.income.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
                                @csrf
                                <input type="hidden" name="ekskul_id" value="{{ $ekskulId }}">
                                <div>
                                    <label class="block text-sm">Anggota</label>
                                    <select name="member_id" class="border p-2 w-full">
                                        @foreach($members as $m)
                                            <option value="{{ $m->id }}">{{ $m->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm">Tanggal</label>
                                    <input type="date" name="date" class="border p-2 w-full" required>
                                </div>
                                <div>
                                    <label class="block text-sm">Jumlah</label>
                                    <input type="number" step="0.01" name="amount" class="border p-2 w-full" required>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm">Catatan</label>
                                    <input type="text" name="notes" class="border p-2 w-full" placeholder="Opsional">
                                </div>
                                <div class="md:col-span-5">
                                    <button type="submit" class="bg-blue-600 text-white px-3 py-2 rounded">Simpan Pemasukan</button>
                                </div>
                            </form>
                        </div>

                        {{-- Form Pengeluaran --}}
                        <div class="mb-8 p-4 border rounded">
                            <h2 class="font-semibold mb-3">Catat Pengeluaran</h2>
                            <form method="POST" action="{{ route('kas.expense.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
                                @csrf
                                <input type="hidden" name="ekskul_id" value="{{ $ekskulId }}">
                                <div>
                                    <label class="block text-sm">Tanggal</label>
                                    <input type="date" name="date" class="border p-2 w-full" required>
                                </div>
                                <div>
                                    <label class="block text-sm">Jumlah</label>
                                    <input type="number" step="0.01" name="amount" class="border p-2 w-full" required>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm">Alasan</label>
                                    <input type="text" name="reason" class="border p-2 w-full" required>
                                </div>
                                <div>
                                    <label class="block text-sm">Catatan</label>
                                    <input type="text" name="notes" class="border p-2 w-full" placeholder="Opsional">
                                </div>
                                <div class="md:col-span-5">
                                    <button type="submit" class="bg-red-600 text-white px-3 py-2 rounded">Simpan Pengeluaran</button>
                                </div>
                            </form>
                        </div>
                    @endif

                    <table class="min-w-full bg-white border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-2 border">Tanggal</th>
                                <th class="p-2 border">Tipe</th>
                                <th class="p-2 border">Member</th>
                                <th class="p-2 border">Jumlah</th>
                                <th class="p-2 border">Alasan</th>
                                <th class="p-2 border">Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $t)
                                <tr>
                                    <td class="p-2 border">{{ optional($t->date)->format('Y-m-d') }}</td>
                                    <td class="p-2 border">{{ $t->type }}</td>
                                    <td class="p-2 border">{{ optional($t->member)->name }}</td>
                                    <td class="p-2 border">{{ number_format($t->amount, 2) }}</td>
                                    <td class="p-2 border">{{ $t->reason }}</td>
                                    <td class="p-2 border">{{ $t->notes }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">{{ $transactions->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


