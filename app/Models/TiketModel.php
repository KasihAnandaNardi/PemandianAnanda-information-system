<?php namespace App\Models;

use CodeIgniter\Model;

class TiketModel extends Model
{
    protected $table      = 'tiket_masuk';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'nama_pengunjung',
        'jumlah_tiket',
        'total_bayar',
        'jam_kunjungan',
        'status',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
