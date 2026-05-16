<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Layanan;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // Dashboard admin dengan statistik & grafik
    public function index()
    {
        // Statistik Cards
        $totalPenjualan = Pesanan::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_harga');
        
        $totalPesanan = Pesanan::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        
        $pendingCount = Pesanan::where('status', 'pending')->count();
        $totalCustomer = User::where('role', 'customer')->count();

        // Data untuk Grafik Penjualan per Bulan (6 bulan terakhir)
        $chartPenjualan = [];
        $chartLabels = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i);
            $total = Pesanan::whereYear('created_at', $bulan->year)
                ->whereMonth('created_at', $bulan->month)
                ->sum('total_harga');
            
            $chartPenjualan[] = $total;
            $chartLabels[] = $bulan->format('M Y');
        }

        // Data untuk Pie Chart Status Pesanan
        $statusData = Pesanan::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
        
        $statusLabels = array_keys($statusData);
        $statusValues = array_values($statusData);

        // Top 5 Layanan Terpopuler
        $topLayanan = DB::table('detail_pesanans')
            ->join('layanans', 'detail_pesanans.layanan_id', '=', 'layanans.id')
            ->select('layanans.nama_layanan', DB::raw('SUM(jumlah) as total_terjual'))
            ->groupBy('layanans.id', 'layanans.nama_layanan')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        // 5 Pesanan Terbaru
        $pesananTerbaru = Pesanan::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPenjualan', 'totalPesanan', 'pendingCount', 'totalCustomer',
            'chartPenjualan', 'chartLabels',
            'statusLabels', 'statusValues',
            'topLayanan', 'pesananTerbaru'
        ));
    }

    // Halaman manajemen pesanan
    public function pesanan()
    {
        $pesanans = Pesanan::with('user', 'detailPesanan.layanan')
            ->latest()
            ->paginate(15);
        
        return view('admin.pesanan', compact('pesanans'));
    }

    // Update status pesanan
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai,dibatalkan'
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diubah menjadi ' . ucfirst($request->status));
    }

    // Hapus pesanan
    public function deletePesanan($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        
        // Hapus detail pesanan beserta file upload
        foreach($pesanan->detailPesanan as $detail) {
            if($detail->file_upload && file_exists(public_path('storage/orders/' . $detail->file_upload))) {
                unlink(public_path('storage/orders/' . $detail->file_upload));
            }
        }
        
        // Hapus detail pesanan
        $pesanan->detailPesanan()->delete();
        
        // Hapus pesanan
        $pesanan->delete();

        return redirect()->back()->with('success', 'Pesanan berhasil dihapus!');
    }

    // Halaman manajemen layanan
    public function layanan()
    {
        $layanans = Layanan::latest()->paginate(10);
        return view('admin.layanan', compact('layanans'));
    }

    // Simpan layanan baru
    public function storeLayanan(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'harga_per_unit' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        Layanan::create([
            'nama_layanan' => $request->nama_layanan,
            'satuan' => $request->satuan,
            'harga_per_unit' => $request->harga_per_unit,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->back()->with('success', 'Layanan berhasil ditambahkan!');
    }

    // Update layanan
    public function updateLayanan(Request $request, $id)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'harga_per_unit' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        $layanan = Layanan::findOrFail($id);
        $layanan->update([
            'nama_layanan' => $request->nama_layanan,
            'satuan' => $request->satuan,
            'harga_per_unit' => $request->harga_per_unit,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->back()->with('success', 'Layanan berhasil diupdate!');
    }

    // Hapus layanan
    public function deleteLayanan($id)
    {
        $layanan = Layanan::findOrFail($id);
        $layanan->delete();
        
        return redirect()->back()->with('success', 'Layanan berhasil dihapus!');
    }

    // Halaman manajemen review
    public function reviews()
    {
        $reviews = Review::with('user', 'pesanan')
            ->latest()
            ->paginate(10);
        
        return view('admin.reviews', compact('reviews'));
    }

    // Approve review
    public function approveReview($id)
    {
        $review = Review::findOrFail($id);
        $review->update(['is_approved' => true]);
        
        return redirect()->back()->with('success', 'Review disetujui!');
    }

    // Delete review
    public function deleteReview($id)
    {
        Review::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Review dihapus!');
    }
}