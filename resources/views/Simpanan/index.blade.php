<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Simpanan</title>
</head>

<body class="bg-gray-100">
    @include('layout.menu')
    <div class="pt-24 pb-10">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="sm:flex justify-between items-start mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-green-800">Manajemen Simpanan Anggota</h1>
                    <p class="text-gray-500 mt-1">Menampilkan data berdasarkan periode tagihan saat ini.</p>
                </div>
                <!-- Tombol digabung menjadi satu -->
                <button id="btnBukaPengaturan"
                    class="mt-4 sm:mt-0 bg-indigo-600 text-white px-4 py-2 rounded-md shadow-sm hover:bg-indigo-700 text-sm font-medium flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Pengaturan Simpanan
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-4 rounded-lg shadow-sm">
                    <h3 class="text-sm font-medium text-gray-500">Periode Tagihan</h3>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $periodeTagihan }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-sm">
                    <h3 class="text-sm font-medium text-gray-500">Target Simpanan Pokok</h3>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">Rp
                        {{ number_format($targetPokok, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-sm">
                    <h3 class="text-sm font-medium text-gray-500">Target Simpanan Wajib</h3>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">Rp
                        {{ number_format($wajibPerBulan, 0, ',', '.') }}/Bulan</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-sm">
                    <h3 class="text-sm font-medium text-gray-500">Total Tunggakan Wajib</h3>
                    <p class="mt-1 text-2xl font-semibold text-red-600">Rp
                        {{ number_format($totalTagihanWajib, 0, ',', '.') }}</p>
                </div>
            </div>

            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md" role="alert">
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <div class="overflow-x-auto bg-white shadow-lg rounded-lg">
                <table class="min-w-full text-sm">
                    <thead class="bg-green-600 text-white">
                        <tr class="text-left">
                            <th class="p-3">No</th>
                            <th class="p-3">Nama Anggota</th>
                            <th class="p-3 text-center">Simpanan Pokok</th>
                            <th class="p-3 text-center">Simpanan Wajib</th>
                            <th class="p-3 text-center">Simpanan Sukarela</th>
                            <th class="p-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="anggotaTable">
                        @forelse ($simpananData as $data)
                            <tr class="border-b border-gray-200 hover:bg-green-50 transition">
                                <td class="p-3 text-center">{{ $loop->iteration }}</td>
                                <td class="p-3 font-medium text-gray-800">{{ $data->user->nama }}</td>
                                <td
                                    class="p-3 text-center font-semibold {{ $data->status_pokok == 'Lunas' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $data->status_pokok }}
                                    @if ($data->sisa_pokok > 0)
                                        <span class="block text-xs font-normal text-gray-500">(Kurang:
                                            {{ number_format($data->sisa_pokok, 0, ',', '.') }})</span>
                                    @endif
                                </td>
                                <td
                                    class="p-3 text-center font-semibold {{ $data->status_wajib == 'Lunas' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $data->status_wajib }}
                                    @if ($data->tagihan_wajib > 0)
                                        <span class="block text-xs font-normal text-gray-500">(Tagihan:
                                            {{ number_format($data->tagihan_wajib, 0, ',', '.') }})</span>
                                    @endif
                                </td>
                                <td class="p-3 text-center">Rp {{ number_format($data->total_sukarela, 0, ',', '.') }}
                                </td>
                                <td class="p-3 text-center">
                                    <button
                                        class="bg-cyan-500 text-white px-3 py-1 rounded text-xs mr-2 hover:bg-cyan-600 transition btn-bayar"
                                        data-id-user="{{ $data->id_user }}"
                                        data-nama-user="{{ $data->user->nama }}">Bayar</button>
                                    <a href="{{ route('anggota.show', ['id' => $data->id_user]) }}"
                                        class="bg-gray-300 px-3 py-1 rounded text-xs hover:bg-gray-400 transition">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center p-5 text-gray-500">Tidak ada data simpanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Pembayaran -->
    <div id="paymentModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center hidden z-50">
        <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-md">
            <h2 class="text-xl font-bold mb-2">Form Pembayaran Gabungan</h2>
            <p class="mb-4 text-gray-600">untuk: <strong id="namaUserModal"></strong></p>
            <form id="paymentForm" action="{{ route('simpanan.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id_user" id="idUserModal">
                <div class="space-y-4">
                    <div>
                        <label for="jumlah_pokok" class="block text-sm font-medium text-gray-700">Bayar Simpanan
                            Pokok</label>
                        <input type="number" name="jumlah_pokok" id="jumlah_pokok"
                            class="w-full border-gray-300 rounded-md mt-1 shadow-sm" placeholder="0" />
                        <p id="info_pokok" class="mt-1 text-xs text-gray-500">Sisa tagihan: Rp 0</p>
                    </div>
                    <div>
                        <label for="jumlah_wajib" class="block text-sm font-medium text-gray-700">Bayar Simpanan
                            Wajib</label>
                        <input type="number" name="jumlah_wajib" id="jumlah_wajib"
                            class="w-full border-gray-300 rounded-md mt-1 shadow-sm" placeholder="0" />
                        <p id="info_wajib" class="mt-1 text-xs text-gray-500">Total tagihan: Rp 0</p>
                    </div>
                    <div>
                        <label for="jumlah_sukarela" class="block text-sm font-medium text-gray-700">Tambah Simpanan
                            Sukarela (Opsional)</label>
                        <input type="number" name="jumlah_sukarela" id="jumlah_sukarela"
                            class="w-full border-gray-300 rounded-md mt-1 shadow-sm" placeholder="0" />
                        <p class="mt-1 text-xs text-gray-500">Masukkan jumlah simpanan sukarela.</p>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" id="cancelBtn"
                        class="bg-gray-200 px-4 py-2 rounded-md hover:bg-gray-300 text-sm font-medium">Batal</button>
                    <button type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-sm font-medium">Konfirmasi
                        Bayar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Pengaturan (Target & Periode) -->
    <div id="pengaturanModal"
        class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center hidden z-50">
        <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-md">
            <h2 class="text-xl font-bold mb-4">Pengaturan Simpanan & Periode</h2>
            <p class="text-sm text-gray-500 mb-4">Perhatian: Pengaturan ini hanya dapat diubah pada tanggal 1-5 setiap
                bulannya untuk menjaga konsistensi data.</p>
            <form id="pengaturanForm" action="{{ route('simpanan.target') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label for="target_pokok" class="block text-sm font-medium text-gray-700">Target Simpanan
                            Pokok</label>
                        <input type="number" name="target_pokok" id="target_pokok"
                            class="w-full border-gray-300 rounded-md mt-1 shadow-sm" value="{{ $targetPokok }}"
                            required>
                    </div>
                    <div>
                        <label for="wajib_per_bulan" class="block text-sm font-medium text-gray-700">Simpanan Wajib
                            per Bulan</label>
                        <input type="number" name="wajib_per_bulan" id="wajib_per_bulan"
                            class="w-full border-gray-300 rounded-md mt-1 shadow-sm" value="{{ $wajibPerBulan }}"
                            required>
                    </div>
                    <div>
                        <label for="periode" class="block text-sm font-medium text-gray-700">Periode
                            Penagihan</label>
                        <input type="month" name="periode" id="periode"
                            class="w-full border-gray-300 rounded-md mt-1 shadow-sm" required>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" id="cancelPengaturanBtn"
                        class="bg-gray-200 px-4 py-2 rounded-md hover:bg-gray-300 text-sm font-medium">Batal</button>
                    <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">Simpan
                        Pengaturan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const paymentModal = document.getElementById("paymentModal");
        const pengaturanModal = document.getElementById("pengaturanModal");
        const cancelBtn = document.getElementById("cancelBtn");
        const cancelPengaturanBtn = document.getElementById("cancelPengaturanBtn");
        const bayarButtons = document.querySelectorAll(".btn-bayar");
        const btnBukaPengaturan = document.getElementById("btnBukaPengaturan");

        // Payment Modal Fields
        const namaUserModal = document.getElementById("namaUserModal");
        const idUserModal = document.getElementById("idUserModal");
        const jumlahPokokInput = document.getElementById("jumlah_pokok");
        const jumlahWajibInput = document.getElementById("jumlah_wajib");
        const infoPokok = document.getElementById("info_pokok");
        const infoWajib = document.getElementById("info_wajib");

        async function updateModalInfo(idUser) {
            infoPokok.textContent = 'Memuat...';
            infoWajib.textContent = 'Memuat...';
            jumlahPokokInput.value = '';
            jumlahWajibInput.value = '';
            jumlahPokokInput.readOnly = true;
            jumlahWajibInput.readOnly = true;

            try {
                const response = await fetch(`/simpanan/info/${idUser}`);
                if (!response.ok) throw new Error('Gagal memuat data');
                const data = await response.json();

                if (data.sisa_pokok > 0) {
                    infoPokok.textContent = `Sisa tagihan: Rp ${data.sisa_pokok.toLocaleString('id-ID')}`;
                    jumlahPokokInput.placeholder = `Maks. ${data.sisa_pokok.toLocaleString('id-ID')}`;
                    jumlahPokokInput.max = data.sisa_pokok;
                    jumlahPokokInput.readOnly = false;
                } else {
                    infoPokok.innerHTML = `<span class="text-green-600 font-semibold">LUNAS</span>`;
                }

                if (data.tagihan_wajib > 0) {
                    infoWajib.textContent = `Total tagihan: Rp ${data.tagihan_wajib.toLocaleString('id-ID')}`;
                    jumlahWajibInput.placeholder = `Maks. ${data.tagihan_wajib.toLocaleString('id-ID')}`;
                    jumlahWajibInput.max = data.tagihan_wajib;
                    jumlahWajibInput.readOnly = false;
                } else {
                    infoWajib.innerHTML = `<span class="text-green-600 font-semibold">LUNAS</span>`;
                }
            } catch (error) {
                infoPokok.innerHTML = `<span class="text-red-600">${error.message}</span>`;
                infoWajib.innerHTML = `<span class="text-red-600">${error.message}</span>`;
            }
        }
        bayarButtons.forEach(btn => {
            btn.addEventListener("click", () => {
                const idUser = btn.dataset.idUser;
                const namaUser = btn.dataset.namaUser;
                namaUserModal.textContent = namaUser;
                idUserModal.value = idUser;
                updateModalInfo(idUser);
                paymentModal.classList.remove("hidden");
            });
        });

        // Pengaturan Modal
        btnBukaPengaturan.addEventListener('click', () => {
            const today = new Date();
            const month = (today.getMonth() + 1).toString().padStart(2, '0');
            const year = today.getFullYear();
            document.getElementById('periode').value = `${year}-${month}`;
            pengaturanModal.classList.remove('hidden');
        });

        function closeModal(modal) {
            modal.classList.add("hidden");
        }
        cancelBtn.addEventListener("click", () => closeModal(paymentModal));
        cancelPengaturanBtn.addEventListener("click", () => closeModal(pengaturanModal));
        paymentModal.addEventListener("click", (e) => {
            if (e.target === paymentModal) closeModal(paymentModal);
        });
        pengaturanModal.addEventListener("click", (e) => {
            if (e.target === pengaturanModal) closeModal(pengaturanModal);
        });

        // Search Function
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            document.querySelectorAll('#anggotaTable tr').forEach(row => {
                const name = row.cells[1].textContent.toLowerCase();
                row.style.display = name.includes(filter) ? '' : 'none';
            });
        });
    </script>
</body>

</html>
