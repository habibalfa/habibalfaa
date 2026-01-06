<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = "kategori";

    protected $primaryKey = "id_kategori";

    protected $fillable = ["nama_kategori"];

    protected $guarded = ["id_kategori"];

    public function berita()
    {
        return $this->hasMany(Berita::class, 'id_kategori', 'id_kategori');
    }
}
