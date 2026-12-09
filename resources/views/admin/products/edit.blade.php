<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Produk: {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.products.update', $product) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="category_id" value="Kategori" />
                        <select id="category_id" name="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category_id')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="sku" value="SKU (Unik)" />
                        <x-text-input id="sku" name="sku" type="text" class="mt-1 block w-full" :value="old('sku', $product->sku)" required />
                        <x-input-error :messages="$errors->get('sku')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="name" value="Nama Produk" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $product->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="cost_price" value="Harga Modal (Rp)" />
                            <x-text-input id="cost_price" name="cost_price" type="number" min="0" step="1" class="mt-1 block w-full" :value="old('cost_price', $product->cost_price)" required />
                            <x-input-error :messages="$errors->get('cost_price')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="sell_price" value="Harga Jual (Rp)" />
                            <x-text-input id="sell_price" name="sell_price" type="number" min="0" step="1" class="mt-1 block w-full" :value="old('sell_price', $product->sell_price)" required />
                            <x-input-error :messages="$errors->get('sell_price')" class="mt-1" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="stock" value="Stok" />
                            <x-text-input id="stock" name="stock" type="number" min="0" step="1" class="mt-1 block w-full" :value="old('stock', $product->stock)" required />
                            <x-input-error :messages="$errors->get('stock')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="warranty_months" value="Garansi (Bulan, 0 = Tanpa Garansi)" />
                            <x-text-input id="warranty_months" name="warranty_months" type="number" min="0" max="120" step="1" class="mt-1 block w-full" :value="old('warranty_months', $product->warranty_months)" required />
                            <x-input-error :messages="$errors->get('warranty_months')" class="mt-1" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('admin.products.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
                        <x-primary-button>Perbarui</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>