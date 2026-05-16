<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    // Homepage
    public function index()
    {
        return view('home');
    }

    // Halaman Layanan
    public function layanan()
    {
        $layanans = Layanan::all();
        return view('layanan', compact('layanans'));
    }

    // Halaman Review
    public function review()
    {
        $reviews = Review::where('is_approved', true)
            ->with('user')
            ->latest()
            ->get();
        
        return view('review', compact('reviews'));
    }

    // Simpan Review
    public function storeReview(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|max:1000',
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'komentar' => $request->komentar,
            'is_approved' => false, // Menunggu persetujuan admin
        ]);

        return redirect()->back()->with('success', 'Review berhasil dikirim! Menunggu persetujuan admin.');
    }

    // Halaman Kontak
    public function kontak()
    {
        return view('kontak');
    }
}