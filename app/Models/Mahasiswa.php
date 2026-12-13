<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    // Menentukan nama tabel secara eksplisit jika bentuk jamaknya tidak otomatis
    protected $table = 'mahasiswas'; 
}