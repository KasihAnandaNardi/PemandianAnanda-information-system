<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TiketModel; // Import TiketModel
use App\Models\UserModel;  // Import UserModel

class AdminController extends BaseController
{
    protected $tiketModel;
    protected $userModel;

    public function __construct()
    {
        $this->tiketModel = new TiketModel();
        $this->userModel = new UserModel();
    }

    /**
     * Menampilkan halaman dashboard admin dengan data real
     */
    public function dashboard()

    {
        $name = session()->get('name');


        // Mendapatkan data real dari model
        $totalRevenue = $this->tiketModel->selectSum('total_bayar')->first()['total_bayar'] ?? 0;
        $totalVisitors = $this->tiketModel->selectSum('jumlah_tiket')->first()['jumlah_tiket'] ?? 0;
        $totalTicketsSold = $this->tiketModel->selectSum('jumlah_tiket')->first()['jumlah_tiket'] ?? 0;

        // Data untuk chart Daily Ticket Sales (chart-bars) - 7 hari terakhir
        $dailyTicketSalesLabels = [];
        $dailyTicketSalesData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $dayOfWeek = date('D', strtotime($date)); // e.g., Mon, Tue
            $salesCount = $this->tiketModel->where('DATE(created_at)', $date)->selectSum('jumlah_tiket')->first()['jumlah_tiket'] ?? 0;
            $dailyTicketSalesLabels[] = strtoupper(substr($dayOfWeek, 0, 1)); // M, T, R, J, S, M, S (Senin, Selasa, Rabu, Kamis, Jumat, Sabtu, Minggu)
            $dailyTicketSalesData[] = $salesCount;
        }

        // Data untuk chart Monthly Revenue (chart-line) - 12 bulan terakhir
        $monthlyRevenueLabels = []; // Ini akan diisi setelah pengurutan
        $monthlyRevenueData = [];   // Ini akan diisi setelah pengurutan
        $monthData = []; // Untuk menyimpan data per bulan sebelum diurutkan

        for ($i = 11; $i >= 0; $i--) {
            $monthDate = date('Y-m-01', strtotime("-$i months"));
            $monthKey = date('Y-m', strtotime($monthDate));
            $monthNameAbbr = date('M', strtotime($monthDate)); // Misal: Jan, Feb
            $revenue = $this->tiketModel->where("DATE_FORMAT(created_at, '%Y-%m') =", $monthKey)->selectSum('total_bayar')->first()['total_bayar'] ?? 0;

            // Simpan dalam array asosiatif untuk pengurutan
            $monthData[] = [
                'label' => strtoupper($monthNameAbbr),
                'data' => $revenue,
                'order' => date('m', strtotime($monthDate)) // Untuk pengurutan
            ];
        }

        // Urutkan data berdasarkan bulan (numerik)
        usort($monthData, function ($a, $b) {
            return $a['order'] <=> $b['order'];
        });

        foreach ($monthData as $item) {
            $monthlyRevenueLabels[] = $item['label'];
            $monthlyRevenueData[] = $item['data'];
        }

        // Data untuk chart Completed Tickets (chart-line-tasks) - 9 bulan terakhir
        $completedTicketsLabels = [];
        $completedTicketsData = [];
        $startMonthForTasks = date('Y-m-01', strtotime('-8 months')); // Mulai dari 8 bulan lalu untuk 9 data
        $completedTicketsRawData = [];

        for ($i = 0; $i < 9; $i++) {
            $monthDate = date('Y-m-01', strtotime("$startMonthForTasks +$i months"));
            $monthKey = date('Y-m', strtotime($monthDate));
            $monthNameAbbr = date('M', strtotime($monthDate));
            // Menghitung jumlah tiket dengan status 'Selesai' untuk bulan ini
            $count = $this->tiketModel->where('status', 'Selesai')->where("DATE_FORMAT(created_at, '%Y-%m') =", $monthKey)->countAllResults();

            $completedTicketsRawData[] = [
                'label' => strtoupper($monthNameAbbr),
                'data' => $count,
                'order' => date('m', strtotime($monthDate))
            ];
        }

        usort($completedTicketsRawData, function ($a, $b) {
            return $a['order'] <=> $b['order'];
        });

        foreach ($completedTicketsRawData as $item) {
            $completedTicketsLabels[] = $item['label'];
            $completedTicketsData[] = $item['data'];
        }


        // Data untuk tabel "Recent Tickets"
        $recentTickets = $this->tiketModel->orderBy('created_at', 'DESC')->findAll(6); // Ambil 6 tiket terbaru
        $projectsData = [];
        foreach ($recentTickets as $key => $ticket) {
            // Menentukan status penyelesaian berdasarkan 'status_pembayaran'
            $completion = ($ticket['status'] == 'Selesai') ? 100 : rand(50, 99); // 100% jika Selesai, simulasi jika belum
            $projectsData[] = [
                'company' => 'Tiket #' . $ticket['id'] . ' - ' . $ticket['nama_pengunjung'], // Menggunakan id// Menggunakan id_tiket
                'logo' => base_url('assets/img/small-logos/logo-xd.svg'), // Placeholder logo
                'members' => $ticket['nama_pengunjung'],
                'budget' => 'Rp ' . number_format($ticket['total_bayar'], 0, ',', '.'),
                'completion' => $completion,
            ];
        }

        // Data untuk "Orders Overview"
        $ordersOverviewData = array_map(function ($order) {
            $icon = 'notifications';
            $color = 'info';
            if ($order['status'] == 'Selesai') {
                $icon = 'check_circle';
                $color = 'success';
            } elseif ($order['status'] == 'Menunggu Pembayaran') { // Perhatikan status pembayaran
                $icon = 'hourglass_empty';
                $color = 'warning';
            }
            return [
                'icon' => $icon,
                'color' => $color,
                'title' => 'Tiket #' . $order['id'] . ', Pengunjung: ' . $order['nama_pengunjung'], // Menggunakan id_tiket
                'time' => date('d M H:i A', strtotime($order['created_at'])),
            ];
        }, $recentTickets);


        $data = [
            'title' => 'Dasbor Admin',
            'name'  => session()->get('name') ?? session()->get('name') ?? 'Admin',
            

            // Data untuk card ringkasan
            'todaysMoney' => 'Rp ' . number_format($totalRevenue, 0, ',', '.'),
            'totalVisitors' => $totalVisitors,
            'adsViews' => $totalTicketsSold, // Menggunakan total tiket terjual sebagai contoh
            'sales' => 'Rp ' . number_format($totalRevenue, 0, ',', '.'), // Menggunakan total pendapatan sebagai contoh

            // Data untuk chart
            'dailyTicketSalesLabels' => json_encode($dailyTicketSalesLabels),
            'dailyTicketSalesData' => json_encode($dailyTicketSalesData),
            'monthlyRevenueLabels' => json_encode($monthlyRevenueLabels),
            'monthlyRevenueData' => json_encode($monthlyRevenueData),
            'completedTicketsLabels' => json_encode($completedTicketsLabels),
            'completedTicketsData' => json_encode($completedTicketsData),

            // Data untuk tabel Projects dan Orders Overview
            'projects' => $projectsData,
            'ordersOverview' => $ordersOverviewData,
        ];

        return view('admin/dashboard', $data);
    }
}
