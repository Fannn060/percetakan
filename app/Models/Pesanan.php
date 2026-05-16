<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kode_unik',
        'total_harga',
        'status',
        'tanggal_pesanan',
    ];

    protected $casts = [
        'total_harga' => 'decimal:2',
        'tanggal_pesanan' => 'date',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Helper untuk generate kode unik
    public static function generateKodeUnik()
    {
        return 'ORD-' . date('Ymd') . '-' . str_pad(self::count() + 1, 4, '0', STR_PAD_LEFT);
    }
}