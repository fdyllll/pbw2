<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\factories\HasFactory;

class Category extends Model
{
    use HasFactory;
    protected $guarded  = ['id'];
    public function bukus(){
    return $this->hasMany(Buku::class);
    }
}
