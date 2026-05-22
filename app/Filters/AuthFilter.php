<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    /**
     * Method yang dijalankan sebelum controller dipanggil.
     * Digunakan untuk mengecek apakah user sudah login.
     *
     * @param RequestInterface $request
     * @param array|null       $arguments
     *
     * @return RequestInterface|ResponseInterface|void
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Jika user belum login (session 'isLoggedIn' tidak ada atau false)
        if (!session()->get('isLoggedIn')) {
            // Set flashdata pesan error
            session()->setFlashdata('error', 'Anda harus login untuk mengakses halaman ini.');
            // Arahkan user kembali ke halaman login
            return redirect()->to(base_url('login'));
        }

        // Opsional: Cek role jika Anda memiliki berbagai jenis user
        // dan ingin membatasi akses lebih lanjut.
        // Contoh: hanya user dengan role 'admin' yang bisa akses
        // if (session()->get('role') !== 'admin') {
        //     session()->setFlashdata('error', 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        //     return redirect()->to(base_url('/')); // Arahkan ke halaman beranda atau halaman lain
        // }
    }

    /**
     * Method yang dijalankan setelah controller selesai dieksekusi.
     * Filter ini tidak melakukan apa-apa setelah controller.
     *
     * @param RequestInterface  $request
     * @param ResponseInterface $response
     * @param array|null        $arguments
     *
     * @return ResponseInterface|void
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada tindakan yang diperlukan setelah controller
    }
}