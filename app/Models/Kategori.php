<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    use HasFactory;
    protected $table = 'table_kategori';

    protected $fillable = [
        'nama_kategori',
    ];
    public function artikel(): HasMany
    {
        return $this->hasMany(Artikel::class, 'kategori_id');
    }
}
