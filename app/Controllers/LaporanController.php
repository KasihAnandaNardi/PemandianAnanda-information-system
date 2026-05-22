<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TiketModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class LaporanController extends BaseController
{
    protected $tiketModel;

    public function __construct()
    {
        $this->tiketModel = new TiketModel();
    }

    public function index()
    {
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');

        $query = $this->tiketModel;

        if ($startDate && $endDate) {
            $query->where('created_at >=', $startDate . ' 00:00:00')
                  ->where('created_at <=', $endDate . ' 23:59:59');
        }

        $allTiket = $query->findAll(); // Ambil semua data tiket sesuai filter

        $totalPendapatanKotor = 0;
        $totalDiskonDiberikan = 0;
        $totalTiketTerjual = 0;

        foreach ($allTiket as $tiket) {
            $hargaSatuan = 8000; // Pastikan ini sesuai dengan harga satuan di tiket controller Anda
            $pendapatanTanpaDiskon = $tiket['jumlah_tiket'] * $hargaSatuan;
            $diskonTransaksi = $pendapatanTanpaDiskon - $tiket['total_bayar'];

            $totalPendapatanKotor += $pendapatanTanpaDiskon;
            $totalDiskonDiberikan += $diskonTransaksi;
            $totalTiketTerjual += $tiket['jumlah_tiket'];
        }

        $totalPendapatanBersih = $totalPendapatanKotor - $totalDiskonDiberikan;
        $jumlahTransaksi = count($allTiket);
        $rataRataTiketPerTransaksi = $jumlahTransaksi > 0 ? $totalTiketTerjual / $jumlahTransaksi : 0;

        $data = [
            'title' => 'Laporan Penjualan Tiket',
            'username' => session()->get('username') ?? 'Admin',
            'totalPendapatanKotor' => $totalPendapatanKotor,
            'totalDiskonDiberikan' => $totalDiskonDiberikan,
            'totalPendapatanBersih' => $totalPendapatanBersih,
            'totalTiketTerjual' => $totalTiketTerjual,
            'jumlahTransaksi' => $jumlahTransaksi,
            'rataRataTiketPerTransaksi' => $rataRataTiketPerTransaksi,
            'tiketTerjual' => $allTiket, // Data transaksi tiket detail
            'startDate' => $startDate,
            'endDate' => $endDate,
            'hargaSatuan' => 8000, // Pass harga satuan for calculations if needed in view
        ];

        return view('admin/laporan/index', $data);
    }

    public function exportPdf()
    {
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');

        $query = $this->tiketModel;

        if ($startDate && $endDate) {
            $query->where('created_at >=', $startDate . ' 00:00:00')
                  ->where('created_at <=', $endDate . ' 23:59:59');
        }

        $allTiket = $query->findAll();

        $totalPendapatanKotor = 0;
        $totalDiskonDiberikan = 0;
        $totalTiketTerjual = 0;

        foreach ($allTiket as $tiket) {
            $hargaSatuan = 8000; // Pastikan ini sesuai
            $pendapatanTanpaDiskon = $tiket['jumlah_tiket'] * $hargaSatuan;
            $diskonTransaksi = $pendapatanTanpaDiskon - $tiket['total_bayar'];

            $totalPendapatanKotor += $pendapatanTanpaDiskon;
            $totalDiskonDiberikan += $diskonTransaksi;
            $totalTiketTerjual += $tiket['jumlah_tiket'];
        }

        $totalPendapatanBersih = $totalPendapatanKotor - $totalDiskonDiberikan;
        $jumlahTransaksi = count($allTiket);
        $rataRataTiketPerTransaksi = $jumlahTransaksi > 0 ? $totalTiketTerjual / $jumlahTransaksi : 0;

        $data = [
            'totalPendapatanKotor' => $totalPendapatanKotor,
            'totalDiskonDiberikan' => $totalDiskonDiberikan,
            'totalPendapatanBersih' => $totalPendapatanBersih,
            'totalTiketTerjual' => $totalTiketTerjual,
            'jumlahTransaksi' => $jumlahTransaksi,
            'rataRataTiketPerTransaksi' => $rataRataTiketPerTransaksi,
            'tiketTerjual' => $allTiket,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'hargaSatuan' => 50000,
        ];

        // Load options for dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true); // Untuk gambar atau CSS eksternal

        // Instantiate dompdf and load HTML
        $dompdf = new Dompdf($options);

        // Generate the HTML for PDF from a separate view for better separation
        $html = view('admin/laporan/pdf_template', $data);
        $dompdf->loadHtml($html);

        // (Optional) Setup the paper size and orientation
        $dompdf->setPaper('A4', 'portrait');

        // Render the HTML as PDF
        $dompdf->render();

        // Output the generated PDF to Browser
        $dompdf->stream("Laporan_Penjualan_Tiket_" . date('Ymd_His') . ".pdf", array("Attachment" => false));
        exit();
    }
}