<?php

namespace App\Controllers;

use App\Models\DiskonModel;

class DiskonController extends BaseController
{
    protected $diskonModel;

    public function __construct()
    {
        $this->diskonModel = new DiskonModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Data Diskon',
            'username' => session()->get('username') ?? 'Admin',
            'diskon' => $this->diskonModel->findAll()
        ];

        return view('admin/diskon/index', $data);
    }

    public function store()
    {
        $this->diskonModel->save([
            'nama_diskon' => $this->request->getPost('nama_diskon'),
            'jumlah_orang' => $this->request->getPost('jumlah_orang'),
            'persentase' => $this->request->getPost('persentase'),
            'periode_aktif' => $this->request->getPost('periode_aktif')
        ]);

        return redirect()->to(base_url('admin/diskon'))->with('success', 'Diskon berhasil ditambahkan!');
    }

    public function update($id)
    {
        $this->diskonModel->update($id, [
            'nama_diskon' => $this->request->getPost('nama_diskon'),
            'jumlah_orang' => $this->request->getPost('jumlah_orang'),
            'persentase' => $this->request->getPost('persentase'),
            'periode_aktif' => $this->request->getPost('periode_aktif')
        ]);

        return redirect()->to(base_url('admin/diskon'))->with('success', 'Diskon berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->diskonModel->delete($id);
        return redirect()->to(base_url('admin/diskon'))->with('success', 'Diskon berhasil dihapus!');
    }
}
