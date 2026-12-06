<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Struk Laundry</h2></x-slot>
    <div class="py-8 max-w-md mx-auto sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded print:hidden">{{ session('success') }}</div>
        @endif
        <div class="bg-white shadow rounded p-6">
            <h3 class="text-center font-bold text-lg">LAUNDRY KELOMPOK F</h3>
            <p class="text-center text-sm text-gray-500 mb-4">{{ $order->created_at->format('d/m/Y H:i') }}</p>
            <table class="w-full text-sm">
                <tr><td>Kode</td><td class="text-right">{{ $order->kode }}</td></tr>
                <tr><td>Pelanggan</td><td class="text-right">{{ $order->customer->nama }}</td></tr>
                <tr><td>Telepon</td><td class="text-right">{{ $order->customer->telepon }}</td></tr>
                <tr><td>Layanan</td><td class="text-right">{{ $order->service->nama }}</td></tr>
                <tr><td>Berat</td><td class="text-right">{{ $order->berat }} kg</td></tr>
                <tr><td>Harga/kg</td><td class="text-right">Rp {{ number_format($order->service->harga_per_kg, 0, ',', '.') }}</td></tr>
                <tr class="border-t font-bold"><td>TOTAL</td><td class="text-right">Rp {{ number_format($order->total, 0, ',', '.') }}</td></tr>
                <tr><td>Status</td><td class="text-right">{{ $order->status }}</td></tr>
            </table>
            @if ($order->catatan)
                <p class="mt-3 text-sm">Catatan: {{ $order->catatan }}</p>
            @endif
        </div>
        <div class="mt-4 flex gap-2 print:hidden">
            <button onclick="window.print()" class="px-4 py-2 bg-indigo-600 text-white rounded">Cetak</button>
            <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-gray-200 rounded">Kembali</a>
        </div>
    </div>
</x-app-layout>