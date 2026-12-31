<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_event',
        'poster',
        'deskripsi',
        'tanggal',
        'tempat',
        'kuota',
        'peserta_terdaftar'
    ];
}
