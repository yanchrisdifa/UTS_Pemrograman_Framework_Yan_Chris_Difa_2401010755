<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuestConfirmation extends Model
{
    protected $fillable = [
        'nama',
        'alamat',
        'jenis_kelamin',
        'konfirmasi_kehadiran',
    ];
}
