<?php
class Home extends Controller {
    public function index() {
        $data['judul'] = 'Dashboard Koperasi';
        
        // Memanggil model dan mengambil datanya
        $data['total_anggota'] = $this->model('DashboardModel')->getTotalAnggota();
        $data['total_simpanan'] = $this->model('DashboardModel')->getTotalSimpanan();
        $data['trx_terakhir'] = $this->model('DashboardModel')->getTransaksiTerakhir();
        
        // BARU: Mengambil data tabel barang
        $data['barang'] = $this->model('DashboardModel')->getDataBarang();
        
        // Mengirim $data ke View
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('home/index', $data);
        $this->view('templates/footer');
    }
}