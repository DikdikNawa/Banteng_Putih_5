<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Transaksi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
    @include('Layout.menu')
    <div class="pt-24">
        <div class="w-full max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

            <header class="mb-8">
                <h1 class="text-3xl font-bold tracking-tight text-gray-900">Form Input Transaksi</h1>
                <p class="text-gray-600 mt-1">Tambahkan transaksi pembelian beserta detail produk.</p>
            </header>

            <main>
                <div class="bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl p-6">
                    <form action="{{ route('transaksi.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Pilih Pembeli -->
                        <div>
                            <label for="id_user" class="block text-sm font-medium text-gray-700 mb-1">Pembeli</label>
                            <select name="id_user" id="id_user"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id_user }}">{{ $user->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Detail Produk -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Detail Produk</h3>
                            <div class="overflow-x-auto">
                                <table id="produkTable"
                                    class="min-w-full border border-gray-200 divide-y divide-gray-200 text-sm">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-2 text-left font-medium text-gray-500">Produk</th>
                                            <th class="px-4 py-2 text-center font-medium text-gray-500">Jumlah</th>
                                            <th class="px-4 py-2 text-center font-medium text-gray-500">Harga Satuan
                                            </th>
                                            <th class="px-4 py-2 text-center font-medium text-gray-500">Subtotal</th>
                                            <th class="px-4 py-2 text-center font-medium text-gray-500">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        <!-- Baris Template -->
                                    </tbody>
                                </table>
                            </div>
                            <button type="button" id="addRowBtn"
                                class="mt-3 bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition text-sm">
                                + Tambah Produk
                            </button>
                        </div>

                        <!-- Total -->
                        <div class="flex justify-end pt-4 border-t">
                            <h3 class="text-xl font-semibold">Total: Rp <span id="totalHarga"
                                    class="text-green-600">0</span></h3>
                        </div>

                        <!-- Submit -->
                        <div class="flex justify-end gap-3">
                            <a href="{{ route('transaksi.index') }}"
                                class="bg-gray-200 px-4 py-2 rounded-md hover:bg-gray-300 text-sm font-medium">Batal</a>
                            <button type="submit"
                                class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-sm font-medium">
                                Simpan Transaksi
                            </button>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let rowIndex = 0;
            const addRowBtn = document.getElementById("addRowBtn");
            const produkTableBody = document.querySelector("#produkTable tbody");

            const produkOptions = `
                @foreach ($Product as $p)
                    <option value="{{ $p->id_product }}" data-harga="{{ $p->price }}">{{ $p->name }} (Stok: {{ $p->stock }})</option>
                @endforeach
            `;

            function addRow() {
                const newRowHTML = `
                    <tr>
                        <td class="px-4 py-2">
                            <select name="produk[${rowIndex}][id_product]" required class="produk-select w-full border-gray-300 rounded-md shadow-sm px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Pilih Produk</option>
                                ${produkOptions}
                            </select>
                        </td>
                        <td class="px-4 py-2 text-center">
                            <input type="number" name="produk[${rowIndex}][jumlah]" min="1" value="1" required class="jumlah-input w-24 border-gray-300 rounded-md text-center shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </td>
                        <td class="px-4 py-2 text-center">
                            <input type="number" name="produk[${rowIndex}][harga]" min="0" readonly class="harga-input w-32 bg-gray-100 border-gray-300 rounded-md text-center shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </td>
                        <td class="px-4 py-2 text-center subtotal font-medium">0</td>
                        <td class="px-4 py-2 text-center">
                            <button type="button" class="remove-row-btn bg-red-500 text-white px-3 py-1 rounded-md text-xs hover:bg-red-600 transition">Hapus</button>
                        </td>
                    </tr>
                `;
                produkTableBody.insertAdjacentHTML('beforeend', newRowHTML);
                rowIndex++;
            }

            function hitungTotal() {
                let total = 0;
                produkTableBody.querySelectorAll("tr").forEach(tr => {
                    const jumlah = parseFloat(tr.querySelector(".jumlah-input").value) || 0;
                    const harga = parseFloat(tr.querySelector(".harga-input").value) || 0;
                    const subtotal = jumlah * harga;
                    tr.querySelector(".subtotal").textContent = subtotal.toLocaleString('id-ID');
                    total += subtotal;
                });
                document.getElementById("totalHarga").textContent = total.toLocaleString('id-ID');
            }

            produkTableBody.addEventListener('change', function(e) {
                if (e.target.classList.contains('produk-select')) {
                    const selectedOption = e.target.options[e.target.selectedIndex];
                    const harga = selectedOption.getAttribute('data-harga') || 0;
                    const row = e.target.closest('tr');
                    row.querySelector('.harga-input').value = harga;
                    hitungTotal();
                }
            });

            produkTableBody.addEventListener('input', function(e) {
                if (e.target.classList.contains('jumlah-input')) {
                    hitungTotal();
                }
            });

            produkTableBody.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-row-btn')) {
                    e.target.closest('tr').remove();
                    hitungTotal();
                }
            });

            addRowBtn.addEventListener('click', addRow);

            // Tambah satu baris saat halaman dimuat
            addRow();
        });
    </script>
</body>

</html>
