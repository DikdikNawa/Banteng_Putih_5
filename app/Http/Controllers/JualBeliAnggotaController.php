<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JualBeliAnggotaController extends Controller
{
    public function index(){
        $transaksis = Transaksi::with('detailTransaksis.produk')
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();
        return view('layoutanggota.jualbeliAnggota.jualbeli-anggota', compact('transaksis'));
    }
}