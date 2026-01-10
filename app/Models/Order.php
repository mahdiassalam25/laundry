<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pelanggan',
        'layanan',
        'berat',
        'total_harga',
        'status',
        'process_status',
        'notified_done',
        'notified_pickup',
        'pickup_estimation'
    ];
}
