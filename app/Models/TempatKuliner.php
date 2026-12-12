<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempatKuliner extends Model
{
    protected $table = 'tempat_kuliner';
    protected $primaryKey = 'id_tempat';

    protected $fillable = [
        'gambar', 'nama_tempat', 'alamat', 'jenis_makanan', 'jam_operasional', 'deskripsi',
    ];

    // Route model binding memakai id_tempat
    public function getRouteKeyName(): string
    {
        return 'id_tempat';
    }

    // URL gambar (fallback ke placeholder bila file hilang)
    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar && file_exists(public_path($this->gambar))) {
            return asset($this->gambar);
        }
        return asset('images/placeholder.svg');
    }
}
