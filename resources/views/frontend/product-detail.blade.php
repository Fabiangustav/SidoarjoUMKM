@extends('layouts.app')
@section('title', $product->name . ' - Sidoarjo.UMKM')
@section('content')
    <div class="min-h-screen bg-gray-50">

        {{-- NAVBAR --}}
        <nav class="bg-[#00A651] text-white sticky top-0 z-50 shadow-lg">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex items-center justify-between h-20 gap-5">
                    <a href="/" class="flex items-center gap-3 shrink-0">
                        <img src="{{ asset('images/logo_darjo.png') }}" alt="Logo" class="w-12 h-12 object-contain">
                        <div class="leading-tight">
                            <h1 class="text-xl font-black">Sidoarjo<span class="font-light">.UMKM</span></h1>
                            <p class="text-[10px] text-green-100 uppercase tracking-widest">Marketplace UMKM Lokal</p>
                        </div>
                    </a>
                    <div class="flex items-center gap-3">
                        @auth
                            <a href="{{ route('seller.dashboard') }}"
                                class="px-5 py-2.5 bg-white text-[#00A651] text-sm font-bold rounded-full">Dashboard</a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="px-5 py-2.5 bg-red-500 text-white text-sm font-bold rounded-full">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}"
                                class="px-5 py-2.5 text-sm font-semibold hover:bg-white/20 rounded-full">Masuk</a>
                            <a href="{{ route('register') }}"
                                class="px-5 py-2.5 bg-white text-[#00A651] text-sm font-bold rounded-full">Daftar</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        {{-- BREADCRUMB --}}
        <div class="max-w-7xl mx-auto px-6 py-4">
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <a href="/" class="hover:text-[#00A651]">Beranda</a>
                <span>/</span>
                <a href="/#produk" class="hover:text-[#00A651]">Produk</a>
                <span>/</span>
                <span class="text-gray-800 font-semibold">{{ $product->name }}</span>
            </div>
        </div>

        {{-- DETAIL PRODUK --}}
        <div class="max-w-7xl mx-auto px-6 pb-16">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="grid md:grid-cols-2 gap-0">

                    {{-- GAMBAR --}}
                    <div class="bg-gray-50 p-8 flex items-center justify-center">
                        <img src="{{ asset('storage/' . $product->image) }}"
                            class="w-full max-w-md rounded-2xl object-cover shadow-lg" alt="{{ $product->name }}">
                    </div>

                    {{-- INFO + ORDER --}}
                    <div class="p-8">

                        {{-- Badge --}}
                        <span
                            class="inline-block bg-green-100 text-[#00A651] text-xs font-bold px-3 py-1 rounded-full mb-4">
                            {{ $product->kategori ?? 'Produk UMKM' }}
                        </span>

                        <h1 class="text-3xl font-black text-gray-800">{{ $product->name }}</h1>

                        {{-- Toko --}}
                        <div class="mt-3 flex items-center gap-2">
                            <div
                                class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-[#00A651] font-black text-xs">
                                {{ strtoupper(substr($product->umkm->nama_umkm ?? 'U', 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-700">
                                    {{ $product->umkm->nama_umkm ?? 'UMKM Sidoarjo' }}</p>
                                <p class="text-xs text-gray-400">{{ $product->umkm->kecamatan ?? 'Sidoarjo' }}</p>
                            </div>
                        </div>

                        {{-- Harga --}}
                        <div class="mt-6 pb-6 border-b border-gray-100">
                            <h2 class="text-4xl font-black text-[#00A651]">
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                            </h2>
                            @if ($product->discount_price)
                                <p class="text-gray-400 line-through text-sm mt-1">
                                    Rp{{ number_format($product->discount_price, 0, ',', '.') }}
                                </p>
                            @endif
                        </div>

                        {{-- Deskripsi --}}
                        @if ($product->description)
                            <div class="mt-5 pb-5 border-b border-gray-100">
                                <h3 class="text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Deskripsi</h3>
                                <p class="text-gray-500 text-sm leading-relaxed">{{ $product->description }}</p>
                            </div>
                        @endif

                        {{-- FORM ORDER --}}
                        <div class="mt-6 space-y-5">
                            <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider">Detail Pesanan</h3>

                            {{-- QTY --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Jumlah</label>
                                <div class="flex items-center gap-3">
                                    <button type="button" onclick="changeQty(-1)"
                                        class="w-10 h-10 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-black text-xl flex items-center justify-center transition">
                                        -
                                    </button>
                                    <input type="number" id="qty" value="1" min="1"
                                        max="{{ $product->stock }}"
                                        class="w-16 text-center border border-gray-200 rounded-xl py-2 font-bold text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#00A651]">
                                    <button type="button" onclick="changeQty(1)"
                                        class="w-10 h-10 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-black text-xl flex items-center justify-center transition">
                                        +
                                    </button>
                                    <span class="text-xs text-gray-400">Stok: {{ $product->stock }}</span>
                                </div>
                            </div>

                            {{-- LEVEL PEDAS (jika makanan dan has_level aktif) --}}
                            @if ($product->has_level)
                                <div>
                                    <label class="block text-sm font-semibold text-gray-600 mb-2">
                                        Level Pedas
                                        <span class="text-gray-400 font-normal">(ketik angka, misal: 0, 1, 2, 3...)</span>
                                    </label>
                                    <input type="number" id="level_pedas" value="0" min="0" max="10"
                                        placeholder="0 = tidak pedas"
                                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#00A651]">
                                </div>
                            @endif

                            {{-- UKURAN MINUMAN (jika ada opsi ukuran) --}}
                            @if ($product->ukuran_options && count($product->ukuran_options) > 0)
                                <div>
                                    <label class="block text-sm font-semibold text-gray-600 mb-2">Ukuran</label>
                                    <div class="flex gap-3 flex-wrap">
                                        @foreach ($product->ukuran_options as $ukuran)
                                            <button type="button" onclick="selectUkuran(this, '{{ $ukuran }}')"
                                                class="ukuran-btn px-5 py-2.5 border-2 border-gray-200 rounded-xl text-sm font-semibold text-gray-600 hover:border-[#00A651] hover:text-[#00A651] transition">
                                                {{ $ukuran }}
                                            </button>
                                        @endforeach
                                    </div>
                                    <input type="hidden" id="ukuran_dipilih"
                                        value="{{ $product->ukuran_options[0] ?? '' }}">
                                </div>
                            @endif

                            {{-- CATATAN --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Catatan <span
                                        class="text-gray-400 font-normal">(opsional)</span></label>
                                <textarea id="catatan" rows="2" placeholder="Contoh: tanpa bawang, extra saus, dll..."
                                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#00A651] resize-none"></textarea>
                            </div>

                            {{-- TOTAL --}}
                            <div class="bg-green-50 rounded-xl p-4 flex items-center justify-between">
                                <span class="text-sm font-semibold text-gray-600">Total Harga:</span>
                                <span id="total-harga" class="text-xl font-black text-[#00A651]">
                                    Rp{{ number_format($product->price, 0, ',', '.') }}
                                </span>
                            </div>

                            {{-- TOMBOL ORDER VIA WA --}}
                            <a id="btn-wa" href="#"
                                class="block w-full bg-[#25D366] hover:bg-green-500 text-white py-4 rounded-2xl font-black text-lg text-center transition shadow-lg"
                                onclick="orderViaWA(event)">
                                Pesan via WhatsApp
                            </a>

                            <a href="/"
                                class="block w-full border-2 border-gray-200 text-gray-500 py-3 rounded-2xl font-semibold text-sm text-center hover:bg-gray-50 transition">
                                Kembali Belanja
                            </a>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- FOOTER --}}
        <footer class="bg-[#263238] text-white py-8">
            <div class="max-w-7xl mx-auto px-6 flex items-center justify-between">
                <h3 class="font-black">Sidoarjo<span class="text-[#00A651]">.UMKM</span></h3>
                <p class="text-gray-400 text-sm">© {{ date('Y') }} Semua Hak Dilindungi</p>
            </div>
        </footer>

    </div>

    <script>
        const hargaSatuan = {{ $product->price }};
        const noWA = '{{ preg_replace('/[^0-9]/', '', $product->umkm->no_hp ?? '6281234567890') }}';
        const namaProduk = '{{ addslashes($product->name) }}';
        const namaUMKM = '{{ addslashes($product->umkm->nama_umkm ?? 'UMKM Sidoarjo') }}';

        function changeQty(delta) {
            const input = document.getElementById('qty');
            let val = parseInt(input.value) + delta;
            if (val < 1) val = 1;
            if (val > {{ $product->stock }}) val = {{ $product->stock }};
            input.value = val;
            updateTotal();
        }

        document.getElementById('qty').addEventListener('input', updateTotal);

        function updateTotal() {
            const qty = parseInt(document.getElementById('qty').value) || 1;
            const total = hargaSatuan * qty;
            document.getElementById('total-harga').textContent = 'Rp' + total.toLocaleString('id-ID');
        }

        function selectUkuran(btn, ukuran) {
            document.querySelectorAll('.ukuran-btn').forEach(b => {
                b.classList.remove('border-[#00A651]', 'text-[#00A651]', 'bg-green-50');
            });
            btn.classList.add('border-[#00A651]', 'text-[#00A651]', 'bg-green-50');
            document.getElementById('ukuran_dipilih').value = ukuran;
        }

        // Auto select first ukuran
        const firstUkuran = document.querySelector('.ukuran-btn');
        if (firstUkuran) firstUkuran.click();

        function orderViaWA(e) {
            e.preventDefault();

            const qty = document.getElementById('qty').value;
            const catatan = document.getElementById('catatan')?.value || '';
            const level = document.getElementById('level_pedas')?.value;
            const ukuran = document.getElementById('ukuran_dipilih')?.value;
            const total = hargaSatuan * parseInt(qty);

            let pesan = `Halo, saya ingin memesan dari *${namaUMKM}*:\n\n`;
            pesan += `*Produk:* ${namaProduk}\n`;
            pesan += `*Jumlah:* ${qty} pcs\n`;

            if (level !== undefined && level !== '') {
                pesan += `*Level Pedas:* ${level}\n`;
            }
            if (ukuran) {
                pesan += `*Ukuran:* ${ukuran}\n`;
            }
            if (catatan) {
                pesan += `*Catatan:* ${catatan}\n`;
            }

            pesan += `\n*Total:* Rp${total.toLocaleString('id-ID')}\n`;
            pesan += `\nMohon dikonfirmasi. Terima kasih!`;

            const waURL = `https://wa.me/${noWA}?text=${encodeURIComponent(pesan)}`;
            window.open(waURL, '_blank');
        }
    </script>

@endsection
