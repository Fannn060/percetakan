<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_layanan',
        'satuan',
        'harga_per_unit',
        'keterangan',
    ];

    protected $casts = [
        'harga_per_unit' => 'decimal:2',
    ];

    // Relationships
    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class);
    }
}