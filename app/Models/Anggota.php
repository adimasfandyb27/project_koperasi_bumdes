<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggotas';

    protected $fillable = [
        'nama',
        'foto',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'no_hp',
        'jenis_kelamin',
        'alamat',
        'status',
    ];
}
