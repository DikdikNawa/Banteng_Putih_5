<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Admin</title>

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
        <nav class="bg-white shadow-lg fixed top-0 w-full z-50 transition-all duration-300" id="navbar">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <!-- Logo -->
                    <div class="flex items-center space-x-3">
                        <img src="https://bantengputihlamongan.com/storage/village/01JZ3H04BP885GBKSF3Y8D9MBE.png"
                            alt="Logo Desa" class="w-10 h-10 rounded-full"
                            onerror="this.src='https://placehold.co/40x40/4CAF50/FFFFFF?text=LOGO'" />
                        <span class="text-xl font-bold text-green-800">BANTENGPUTIH</span>
                    </div>

                    <!-- Desktop Navigation -->

                    <div class="hidden lg:flex items-center space-x-8">

                        <!-- Layanan Dropdown -->
                        <div class="relative group">
                            <button
                                class="nav-link text-green-800 hover:text-green-600 font-medium transition-colors duration-300 flex items-center space-x-2">
                                <img class="w-10 h-10 rounded-full object-cover ring-2 ring-offset-2 ring-green-500"
                                    src="{{ Auth::user()->foto ? asset('storage/' . Auth::user()->foto) : asset('icon/akun.png') }}"
                                    alt="Foto Profil">


                            </button>

                            {{-- LOGOUT --}}
                            <div
                                class="absolute top-full -left-10 w-50 bg-white shadow-xl rounded-lg border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transform translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                                <a class="flex items-center space-x-3 px-4 py-3 text-green-800 hover:bg-gray-50 hover:text-green-600 transition-colors duration-200"
                                    href="/profil">
                                    <i class="fa-solid fa-user"></i>
                                    <span>Profil</span>
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="flex items-center space-x-3 px-4 py-3 text-red-800 hover:bg-gray-50 hover:text-red-600 transition-colors duration-200">
                                        <i class="fa-solid fa-right-from-bracket"></i>

                                        <span>Logout</span>
                                    </button>
                                </form>

                                {{-- <a
                    class="flex items-center space-x-3 px-4 py-3 text-red-800 hover:bg-gray-50 hover:text-red-600 transition-colors duration-200"
                    href="https://bantengputihlamongan.com/pengaduan"
                  >
                  
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                  </a> --}}
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </nav>
    </header>

    <main class="pt-16">
        <section class="bg-[#4caf50] text-white text-center py-10 px-4">
            <h1 class="text-4xl font-bold tracking-wider">MAIN MENU</h1>
        </section>

        <section class="py-14">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12">

                    <a href="/daftar-anggota"
                        class="bg-white rounded-xl shadow-lg flex flex-col items-center justify-between p-5 group transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                        <div class="flex-grow flex items-center justify-center w-full">
                            <img src="/icon/akun.png" alt="Icon Akun" class="w-32 h-32 object-contain" />
                        </div>
                        <div class="bg-[#49A84E] w-full h-11 rounded-md flex items-center justify-center mt-4">
                            <span class="text-white font-extrabold text-xl">Akun</span>
                        </div>
                    </a>

                    <a href="{{ route('tabungan.index') }}"
                        class="bg-white rounded-xl shadow-lg flex flex-col items-center justify-between p-5 group transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                        <div class="flex-grow flex items-center justify-center w-full">
                            <img src="/icon/tabungan.png" alt="Icon Tabungan" class="w-32 h-32 object-contain" />
                        </div>
                        <div class="bg-[#49A84E] w-full h-11 rounded-md flex items-center justify-center mt-4">
                            <span class="text-white font-extrabold text-xl">Tabungan</span>
                        </div>
                    </a>

                    <a href="/products"
                        class="bg-white rounded-xl shadow-lg flex flex-col items-center justify-between p-5 group transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                        <div class="flex-grow flex items-center justify-center w-full">
                            <img src="/icon/produk.png" alt="Icon Produk" class="w-32 h-32 object-contain" />
                        </div>
                        <div class="bg-[#49A84E] w-full h-11 rounded-md flex items-center justify-center mt-4">
                            <span class="text-white font-extrabold text-xl">Produk</span>
                        </div>
                    </a>

                    <a href="/simpanan"
                        class="bg-white rounded-xl shadow-lg flex flex-col items-center justify-between p-5 group transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                        <div class="flex-grow flex items-center justify-center w-full">
                            <img src="/icon/simpanan.png" alt="Icon Simpanan" class="w-32 h-32 object-contain" />
                        </div>
                        <div class="bg-[#49A84E] w-full h-11 rounded-md flex items-center justify-center mt-4">
                            <span class="text-white font-extrabold text-xl">Simpanan</span>
                        </div>
                    </a>

                    <a href="/transaksi"
                        class="bg-white rounded-xl shadow-lg flex flex-col items-center justify-between p-5 group transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                        <div class="flex-grow flex items-center justify-center w-full">
                            <img src="/icon/jual-beli.png" alt="Icon Jual Beli" class="w-32 h-32 object-contain" />
                        </div>
                        <div class="bg-[#49A84E] w-full h-11 rounded-md flex items-center justify-center mt-4">
                            <span class="text-white font-extrabold text-xl">Jual Beli</span>
                        </div>
                    </a>

                    <a href="/shu"
                        class="bg-white rounded-xl shadow-lg flex flex-col items-center justify-between p-5 group transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                        <div class="flex-grow flex items-center justify-center w-full">
                            <img src="/icon/SHU.png" alt="Icon SHU" class="w-32 h-32 object-contain" />
                        </div>
                        <div class="bg-[#49A84E] w-full h-11 rounded-md flex items-center justify-center mt-4">
                            <span class="text-white font-extrabold text-xl">SHU</span>
                        </div>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-green-800 text-white text-center py-4 mt-10">
        <p class="font-semibold">KOPERASI BANTENG PUTIH</p>
    </footer>
</body>

</html>
