@csrf
<div class="mb-4">
    <label class="block mb-1">Nama Layanan</label>
    <input type="text" name="nama" value="{{ old('nama', $service->nama ?? '') }}" class="w-full border-gray-300 rounded">
    @error('nama') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>
<div class="mb-4">
    <label class="block mb-1">Harga per Kg (Rp)</label>
    <input type="number" name="harga_per_kg" value="{{ old('harga_per_kg', $service->harga_per_kg ?? '') }}" class="w-full border-gray-300 rounded">
    @error('harga_per_kg') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>
<button class="px-4 py-2 bg-indigo-600 text-white rounded">Simpan</button>
<a href="{{ route('services.index') }}" class="ml-2 text-gray-600">Batal</a>