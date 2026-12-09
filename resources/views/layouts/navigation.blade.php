<div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
        Dashboard
    </x-nav-link>

    @if(auth()->user()->isAdmin())
        <x-nav-link :href="route('admin.panel')" :active="request()->routeIs('admin.*')">
            Panel Admin
        </x-nav-link>
    @endif

    @if(auth()->user()->isKasir())
        <x-nav-link :href="route('pos.check')" :active="request()->routeIs('pos.*')">
            Transaksi Kasir
        </x-nav-link>
    @endif
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="px-3 py-1.5 text-sm text-red-600 hover:underline">
            Keluar
        </button>
    </form>
    @if(auth()->user()->isAdmin())
        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
            Pengguna
        </x-nav-link>
        <x-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
            Kategori
        </x-nav-link>
        <x-nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')">
            Produk
        </x-nav-link>
        <x-nav-link :href="route('admin.customers.index')" :active="request()->routeIs('admin.customers.*')">
            Pelanggan
        </x-nav-link>
    @endif
</div>