<?php
defined('BASEPATH') or exit('No direct script access allowed');

class cLaporan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('mLaporan');
        $this->load->model('mKelolaData');
        $this->load->library('form_validation'); // Load library form_validation untuk validasi form
    }

    public function index()
    {
        $data = array(
            'asset' => $this->mLaporan->asset(),
            'pengajuan' => $this->mLaporan->pengajuan(),
            'kategori' => $this->mKelolaData->select_kategori()
        );

        $this->load->view('KepalaDesa/Layout/head');
        $this->load->view('KepalaDesa/Layout/aside');
        $this->load->view('KepalaDesa/vLaporan', $data);
        $this->load->view('KepalaDesa/Layout/footer');
    }

    public function cetak_laporan()
    {
        // Load library FPDF
        require('asset/fpdf/fpdf.php');

        // Instance object dan memberikan pengaturan halaman PDF
        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();

        // Set font
        $pdf->SetFont('Times', 'B', 12);

        // Judul laporan
        $pdf->Cell(200, 10, 'BUKU INVENTARIS ASET', 0, 1, 'C');

        // Spasi vertikal
        $pdf->Cell(0, 10, '', 0, 1); // Sesuaikan tinggi spasi sesuai kebutuhanmu

        // Header tabel
        $pdf->SetFont('Times', 'B', 9);
        $pdf->Cell(10, 7, 'NO', 1, 0, 'C');
        $pdf->Cell(35, 7, 'Jenis Barang', 1, 0, 'C');
        $pdf->Cell(40, 7, 'No.Kode Barang', 1, 0, 'C');
        $pdf->Cell(30, 7, 'Merk/Type', 1, 0, 'C');
        $pdf->Cell(20, 7, 'Ukuran', 1, 0, 'C');
        $pdf->Cell(25, 7, 'Bahan', 1, 0, 'C');
        $pdf->Cell(12, 7, 'Jumlah', 1, 0, 'C');
        $pdf->Cell(30, 7, 'Tahun Pembelian', 1, 0, 'C');
        $pdf->Cell(25, 7, 'Keadaan Barang', 1, 0, 'C');
        $pdf->Cell(40, 7, 'Harga Perolehan (Rp)', 1, 1, 'C');

        // Set font untuk isi tabel
        $pdf->SetFont('Times', '', 9);

        // Inisialisasi variabel total harga
        $tot = 0;

        // Ambil data kategori dari form
        $kategori = $this->input->post('kategori');

        // Cek jika kategori dipilih atau tidak
        if ($kategori == '0') {
            // Jika kategori '0', ambil semua asset
            $assets = $this->mLaporan->get_all_assets();
        } else {
            // Jika kategori dipilih, ambil asset berdasarkan kategori
            $assets = $this->mLaporan->asset_kategori($kategori);
        }

        // Cek jika ada asset yang ditemukan
        if ($assets) {
            // Looping untuk setiap asset
            foreach ($assets as $key => $asset) {
                // Menghitung total harga asset
                $tot += $asset->harga_asset;

                // Menampilkan data asset ke dalam cell
                $pdf->Cell(10, 7, $key + 1, 1, 0, 'C'); // Nomor urut
                $pdf->Cell(35, 7, $asset->nama_barang, 1, 0, 'C'); // Jenis barang
                $pdf->Cell(40, 7, $asset->kode_asset, 1, 0, 'C'); // No.Kode Barang
                $pdf->Cell(30, 7, $asset->merk, 1, 0, 'C'); // Merk/Type
                $pdf->Cell(20, 7, $asset->keterangan, 1, 0, 'C'); // Ukuran
                $pdf->Cell(25, 7, $asset->asal_usul, 1, 0, 'C'); // Bahan
                $pdf->Cell(12, 7, $asset->jml_asset, 1, 0, 'C'); // Jumlah
                $pdf->Cell(30, 7, date('Y', strtotime($asset->tgl_peroleh)), 1, 0, 'C'); // Tahun Pembelian
                $pdf->Cell(25, 7, $asset->kondisi, 1, 0, 'C'); // Keadaan Barang
                $pdf->Cell(40, 7, 'Rp.' . number_format($asset->harga_asset), 1, 1, 'R'); // Harga Perolehan (Rp)
            }
        } else {
            // Jika tidak ada asset yang ditemukan
            $pdf->Cell(200, 7, 'Tidak ada data asset yang ditemukan', 1, 1, 'C');
        }

        // Total harga semua asset
        $pdf->SetFont('Times', 'B', 12);
        $pdf->Cell(185, 7, 'Jumlah: Rp.' . number_format($tot), 1, 1, 'R');

        // Spasi vertikal
        $pdf->Cell(0, 10, '', 0, 1);
        function bulan_indonesia($bulan)
        {
            $bulan = (int)$bulan;
            $daftar_bulan = array(
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            );
        
            return $daftar_bulan[$bulan];
        }$pdf->SetFont('Times', '', 11);
        $tanggal = date('d') . ' ' . bulan_indonesia(date('m')) . ' ' . date('Y');
        $pdf->Cell(0, 5, 'Kebasen, ' . $tanggal, 0, 1, 'R');
        

        // Tanda tangan pemegang barang
        $pdf->Cell(0, 10, 'Pemegang Barang Desa Kebasen', 0, 1, 'R');
// Nama individu tambahan
$pdf->Cell(265, 30, 'Agus Priyanto', 3, 5, 'R');
        // Output file PDF
        $pdf->Output();
    }
}

/* End of file cLaporan.php */

