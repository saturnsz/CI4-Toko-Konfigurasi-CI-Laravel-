<?php

namespace App\Models;

use CodeIgniter\Model;

class KaryawanModel extends Model
{
    protected $table = 'karyawan';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';

    // Kolom yang diizinkan untuk diisi/diubah (sama seperti $fillable di Laravel)
    protected $allowedFields = [
        'nama',
        'tmp_lahir',
        'tgl_lahir',
        'alamat',
        'no_hp',
    ];

    // Otomatis mengisi kolom created_at dan updated_at
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}