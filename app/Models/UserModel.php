<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'tb_user';
    protected $primaryKey       = 'id_user';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'nama_lengkap',
        'username',
        'password',
        'role',
        'status_aktif',
        'email',
        'deleted_at'
    ];

    protected $useSoftDeletes = true;
    protected $deletedField   = 'deleted_at';

    protected $useTimestamps = false; // kalau belum pakai created_at
}