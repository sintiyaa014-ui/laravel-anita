<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Menentukan tabel yang digunakan
    protected $table = 'products';

    // Kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'name',
        'price',
        'stock',
    ];
}