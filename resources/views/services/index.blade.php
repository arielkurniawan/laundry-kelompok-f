<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Data Pelanggan</h2></x-slot>
    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        <a href="{{ route('customers.create') }}" class="inline-block mb-4 px-4 py-2 bg-indigo-600 text-white rounded">+ Tambah Pelanggan</a>
        <div class="bg-white shadow rounded p-4 overflow-x-auto">
            <table class="w-full text-left">
                <thead><tr class="border-b"><th class="py-2">Nama Layanan</th><th>Harga / Kg</th><th>Aksi</th></tr></thead>
...

                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td>{{ $service->nama }}</td>

                            <td>{{ $service->harga }}</td>

                            <td>
                                {{ $service->created_at }}
                            </td>

                            <td>
                                <form action="{{ route('services.destroy', $service->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="text-red-600">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-gray-500">
                                Belum ada data.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout> 