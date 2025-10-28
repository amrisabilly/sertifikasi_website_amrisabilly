<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Artikel extends Model
{
    use HasFactory;
    protected $table = 'table_artikel';

    protected $fillable = [
        'judul',
        'slug',
        'ringkasan',
        'content',
        'sampul',
        'penulis_id', // Foreign key
        'kategori_id', // Foreign key
        'status',
        'tags',
        'tanggal_diposting',
    ];

    protected $casts = [
        // Mengubah kolom 'tanggal_diposting' menjadi objek Carbon (objek tanggal/waktu)
        'tanggal_diposting' => 'datetime',
    ];

    public function penulis(): BelongsTo
    {
        // Parameter kedua adalah 'foreign_key' (penulis_id), parameter ketiga adalah 'owner_key' (id di tabel penulis)
        return $this->belongsTo(Penulis::class, 'penulis_id', 'id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id', 'id');
    }
}
