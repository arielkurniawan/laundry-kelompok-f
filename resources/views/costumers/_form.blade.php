@csrf
<div class="mb-4">
    <label class="block mb-1">Nama</label>
    <input type="text" name="nama" value="{{ old('nama', $customer->nama ?? '') }}" class="w-full border-gray-300 rounded">
    @error('nama') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>
<div class="mb-4">
    <label class="block mb-1">Telepon</label>
    <input type="text" name="telepon" value="{{ old('telepon', $customer->telepon ?? '') }}" class="w-full border-gray-300 rounded">
    @error('telepon') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>
<div class="mb-4">
    <label class="block mb-1">Alamat</label>
    <textarea name="alamat" class="w-full border-gray-300 rounded">{{ old('alamat', $customer->alamat ?? '') }}</textarea>
</div>
<button class="px-4 py-2 bg-indigo-600 text-white rounded">Simpan</button>
<a href="{{ route('customers.index') }}" class="ml-2 text-gray-600">Batal</a>