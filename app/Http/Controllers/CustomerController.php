<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    // Dashboard customer
    public function index()
    {
        $user = Auth::user();
        $pesanans = Pesanan::where('user_id', $user->id)
            ->with('detailPesanan')
            ->latest()
            ->take(5)
            ->get();
        
        $totalOrder = Pesanan::where('user_id', $user->id)->count();
        $totalSpent = Pesanan::where('user_id', $user->id)->sum('total_harga');
        
        return view('customer.dashboard', compact('pesanans', 'totalOrder', 'totalSpent'));
    }

    // Form pemesanan
    public function create()
    {
        $layanans = Layanan::all();
        return view('customer.pesan', compact('layanans'));
    }

    // Simpan pesanan
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'layanan_id' => 'required|exists:layanans,id',
            'ukuran' => 'required|string|max:255',
            'custom_ukuran_text' => 'nullable|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'catatan' => 'nullable|string|max:1000',
            'file_upload' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx,cdr,ai,psd|max:20480',
        ], [
            'file_upload.mimes' => 'Format file tidak didukung. Gunakan: JPG, PNG, PDF, DOC, CDR, AI, PSD',
            'file_upload.max' => 'Ukuran file maksimal 20MB',
        ]);

        // Upload file
        $file = $request->file('file_upload');
        $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $filePath = $file->storeAs('public/orders', $fileName);

        // Get layanan
        $layanan = Layanan::find($request->layanan_id);

        // Mapping ukuran ke harga
        $hargaPerUnit = $this->getHargaUkuran($layanan->nama_layanan, $request->ukuran);

        // Gunakan ukuran custom jika ada
        $ukuranFinal = $request->ukuran;
        if ($request->custom_ukuran_text) {
            $ukuranFinal = $request->custom_ukuran_text;
        }

        // Hitung total
        $subtotal = $hargaPerUnit * $request->jumlah;

        // Buat pesanan
        $pesanan = Pesanan::create([
            'user_id' => Auth::id(),
            'kode_unik' => Pesanan::generateKodeUnik(),
            'total_harga' => $subtotal,
            'status' => 'pending',
            'tanggal_pesanan' => now(),
        ]);

        // Simpan detail pesanan
        DetailPesanan::create([
            'pesanan_id' => $pesanan->id,
            'layanan_id' => $layanan->id,
            'ukuran' => $ukuranFinal,
            'jumlah' => $request->jumlah,
            'file_upload' => $fileName,
            'catatan' => $request->catatan,
            'harga_satuan' => $hargaPerUnit,
            'subtotal' => $subtotal,
        ]);

        return redirect()->route('customer.orders')
            ->with('success', 'Pesanan berhasil dibuat! Kode: ' . $pesanan->kode_unik);
    }

    // List pesanan customer
    public function myOrders()
    {
        $pesanans = Pesanan::where('user_id', Auth::id())
            ->with('detailPesanan.layanan')
            ->latest()
            ->paginate(10);
        
        return view('customer.orders', compact('pesanans'));
    }

    // Helper function untuk mendapatkan harga berdasarkan ukuran
    private function getHargaUkuran($namaLayanan, $ukuran)
    {
        $namaLayanan = strtolower($namaLayanan);
        
        // Mapping harga berdasarkan layanan dan ukuran
        $pricing = [
            'dokumen' => [
                'A4' => 500,
                'F4' => 600,
                'Letter' => 500,
                'A3' => 1000,
                'A5' => 400,
            ],
            'banner' => [
                '1x1' => 25000,
                '1x2' => 50000,
                '1x3' => 75000,
                '2x1' => 50000,
                '2x2' => 100000,
                '2x3' => 150000,
                '3x1' => 75000,
                '3x2' => 150000,
                '3x3' => 225000,
            ],
            'kaos' => [
                'S' => 75000,
                'M' => 75000,
                'L' => 75000,
                'XL' => 75000,
                'XXL' => 85000,
                'XXXL' => 95000,
            ],
            'kartu nama' => [
                'Standar' => 50000,
                'Premium' => 75000,
                'Luxury' => 100000,
            ],
            'brosur' => [
                'A5' => 1500,
                'A4' => 2500,
                'DL' => 1200,
            ],
            'poster' => [
                'A3' => 15000,
                'A2' => 30000,
                'A1' => 60000,
            ],
        ];

        // Cari kategori layanan
        foreach ($pricing as $key => $prices) {
            if (strpos($namaLayanan, $key) !== false) {
                return $prices[$ukuran] ?? 10000; // Default 10000 jika ukuran tidak ditemukan
            }
        }

        // Default harga jika layanan tidak cocok
        return 10000;
    }
}