<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\User;
use App\Models\Product;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['user', 'detailTransaksis.produk'])->latest('no_transaksi')->get();
        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $users = User::all();
        $Product = Product::all();
        return view('transaksi.create', compact('users', 'Product'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id_user',
            'produk' => 'required|array|min:1',
            'produk.*.id_product' => 'required|exists:products,id_product',
            'produk.*.jumlah' => 'required|integer|min:1',
            'produk.*.harga' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $totalHarga = 0;
            foreach ($request->produk as $item) {
                $totalHarga += $item['jumlah'] * $item['harga'];
            }

            $transaksi = Transaksi::create([
                'id_user' => $request->id_user,
                'total_harga' => $totalHarga,
                'tanggal_transaksi' => now(), 
            ]);

            foreach ($request->produk as $item) {
                DetailTransaksi::create([
                    'no_transaksi' => $transaksi->no_transaksi,
                    'id_product'   => $item['id_product'],
                    'jumlah'       => $item['jumlah'],
                    'harga_satuan' => $item['harga'],
                    'subtotal'     => $item['jumlah'] * $item['harga'],
                ]);

                $product = Product::find($item['id_product']);
                if ($product) {
                    $product->stock -= $item['jumlah'];
                    $product->save();
                }
            }

            DB::commit();
            return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saat menyimpan transaksi: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan transaksi. Silakan coba lagi.');
        }
    }

    public function edit(Transaksi $transaksi)
    {
        $users = User::all();
        $produks = Product::all();
        $transaksi->load('detailTransaksis.produk');
        return view('transaksi.edit', compact('transaksi', 'users', 'produks'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id_user',
            'produk' => 'required|array|min:1',
            'produk.*.id_product' => 'required|exists:products,id_product',
            'produk.*.jumlah' => 'required|integer|min:1',
            'produk.*.harga' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            foreach($transaksi->detailTransaksis as $detail) {
                $product = Product::find($detail->id_product);
                if ($product) {
                    $product->stock += $detail->jumlah;
                    $product->save();
                }
            }

            $transaksi->detailTransaksis()->delete();

            $totalHarga = 0;
            foreach ($request->produk as $item) {
                $totalHarga += $item['jumlah'] * $item['harga'];
            }

            $transaksi->update([
                'id_user' => $request->id_user,
                'total_harga' => $totalHarga,
            ]);

            foreach ($request->produk as $item) {
                $transaksi->detailTransaksis()->create([
                    'id_product' => $item['id_product'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga'],
                    'subtotal'     => $item['jumlah'] * $item['harga'],
                ]);

                $product = Product::find($item['id_product']);
                if ($product) {
                    $product->stock -= $item['jumlah'];
                    $product->save();
                }
            }

            DB::commit();
            return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saat update transaksi: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui transaksi.');
        }
    }

    public function destroy(Transaksi $transaksi)
    {
        try {
            DB::transaction(function () use ($transaksi) {
                foreach($transaksi->detailTransaksis as $detail) {
                    $product = Product::find($detail->id_product);
                    if ($product) {
                        $product->stock += $detail->jumlah;
                        $product->save();
                    }
                }

                $transaksi->detailTransaksis()->delete();
                $transaksi->delete();
            });

            return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Error saat menghapus transaksi: ' . $e->getMessage());
            return redirect()->route('transaksi.index')->with('error', 'Gagal menghapus transaksi.');
        }
    }
}
