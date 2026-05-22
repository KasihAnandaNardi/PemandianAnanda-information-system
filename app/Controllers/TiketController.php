<?php

namespace App\Controllers;

use App\Models\TiketModel;
use App\Models\DiskonModel;

class TiketController extends BaseController
{
    protected $tiketModel;
    protected $diskonModel;
    protected $perPage = 10;
    protected $hargaSatuan = 8000; 

    public function __construct()
    {
        $this->tiketModel = new TiketModel();
        $this->diskonModel = new DiskonModel();
    }

    public function index()
    {
        $search = $this->request->getGet('search');
        $query = $this->tiketModel;

        if ($search) {
            $query->groupStart()
                  ->like('nama_pengunjung', $search)
                  ->orLike('jumlah_tiket', $search)
                  ->groupEnd();
        }

        $diskonRules = $this->diskonModel->orderBy('jumlah_orang', 'ASC')->findAll();

        $data = [
            'title'       => 'Manajemen Tiket Masuk',
            'username'    => session()->get('username') ?? 'Admin',
            'tiket'       => $query->orderBy('created_at', 'DESC')->paginate($this->perPage, 'tiket'),
            'pager'       => $this->tiketModel->pager,
            'perPage'     => $this->perPage,
            'search'      => $search,
            'hargaSatuan' => $this->hargaSatuan, 
            'diskon_rules'=> $diskonRules,
        ];

        return view('admin/tiket/index', $data);
    }

    public function store()
    {
        // 1. HAPUS 'status' DARI VALIDASI
        if (!$this->validate([
            'nama_pengunjung' => 'required|min_length[3]',
            'jumlah_tiket'    => 'required|integer|greater_than[0]',
            'jam_kunjungan'   => 'required',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $jumlahTiket = (int)$this->request->getPost('jumlah_tiket');
        $totalBayar = $this->hitungTotalBayar($jumlahTiket);

        $this->tiketModel->save([
            'nama_pengunjung' => $this->request->getPost('nama_pengunjung'),
            'jumlah_tiket'    => $jumlahTiket,
            'total_bayar'     => $totalBayar,
            'jam_kunjungan'   => $this->request->getPost('jam_kunjungan'),
            'status'          => 'Selesai', // 2. SET MANUAL SECARA OTOMATIS
        ]);

        return redirect()->to(base_url('admin/tiket'))->with('success', 'Tiket berhasil ditambahkan!');
    }

    public function update($id)
    {
        if (!$this->tiketModel->find($id)) {
            return redirect()->to(base_url('admin/tiket'))->with('error', 'Data tidak ditemukan.');
        }

        // 3. HAPUS 'status' DARI VALIDASI UPDATE
        if (!$this->validate([
            'nama_pengunjung' => 'required|min_length[3]',
            'jumlah_tiket'    => 'required|integer|greater_than[0]',
            'jam_kunjungan'   => 'required',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $jumlahTiket = (int)$this->request->getPost('jumlah_tiket');
        $totalBayar = $this->hitungTotalBayar($jumlahTiket);

        $this->tiketModel->update($id, [
            'nama_pengunjung' => $this->request->getPost('nama_pengunjung'),
            'jumlah_tiket'    => $jumlahTiket,
            'total_bayar'     => $totalBayar,
            'jam_kunjungan'   => $this->request->getPost('jam_kunjungan'),
            // Status tidak perlu diupdate jika user tidak punya akses ubah status, 
            // atau bisa diset default lagi jika mau.
        ]);

        return redirect()->to(base_url('admin/tiket'))->with('success', 'Tiket berhasil diperbarui!');
    }

    public function delete($id)
    {
        $tiket = $this->tiketModel->find($id);
        if (!$tiket) {
            return redirect()->to(base_url('admin/tiket'))->with('error', 'Data tiket tidak ditemukan.');
        }
        $this->tiketModel->delete($id);
        return redirect()->to(base_url('admin/tiket'))->with('success', 'Tiket berhasil dihapus!');
    }

    private function hitungTotalBayar($jumlahTiket)
    {
        $diskonRules = $this->diskonModel->orderBy('jumlah_orang', 'ASC')->findAll();
        $appliedDiscountPercentage = 0;

        foreach ($diskonRules as $rule) {
            if ($jumlahTiket >= (int)$rule['jumlah_orang']) {
                $appliedDiscountPercentage = (float)$rule['persentase'];
            }
        }

        $totalKotor = $this->hargaSatuan * $jumlahTiket;
        $totalBersih = $totalKotor - ($totalKotor * ($appliedDiscountPercentage / 100));

        return $totalBersih;
    }
}