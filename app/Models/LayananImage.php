<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LayananImage extends Model
{
    protected $table = 'layanan_images';

    protected $fillable = [
        'layanan_id',
        'image_path',
        'original_name',
        'sort_order',
    ];

    /**
     * Relasi balik ke layanan pemilik gambar.
     */
    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'layanan_id', 'layanan_id');
    }

    /**
     * Dapatkan URL publik gambar dari storage disk public.
     */
    public function getUrlAttribute(): string
    {
        return asset('storage/'.$this->image_path);
    }
}
