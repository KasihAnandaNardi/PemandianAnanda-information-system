<?php

namespace App\Models;

use CodeIgniter\Model;

class DiskonModel extends Model
{
    protected $table = 'diskon'; // nama tabel
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_diskon', 'jumlah_orang', 'persentase', 'periode_aktif'];
}
