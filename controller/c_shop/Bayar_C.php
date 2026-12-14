<?php
class Bayar_C extends Controller
{
    public function daftarPembayaran()
    {
        $email = $this->session->userdata('EmailPlg');

        if (!$email) {
            echo "<script>
                alert('Silakan login terlebih dahulu!');
                window.history.back();
            </script>";
            exit;
        }

        $cekdata = $this->load->model('m_shop/Sewa_M');
        $sewa = $this->load->model('m_shop/Bayar_M');

        $dt['dtsewa'] = $sewa->daftarPembayaran($email);
        $dt['dtkeranjang'] = $cekdata->DataKeranjang(
            $this->session->userdata('EmailPlg')
        );

        $dt['EmPlg'] = $this->session->userdata('EmailPlg');
        $dt['NmPlg'] = $this->session->userdata('NmPlg');

        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('v_master_shop/daftarbayar_view', $dt);
        $this->load->view('layoutshop/footershop');
    }


    public function pembayaran($kode_sewa)
    {
        // Cek login pelanggan
        $email = $this->session->userdata('EmailPlg');
        if (!$email) {
            echo "<script>
                alert('Silakan login terlebih dahulu!');
                window.history.back();
            </script>";
            exit;
        }

        $cekdata = $this->load->model('m_shop/Sewa_M');
        $sewa = $this->load->model('m_shop/Bayar_M');

        $dt['kdbyr'] = $sewa->buat_kode_bayar();
        $dt['dtbayar'] = $sewa->databyr($kode_sewa, $email);

        if (empty($dt['dtbayar'])) {
            echo "<script>
                alert('Data transaksi tidak ditemukan!');
                window.history.back();
            </script>";
            exit;
        }

        $total = 0;
        foreach ($dt['dtbayar'] as $row) {
            $total = $total + ($row['hrg_sewa'] * $row['n_hari']);
        }

        $dt['total_sewa'] = $total;
        $dt['dp'] = $total * (30 / 100);
        $dt['sisa'] = $total - $dt['dp'];

        $dt['dtkeranjang'] = $cekdata->DataKeranjang(
            $this->session->userdata('EmailPlg')
        );

        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('v_master_shop/bayar_view', $dt);
        $this->load->view('layoutshop/footershop');
    }

    public function kirimBukti($kode_sewa)
    {
        $email = $this->session->userdata('EmailPlg');

        if (!$email) {
            echo "<script>
                alert('Silakan login terlebih dahulu!');
                window.history.back();
            </script>";
            exit;
        }

        if (!isset($_FILES['ft_byr']) ||
            $_FILES['ft_byr']['error'] !== UPLOAD_ERR_OK) {

            echo "<script>
                alert('Silakan pilih bukti transfer terlebih dahulu!');
                window.history.back();
            </script>";
            exit;
        }

        $file = $_FILES['ft_byr'];

        $ekstensi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $format = [
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png'
        ];

        if (!isset($format[$ekstensi]) ||
            $format[$ekstensi] !== $mime) {

            echo "<script>
                alert('Format bukti pembayaran harus JPG, JPEG, atau PNG!');
                window.history.back();
            </script>";
            exit;
        }

        $bayar = $this->load->model('m_shop/Bayar_M');

        $dtbayar = $bayar->databyr($kode_sewa, $email);

        if (empty($dtbayar)) {
            echo "<script>
                alert('Transaksi tidak ditemukan atau belum diverifikasi admin!');
                window.history.back();
            </script>";
            exit;
        }
        $total = 0;

        foreach ($dtbayar as $row) {
            $total += $row['hrg_sewa'] * $row['n_hari'];
        }

        $nominal = $total * 0.30;
        $folder = $_SERVER['DOCUMENT_ROOT']
            . '/dpwl-prita076/img/bukti_pembayaran/';

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }
        $kode_bayar = $bayar->buat_kode_bayar();
        $nama_file = $kode_bayar . '_' . time() . '.' . $ekstensi;

        $lokasi_file = $folder . $nama_file;
        if (!move_uploaded_file($file['tmp_name'], $lokasi_file)) {
            echo "<script>
                alert('Gagal mengupload bukti pembayaran!');
                window.history.back();
            </script>";
            exit;
        }

        $ft_byr = 'img/bukti_pembayaran/' . $nama_file;

        $simpan = $bayar->simpanPembayaran(
            $kode_bayar,
            $ft_byr,
            $nominal,
            $kode_sewa
        );

        if ($simpan) {
            echo "<script>
                alert('Bukti pembayaran berhasil dikirim! Menunggu verifikasi admin.');
                window.location.href = '" . base_url('Bayar_C/daftarPembayaran') . "';
            </script>";
        } else {
            if (file_exists($lokasi_file)) {
                unlink($lokasi_file);
            }

            echo "<script>
                alert('Gagal menyimpan data pembayaran!');
                window.history.back();
            </script>";
        }

        exit;
    }
}
