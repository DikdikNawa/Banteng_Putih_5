<?php

namespace App\Http\Controllers;

use App\Models\ShuDistribution;
use App\Models\Tabungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardAnggotaController extends Controller
{
    public function index(){
        $userId = Auth::id();
        $tabungan = Tabungan::where('id_user', $userId)->latest()->get();
        $shu = ShuDistribution::where('id_user', $userId)
            ->with('shuPeriod') 
            ->latest()
            ->get();
        return view('layoutanggota.dashboardAnggota.dashboard-anggota', compact('tabungan','shu'));
    }
}


