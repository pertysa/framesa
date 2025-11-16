<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'deskripsi', // ✅ ubah dari 'description' jadi 'deskripsi'
        'kategori_id',
        'image',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
