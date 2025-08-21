<?php

namespace App\Http\Controllers;

use App\Models\ShuDistribution;
use App\Models\ShuPeriod;
use App\Models\Simpanan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SHUController extends Controller
{
    /**
     * Menampilkan halaman utama manajemen SHU dengan daftar periode.
     */
    public function index()
    {
        $periods = ShuPeriod::orderBy('periode', 'desc')->get();
        return view('SHU.list-shu', compact('periods'));
    }

    /**
     * Menyimpan periode SHU baru dan memicu kalkulasi otomatis.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'periode' => 'required|digits:4|integer|min:2020|unique:shu_periods,periode',
            'total_shu' => 'required|numeric|min:0',
            'persen_jasa_modal' => 'required|numeric|min:0|max:100',
            'persen_jasa_usaha' => 'required|numeric|min:0|max:100',
        ]);

        if (($validated['persen_jasa_modal'] + $validated['persen_jasa_usaha']) > 100) {
            return back()->with('error', 'Total persentase Jasa Modal dan Jasa Usaha tidak boleh melebihi 100%.');
        }

        DB::beginTransaction();
        try {
            $totalSimpananKoperasi = Simpanan::sum(DB::raw('total_pokok + total_wajib'));
            
            $totalPenjualanKoperasi = 100000000; 

            if ($totalSimpananKoperasi <= 0) {
                return back()->with('error', 'Total simpanan koperasi tidak boleh nol atau minus. Tidak dapat menghitung SHU.');
            }

            $shuPeriod = ShuPeriod::create([
                'periode' => $validated['periode'],
                'total_shu' => $validated['total_shu'],
                'persen_jasa_modal' => $validated['persen_jasa_modal'],
                'persen_jasa_usaha' => $validated['persen_jasa_usaha'],
                'total_simpanan_koperasi' => $totalSimpananKoperasi,
                'total_penjualan_koperasi' => $totalPenjualanKoperasi,
            ]);

            $this->calculateAndDistributeSHU($shuPeriod);

            DB::commit();
            return back()->with('success', 'Periode SHU berhasil dibuat dan dihitung.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal membuat periode SHU: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memproses SHU: ' . $e->getMessage());
        }
    }
    
    /**
     * Menampilkan halaman detail distribusi SHU untuk periode tertentu.
     */
    public function show(ShuPeriod $period)
    {
        $distributions = ShuDistribution::with('user')
            ->where('shu_period_id', $period->id)
            ->get();
        return view('SHU.detail-shu', compact('period', 'distributions'));
    }

    /**
     * Logika utama untuk menghitung dan menyimpan SHU per anggota.
     */
    private function calculateAndDistributeSHU(ShuPeriod $period)
    {
        $anggota = User::where('role', 'anggota')->with('simpanan')->get();
        
        $alokasiJasaModal = $period->total_shu * ($period->persen_jasa_modal / 100);
        $alokasiJasaUsaha = $period->total_shu * ($period->persen_jasa_usaha / 100);

        foreach ($anggota as $member) {
            $totalSimpananAnggota = $member->simpanan ? ($member->simpanan->total_pokok + $member->simpanan->total_wajib) : 0;
            
            $totalBelanjaAnggota = rand(500000, 2000000);

            $shuJasaModal = ($period->total_simpanan_koperasi > 0) 
                ? ($totalSimpananAnggota / $period->total_simpanan_koperasi) * $alokasiJasaModal 
                : 0;

            $shuJasaUsaha = ($period->total_penjualan_koperasi > 0)
                ? ($totalBelanjaAnggota / $period->total_penjualan_koperasi) * $alokasiJasaUsaha
                : 0;

            ShuDistribution::create([
                'shu_period_id' => $period->id,
                'id_user' => $member->id_user,
                'total_simpanan_anggota' => $totalSimpananAnggota,
                'total_belanja_anggota' => $totalBelanjaAnggota,
                'shu_jasa_modal' => $shuJasaModal,
                'shu_jasa_usaha' => $shuJasaUsaha,
            ]);
        }
    }
}
