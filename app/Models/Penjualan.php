<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';

    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'code',
        'category',
        'price',
        'stock_count'
    ];
}