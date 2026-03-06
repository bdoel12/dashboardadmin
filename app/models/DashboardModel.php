<?php
class DashboardModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getTotalAnggota() {
        $this->db->query("SELECT COUNT(*) as total FROM konsumen");
        $hasil = $this->db->single();
        return $hasil['total'];
    }

    public function getTotalSimpanan() {
        // Nanti ganti dengan query asli jika tabel simpanan sudah dibuat
        return 0; 
    }

    // --- UPDATE: Menambahkan Data Dummy untuk Transaksi ---
    public function getTransaksiTerakhir() {
        // Kita gunakan array statis sementara agar UI terlihat hidup
        return [
            [
                'nama_anggota' => 'Agung Sedayu', // Mengambil nama dari tabel konsumen Anda
                'jenis_transaksi' => 'Simpanan Wajib',
                'nominal' => 100000,
                'tanggal' => 'Hari ini, 09:41'
            ],
            [
                'nama_anggota' => 'Sekar Mirah',
                'jenis_transaksi' => 'Pembelian Barang',
                'nominal' => -350000,
                'tanggal' => 'Hari ini, 08:30'
            ],
            [
                'nama_anggota' => 'Pradabashu',
                'jenis_transaksi' => 'Angsuran Pinjaman',
                'nominal' => 550000,
                'tanggal' => 'Kemarin, 15:20'
            ]
        ];
    }

    public function getDataBarang() {
        $this->db->query("SELECT * FROM barang ORDER BY id DESC LIMIT 5");
        return $this->db->resultSet();
    }
}