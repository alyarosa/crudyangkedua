<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    // Tambahkan field yang boleh diisi secara massal
    protected $fillable = [
        'nama_menu',
        'foto',
        'harga',
        // tambahkan kolom lain sesuai tabel kamu
    ];
}