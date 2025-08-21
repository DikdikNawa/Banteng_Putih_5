<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar Produk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">

    @include('Layout.menu')

    <header class="bg-[#49A84E] text-white py-10 mt-20 shadow">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <h1 class="text-4xl font-extrabold mb-2">Daftar Produk</h1>
        </div>
    </header>

    @if (session('success'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: "{{ session('success') }}",
                    confirmButtonColor: '#49A84E'
                });
            });
        </script>
    @endif

    <div class="max-w-6xl mx-auto px-4 mt-6 flex flex-wrap items-center gap-4">
        <a href="{{ route('products.create') }}"
            class="bg-[#49A84E] hover:bg-green-700 text-white font-semibold py-2 px-5 rounded-md shadow transition">
            + Tambah Produk
        </a>
        <a href="{{ route('products.trash') }}"
            class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-5 rounded-md shadow transition">
            Trash Produk
        </a>
    </div>

    <main class="max-w-6xl mx-auto px-4 mt-6 mb-10 flex-grow">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse ($products as $product)
                <div class="bg-white rounded-lg shadow-md p-4 flex flex-col h-full transition hover:shadow-lg">

                    <!-- Gambar Produk -->
                    @if ($product->images->first())
                        <img src="{{ asset('storage/' . $product->images->first()->path) }}" alt="{{ $product->name }}"
                            class="w-full h-44 object-cover rounded mb-3" />
                    @else
                        <div
                            class="w-full h-44 bg-gray-200 flex items-center justify-center rounded mb-3 text-gray-500">
                            Tidak ada gambar
                        </div>
                    @endif

                    <!-- Nama -->
                    <h2 class="text-base sm:text-lg font-bold mb-1">
                        {{ $product->name }}
                    </h2>

                    <!-- Deskripsi dibatasi 3 baris -->
                    <p class="text-gray-600 text-sm mb-3 line-clamp-3">
                        {{ $product->description }}
                    </p>

                    <!-- Harga & stok, selalu di bawah -->
                    <div class="mt-auto">
                        <p class="text-green-700 font-bold">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                        <p class="text-sm text-gray-500">
                            Stok: {{ $product->stock }}
                        </p>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="mt-5 flex justify-center gap-3">
                        <a href="{{ route('products.show', $product->id_product) }}"
                            class="bg-[#49A84E] hover:bg-green-700 text-white px-5 py-2 rounded text-base font-semibold transition">
                            Detail
                        </a>
                        <a href="{{ route('products.edit', $product->id_product) }}"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded text-base font-semibold transition">
                            Edit
                        </a>
                        <form action="{{ route('products.destroy', $product->id_product) }}" method="POST"
                            class="delete-form m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded text-base font-semibold transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-gray-600 col-span-full text-center py-10">
                    Belum ada produk.
                </p>
            @endforelse
        </div>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const deleteForms = document.querySelectorAll(".delete-form");

            deleteForms.forEach(form => {
                form.addEventListener("submit", function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Yakin hapus produk ini?',
                        text: "Produk akan dipindahkan ke trash",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
</body>

</html>
