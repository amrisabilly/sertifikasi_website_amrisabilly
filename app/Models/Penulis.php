<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penulis extends Model
{
    use HasFactory;

    protected $table = 'table_penulis';

    protected $fillable = [
        'nama_penulis',
        'foto_penulis',
    ];

    public function artikel(): HasMany
    {
        // Parameter kedua adalah 'foreign_key' di tabel 'artikel'
        return $this->hasMany(Artikel::class, 'penulis_id');
    }
}
