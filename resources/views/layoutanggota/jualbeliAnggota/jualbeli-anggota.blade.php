<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Transaksi Anggota</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap"
        rel="stylesheet" />

    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                    },
                },
            },
        };
    </script>
</head>

<body class="font-poppins bg-gray-100 text-gray-800">

    <header>
        @include('layoutanggota.a.navbar-anggota')
    </header>

    <main class="pt-16">
        <section class="bg-[#4caf50] text-white text-center py-10 px-4">
            <h1 class="text-4xl font-bold tracking-wider">TRANSAKSI ANGGOTA</h1>
        </section>

        <section class="py-8 px-4">
            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    @forelse ($transaksis as $transaksi)
                        <div class="bg-white rounded-lg shadow-md flex flex-col">

                            {{-- Bagian Header Transaksi --}}
                            <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                                <div>
                                    <p class="font-semibold text-gray-800">No. Transaksi: {{ $transaksi->no_transaksi }}
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        {{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->translatedFormat('l, d F Y') }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-gray-600">Total Belanja</p>
                                    <p class="font-bold text-xl text-green-600">Rp
                                        {{ number_format($transaksi->total_harga, 0, ',', '.') }}</p>
                                </div>
                            </div>

                            {{-- Loop kedua: untuk setiap DETAIL PRODUK di dalam transaksi ini --}}
                            @foreach ($transaksi->detailTransaksis as $detail)
                                <div class="p-6 flex gap-6 border-b border-gray-100 last:border-b-0">
                                    <img src="{{ $detail->produk->image ?? 'https://placehold.co/100x100/e2e8f0/475569?text=Gambar' }}"
                                        alt="Gambar Produk" class="w-24 h-24 object-cover rounded-md flex-shrink-0">
                                    <div>
                                        <p class="text-lg font-semibold mb-1">
                                            {{ $detail->produk->name ?? 'Produk Telah Dihapus' }}</p>
                                        <p class="text-base text-gray-600 mb-2">{{ $detail->jumlah }} x
                                            Rp.{{ number_format($detail->harga_satuan, 0, ',', '.') }}</p>
                                        <p class="text-lg font-bold text-gray-800">Subtotal
                                            Rp.{{ number_format($detail->subtotal, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            @endforeach

                            {{-- Bagian Footer Transaksi --}}
                            <div class="p-4 bg-gray-50 rounded-b-lg">
                                <p class="font-semibold text-gray-700">Pembeli:
                                    {{ $transaksi->user->nama ?? 'Nama Tidak Ditemukan' }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-lg shadow-md p-8 text-center">
                            <p class="text-gray-500">Tidak ada riwayat transaksi untuk ditampilkan.</p>
                        </div>
                    @endforelse


                    {{-- <div class="bg-white rounded-lg shadow-md flex flex-col">
                        <div class="p-4 border-b border-gray-200 font-semibold text-xl">
                            <p>Jum'at, 8 Agustus 2025</p>
                            <p>10.30 WIB</p>
                        </div>
                        <div class="p-6 flex gap-6 flex-grow">
                            <img src="https://placehold.co/100x100/34d399/FFFFFF?text=Produk" alt="Gambar Produk"
                                class="w-24 h-24 object-cover rounded-md flex-shrink-0">
                            <div>
                                <p class="text-lg font-semibold mb-1">Kopi Hitam x1</p>
                                <p class="text-base text-gray-600 mb-2">Rp.3000</p>
                                <p class="text-lg font-bold text-gray-800">Total Rp.3.000</p>
                            </div>
                        </div>
                        <div class="p-4 border-t border-gray-200 font-semibold text-xl">
                            <p>Bapa Yana</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-md flex flex-col">
                        <div class="p-4 border-b border-gray-200 font-semibold text-xl">
                            <p>Jum'at, 8 Agustus 2025</p>
                            <p>10.30 WIB</p>
                        </div>
                        <div class="p-6 flex gap-6 flex-grow">
                            <img src="https://placehold.co/100x100/60a5fa/FFFFFF?text=Produk" alt="Gambar Produk"
                                class="w-24 h-24 object-cover rounded-md flex-shrink-0">
                            <div>
                                <p class="text-lg font-semibold mb-1">Teh Manis x2</p>
                                <p class="text-base text-gray-600 mb-2">Rp.4000</p>
                                <p class="text-lg font-bold text-gray-800">Total Rp.8.000</p>
                            </div>
                        </div>
                        <div class="p-4 border-t border-gray-200 font-semibold text-xl">
                            <p>Bapa Yunus</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-md flex flex-col">
                        <div class="p-4 border-b border-gray-200 font-semibold text-xl">
                            <p>Kamis, 7 Agustus 2025</p>
                            <p>19.00 WIB</p>
                        </div>
                        <div class="p-6 flex gap-6 flex-grow">
                            <img src="https://placehold.co/100x100/facc15/FFFFFF?text=Produk" alt="Gambar Produk"
                                class="w-24 h-24 object-cover rounded-md flex-shrink-0">
                            <div>
                                <p class="text-lg font-semibold mb-1">Nasi Goreng x1</p>
                                <p class="text-base text-gray-600 mb-2">Rp.12000</p>
                                <p class="text-lg font-bold text-gray-800">Total Rp.12.000</p>
                            </div>
                        </div>
                        <div class="p-4 border-t border-gray-200 font-semibold text-xl">
                            <p>Bapa Jajang</p>
                        </div>
                    </div> --}}

                </div>
            </div>
        </section>
    </main>

    <footer class="bg-green-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold text-green-400 mb-4">Desa Bantengputih</h3>
                    <p class="text-gray-300 mb-4">
                        Desa Bantengputih adalah desa yang terletak di Kecamatan Karanggeneng, Kabupaten Lamongan,
                        Provinsi Jawa Timur. Desa ini memiliki visi untuk menjadi desa yang maju, mandiri, dan sejahtera
                        untuk seluruh warga.
                    </p>
                    <div class="flex space-x-4">
                        <a href="https://wa.me/6281331931077" target="_blank"
                            class="text-gray-300 hover:text-green-400 transition-colors duration-200">
                            <i class="fab fa-whatsapp text-2xl"></i>
                        </a>
                        <a href="https://facebook.com/#" target="_blank"
                            class="text-gray-300 hover:text-green-400 transition-colors duration-200">
                            <i class="fab fa-facebook text-2xl"></i>
                        </a>
                        <a href="mailto:admin@bantengputihlamongan.com"
                            class="text-gray-300 hover:text-green-400 transition-colors duration-200">
                            <i class="fas fa-envelope text-2xl"></i>
                        </a>
                    </div>
                </div>
                <div>
                    <h4 class="text-lg font-semibold text-green-400 mb-4">Menu Utama</h4>
                    <ul class="space-y-2">
                        <li><a href="dashboard.html"
                                class="text-gray-300 hover:text-green-400 transition-colors duration-200">Beranda</a>
                        </li>
                        <li><a href="profil.html"
                                class="text-gray-300 hover:text-green-400 transition-colors duration-200">Profil</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold text-green-400 mb-4">Layanan</h4>
                    <ul class="space-y-2">
                        <li><a href="tabungan.html"
                                class="text-gray-300 hover:text-green-400 transition-colors duration-200">Tabungan</a>
                        </li>
                        <li><a href="produk.html"
                                class="text-gray-300 hover:text-green-400 transition-colors duration-200">Produk</a>
                        </li>
                        <li><a href="simpanan.html"
                                class="text-gray-300 hover:text-green-400 transition-colors duration-200">Simpanan</a>
                        </li>
                        <li><a href="transaksi.html"
                                class="text-gray-300 hover:text-green-400 transition-colors duration-200">Transaksi</a>
                        </li>
                        <li><a href="shu.html"
                                class="text-gray-300 hover:text-green-400 transition-colors duration-200">SHU</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold text-green-400 mb-4">Kontak</h4>
                    <div class="space-y-3 text-gray-300">
                        <p class="flex items-start space-x-2">
                            <i class="fas fa-map-marker-alt mt-1"></i>
                            <span>Desa Bantengputih, Kecamatan Karanggeneng, Kabupaten Lamongan, Provinsi Jawa
                                Timur</span>
                        </p>
                        <p class="flex items-center space-x-2">
                            <i class="fas fa-phone"></i>
                            <span>+62 813 3193 1077</span>
                        </p>
                        <p class="flex items-center space-x-2">
                            <i class="fas fa-envelope"></i>
                            <span>admin@bantengputihlamongan.com</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="border-t border-green-700 mt-8 pt-8 text-center text-gray-300">
                <p>© 2025 Desa Bantengputih. Semua hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>

    <script>
        feather.replace();

        const navbarNav = document.querySelector('#navbarNav');
        const hamburgerMenu = document.querySelector('#hamburger-menu');

        hamburgerMenu.onclick = (e) => {
            navbarNav.classList.toggle('-right-full');
            navbarNav.classList.toggle('right-0');
            e.preventDefault();
        };

        const hamburger = document.querySelector('#hamburger-menu');
        document.addEventListener('click', function(e) {
            if (!hamburger.contains(e.target) && !navbarNav.contains(e.target)) {
                navbarNav.classList.remove('right-0');
                navbarNav.classList.add('-right-full');
            }
        });
    </script>
</body>

</html>
