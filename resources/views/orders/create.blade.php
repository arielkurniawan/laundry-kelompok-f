<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Transaksi Baru</h2></x-slot>
    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <form action="{{ route('orders.store') }}" method="POST" class="bg-white shadow rounded p-6">
            @csrf
            <div class="mb-4">
                <label class="block mb-1">Pelanggan</label>
                <select name="customer_id" class="w-full border-gray-300 rounded">
                    <option value="">-- Pilih --</option>
                    @foreach ($customers as $c)
                        <option value="{{ $c->id }}" @selected(old('customer_id') == $c->id)>{{ $c->nama }} - {{ $c->telepon }}</option>
                    @endforeach
                </select>
                @error('customer_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label class="block mb-1">Layanan</label>
                <select name="service_id" id="service" class="w-full border-gray-300 rounded">
                    <option value="" data-harga="0">-- Pilih --</option>
                    @foreach ($services as $s)
                        <option value="{{ $s->id }}" data-harga="{{ $s->harga_per_kg }}" @selected(old('service_id') == $s->id)>
                            {{ $s->nama }} (Rp {{ number_format($s->harga_per_kg, 0, ',', '.') }}/kg)
                        </option>
                    @endforeach
                </select>
                @error('service_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label class="block mb-1">Berat (kg)</label>
                <input type="number" step="0.1" name="berat" id="berat" value="{{ old('berat') }}" class="w-full border-gray-300 rounded">
                @error('berat') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4 p-3 bg-gray-100 rounded">
                Estimasi total: <strong id="total">Rp 0</strong>
            </div>
            <div class="mb-4">
                <label class="block mb-1">Catatan</label>
                <textarea name="catatan" class="w-full border-gray-300 rounded">{{ old('catatan') }}</textarea>
            </div>
            <button class="px-4 py-2 bg-indigo-600 text-white rounded">Simpan</button>
            <a href="{{ route('orders.index') }}" class="ml-2 text-gray-600">Batal</a>
        </form>
    </div>

    <script>
        const service = document.getElementById('service');
        const berat = document.getElementById('berat');
        const total = document.getElementById('total');
        function hitung() {
            const harga = service.selectedOptions[0].dataset.harga || 0;
            const t = Math.round(harga * (parseFloat(berat.value) || 0));
            total.textContent = 'Rp ' + t.toLocaleString('id-ID');
        }
        service.addEventListener('change', hitung);
        berat.addEventListener('input', hitung);
        hitung();
    </script>
</x-app-layout>