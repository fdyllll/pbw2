<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    /** @use HasFactory<\Database\Factories\BukuFactory> */
    use HasFactory;

    protected $guarded  = ['id'];

    public function category(){
        return $this->belongsTo(Category::class);
    }

    // di dalam class Buku
public function penulis()
{
    return $this->belongsTo(\App\Models\Penulis::class, 'penulis_id');
}

public function penerbit()
{
    return $this->belongsTo(\App\Models\Penerbit::class, 'penerbit_id');
}

}
