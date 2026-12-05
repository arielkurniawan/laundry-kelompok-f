<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Layanan</h2></x-slot>
    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <form action="{{ route('customers.update', $services) }}" method="POST" class="bg-white shadow rounded p-6">
            @method('PUT')
            @include('customers._form')
        </form>
    </div>
</x-app-layout>