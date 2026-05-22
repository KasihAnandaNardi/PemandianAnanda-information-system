<?php

// app/Controllers/BaseController.php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var array
     */
    protected $helpers = [];

    /**
     * Constructor.
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        //--------------------------------------------------------------------
        // Preload any models, libraries, etc, here.
        //--------------------------------------------------------------------
        // E.g.: $this->session = \Config\Services::session();
    }

    // Metode untuk mengirim data ke view secara global
    protected function render(string $view, array $data = [])
    {
        // Menambahkan nama halaman saat ini berdasarkan segmen URL atau default
        $uri = service('uri');
        $segment = $uri->getSegment(1); // Ambil segmen pertama URL
        $currentPage = ucfirst($segment ?: 'Dashboard'); // Ubah huruf pertama menjadi kapital, default 'Dashboard'

        // Jika Anda ingin menggunakan judul halaman yang lebih spesifik dari controller:
        if (isset($data['title'])) {
            $currentPage = $data['title'];
        }

        $data['currentPage'] = $currentPage;
        return view($view, $data);
    }
}