<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detail Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 shadow-sm rounded-lg p-8">
                <div class="space-y-4">
                    <div class="flex">
                        <div class="w-1/4 font-medium text-gray-500">Nama</div>
                        <div class="w-3/4">{{ $product->name }}</div>
                    </div>

                    <div class="flex">
                        <div class="w-1/4 font-medium text-gray-500">Deskripsi</div>
                        <div class="w-3/4">{{ $product->description }}</div>
                    </div>

                    <div class="flex">
                        <div class="w-1/4 font-medium text-gray-500">Harga</div>
                        <div class="w-3/4">Rp {{ number_format($product->price) }}</div>
                    </div>

                    <div class="flex">
                        <div class="w-1/4 font-medium text-gray-500">Stok</div>
                        <div class="w-3/4">{{ $product->stock }}</div>
                    </div>

                    <div class="flex">
                        <div class="w-1/4 font-medium text-gray-500">Dibuat pada</div>
                        <div class="w-3/4">{{ $product->created_at->format('d M Y H:i:s') }}</div>
                    </div>
                </div>

                <div class="mt-6">
                    <a href="{{ route('products.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>