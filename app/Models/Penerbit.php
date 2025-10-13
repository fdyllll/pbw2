<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penerbit extends Model
{
    use HasFactory;

    protected $table = 'penerbits';
    protected $fillable = ['nama','alamat','website'];

    public function bukus()
    {
        return $this->hasMany(Buku::class, 'penerbit_id');
    }
}
