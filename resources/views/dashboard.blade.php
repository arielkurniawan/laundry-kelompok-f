<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Dashboard</h2></x-slot>
    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white p-6 rounded shadow"><p class="text-gray-500">Pelanggan</p><p class="text-3xl font-bold">{{ $pelanggan }}</p></div>
        <div class="bg-white p-6 rounded shadow"><p class="text-gray-500">Total Order</p><p class="text-3xl font-bold">{{ $totalOrder }}</p></div>
        <div class="bg-white p-6 rounded shadow"><p class="text-gray-500">Sedang Diproses</p><p class="text-3xl font-bold">{{ $proses }}</p></div>
        <div class="bg-white p-6 rounded shadow"><p class="text-gray-500">Pendapatan</p><p class="text-3xl font-bold">Rp {{ number_format($pendapatan, 0, ',', '.') }}</p></div>
    </div>
</x-app-layout>