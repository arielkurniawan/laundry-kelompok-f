<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Transaksi Laundry</h2></x-slot>
    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        <div class="flex justify-between mb-4">
            <a href="{{ route('orders.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded">+ Transaksi Baru</a>
            <form method="GET">
                <select name="status" onchange="this.form.submit()" class="border-gray-300 rounded">
                    <option value="">Semua Status</option>
                    @foreach (['Diterima','Dicuci','Selesai','Diambil'] as $s)
                        <option value="{{ $s }}" @selected(request('status') == $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="bg-white shadow rounded p-4 overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b">
                        <th class="py-2">Kode</th><th>Pelanggan</th><th>Layanan</th>
                        <th>Berat</th><th>Total</th><th>Status</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($orders as $o)
                    <tr class="border-b">
                        <td class="py-2">{{ $o->kode }}</td>
                        <td>{{ $o->customer->nama }}</td>
                        <td>{{ $o->service->nama }}</td>
                        <td>{{ $o->berat }} kg</td>
                        <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('orders.status', $o) }}" method="POST">
                                @csrf @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="border-gray-300 rounded text-sm">
                                    @foreach (['Diterima','Dicuci','Selesai','Diambil'] as $s)
                                        <option value="{{ $s }}" @selected($o->status == $s)>{{ $s }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="space-x-2">
                            <a href="{{ route('orders.show', $o) }}" class="text-indigo-600">Struk</a>
                            <form action="{{ route('orders.destroy', $o) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-4 text-center text-gray-500">Belum ada transaksi.</td></tr>
                @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $orders->links() }}</div>
        </div>
    </div>
</x-app-layout>