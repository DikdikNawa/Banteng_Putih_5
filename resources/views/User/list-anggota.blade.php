<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota</title>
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

<body class="font-poppins bg-gray-100 text-gray-800 flex flex-col min-h-screen">

    <header>
        @include('Layout.menuw')
    </header>

    <main class="flex-grow pt-16">

        <div class="relative bg-[#49A84E] pt-12 pb-20 text-center">
            <h1 class="text-white text-4xl font-extrabold z-10">
                DAFTAR ANGGOTA
            </h1>
            <div class="mt-8">
                <input type="text" placeholder="Cari anggota..."
                    class="w-full max-w-md px-4 py-3 rounded-md shadow-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#49A84E]" />
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-20 mb-10">

            <div class="mb-6">
                <a class="bg-[#49A84E] hover:bg-green-700 text-white text-lg font-bold py-2 px-5 rounded-md shadow-md inline-block"
                    href="/tambah-anggota">
                    + Tambah Anggota
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">

                @forelse ($anggota as $item)
                    <a href="{{ route('anggota.show', ['id' => $item->id_user]) }}"
                        class="bg-white rounded-xl shadow-lg flex flex-col items-center justify-between p-5 group
                               transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">

                        <div class="flex-grow flex items-center justify-center py-4">
                            <img src="{{ $item->foto ? asset('storage/' . $item->foto) : asset('icon/akun.png') }}"
                                alt="Foto Profil {{ $item->nama }}"
                                class="w-32 h-32 rounded-full object-cover border-4 border-gray-200" />
                        </div>

                        <p class="font-bold text-base text-[#15532E] text-center mb-4">{{ $item->nama }}</p>

                        <div class="bg-[#49A84E] w-full h-11 gap-2 rounded-md flex items-center justify-center">
                            <img src="/icon/eyes.png" alt="Lihat Detail" class="w-6 h-6">
                            <span class="text-white font-extrabold text-lg">Lihat Detail</span>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-10 text-gray-500 col-span-full">
                        <p>Tidak ada data anggota yang tersedia.</p>
                    </div>
                @endforelse

            </div>

        </div>
    </main>

    <footer>
        @include('Layout.footer')
    </footer>

    <script>
        // ... script notifikasi Anda ...
    </script>
</body>

</html>
