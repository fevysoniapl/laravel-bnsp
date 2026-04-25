<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Products') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                {{-- Header --}}
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
                    <div class="flex gap-2 justify-end">
                        <a href="{{ route('products.create') }}"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow-sm">
                            + Tambah
                        </a>

                        <a href="{{ route('products.export', request()->query()) }}"
                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg shadow-sm">
                            Export
                        </a>

                        <a href="{{ route('products.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow-sm">
                            Reset
                        </a>
                    </div>

                    <form method="GET" class="flex w-full md:w-1/2 gap-2">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari produk..."
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 outline-none">

                        <button class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-lg">
                            Cari
                        </button>
                    </form>
                </div>

                <div class="overflow-x-auto rounded">
                    @php
                        $direction = request('direction', 'asc');
                        $sort = request('sort', '');
                    @endphp
                    <table class="w-full text-left">
                        <thead class="bg-neutral-50 dark:bg-gray-700">
                            <tr>
                                <th class="p-2 border text-center">
                                    <a href="?sort=name&direction={{ request('direction') == 'asc' ? 'desc' : 'asc' }}">
                                        Nama

                                        @if($sort == 'name')
                                            {!! $direction == 'asc' ? '↑' : '↓' !!}
                                        @endif
                                    </a>
                                </th>

                                <th class="p-2 border text-center">
                                    <a href="?sort=price&direction={{ request('direction') == 'asc' ? 'desc' : 'asc' }}">
                                        Harga

                                        @if($sort == 'price')
                                            {!! $direction == 'asc' ? '↑' : '↓' !!}
                                        @endif
                                    </a>
                                </th>

                                <th class="p-2 border text-center">
                                    <a href="?sort=stock&direction={{ request('direction') == 'asc' ? 'desc' : 'asc' }}">
                                        Stok

                                        @if($sort == 'stock')
                                            {!! $direction == 'asc' ? '↑' : '↓' !!}
                                        @endif
                                    </a>
                                </th>

                                <th class="p-2 border text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($products as $product)
                            <tr class="border">
                                <td class="p-2">{{ $product->name }}</td>
                                <td class="p-2">Rp {{ number_format($product->price) }}</td>
                                <td class="p-2">{{ $product->stock }}</td>
                                <td class="p-2 flex gap-2 justify-center">

                                    <a href="{{ route('products.show', $product->id) }}"
                                    class="text-blue-500">Lihat</a>

                                    <a href="{{ route('products.edit', $product->id) }}"
                                    class="text-yellow-500">Edit</a>

                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Anda yakin ingin menghapus produk ini?')" class="text-red-500">
                                            Hapus
                                        </button>
                                    </form>

                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center p-4">Data kosong</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>