<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ImagePath extends Model
{
    use SoftDeletes;

    protected $table = 'image_paths';

    // Custom primary key (not auto-incrementing)
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'id_user',
        'dokumentasi_foto_1',
        'dokumentasi_foto_2',
        'dokumentasi_foto_3',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    protected $appends = [
        'dokumentasi_foto_1_url',
        'dokumentasi_foto_2_url',
        'dokumentasi_foto_3_url',
    ];

    /**
     * Get the user that owns the image path.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    /**
     * Get full URL for dokumentasi_foto_1
     */
    public function getDokumentasiFoto1UrlAttribute()
    {
        return $this->dokumentasi_foto_1
            ? url($this->dokumentasi_foto_1)
            : null;
    }

    /**
     * Get full URL for dokumentasi_foto_2
     */
    public function getDokumentasiFoto2UrlAttribute()
    {
        return $this->dokumentasi_foto_2
            ? url($this->dokumentasi_foto_2)
            : null;
    }

    /**
     * Get full URL for dokumentasi_foto_3
     */
    public function getDokumentasiFoto3UrlAttribute()
    {
        return $this->dokumentasi_foto_3
            ? url($this->dokumentasi_foto_3)
            : null;
    }
}
