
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
        $dt['dtkeranjang'] = $cekdata->DataKeranjang($email);

        $dt['EmPlg'] = $email;
        $dt['NmPlg'] = $this->session->userdata('NmPlg');

        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('v_master_shop/daftarbayar_view', $dt);
        $this->load->view('layoutshop/footershop');
    }

    public function pembayaran($kode_sewa)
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
            $total += $row['hrg_sewa'] * $row['n_hari'];
        }

        $dt['total_sewa'] = $total;
        $dt['dp'] = $total * 0.30;
        $dt['sisa'] = $total - $dt['dp'];

        $dt['dtkeranjang'] = $cekdata->DataKeranjang($email);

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

        if ($file['size'] > 2 * 1024 * 1024) {
            echo "<script>
                alert('Ukuran file maksimal 2 MB!');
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

        // Lokasi penyimpanan foto
        $folder = $_SERVER['DOCUMENT_ROOT']
            . '/dpwl-prita076/upload/pembayaran/';

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $kode_bayar = $bayar->buat_kode_bayar();
        $nama_file = 'BYR_' . $kode_bayar . '_' . time() . '.' . $ekstensi;

        $lokasi_file = $folder . $nama_file;

        if (!move_uploaded_file($file['tmp_name'], $lokasi_file)) {
            echo "<script>
                alert('Gagal mengupload bukti pembayaran!');
                window.history.back();
            </script>";
            exit;
        }

        // Path foto yang disimpan ke database
        $ft_byr = 'upload/pembayaran/' . $nama_file;

        $data = [
            'kode_bayar'  => $kode_bayar,
            'tgl_wkt_byr' => date('Y-m-d H:i:s'),
            'ft_byr'      => $ft_byr,
            'mtode_byr'   => 'Transfer Bank',
            'jns_byr'     => 'DP',
            'nominal'     => $nominal,
            'sttus_byr'   => 'Menunggu Verifikasi',
            'tgl_wkt_ver' => null,
            'kode_sewa'   => $kode_sewa
        ];

        $simpan = $bayar->simpanPembayaran($data);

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

    public function pelunasan($kode_sewa)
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

        $dt['kdbyr'] = $sewa->buat_kode_bayar();

        $dt['dtbayar'] = $sewa->databyr(
            $kode_sewa,
            $email,
            'Pelunasan'
        );

        if (empty($dt['dtbayar'])) {
            echo "<script>
                alert('Data transaksi tidak ditemukan!');
                window.history.back();
            </script>";
            exit;
        }

        $total = 0;

        foreach ($dt['dtbayar'] as $row) {
            $total += $row['hrg_sewa'] * $row['n_hari'];
        }

        $dt['total_sewa'] = $total;
        $dt['dp'] = $total * 0.30;
        $dt['sisa'] = $total - $dt['dp'];

        $dt['dtkeranjang'] = $cekdata->DataKeranjang($email);

        $dt['EmPlg'] = $email;
        $dt['NmPlg'] = $this->session->userdata('NmPlg');

        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('v_master_shop/bayarLunas_view', $dt);
        $this->load->view('layoutshop/footershop');
    }

    public function simpanlunas($kode_sewa)
    {
        $user = $this->session->userdata('EmailPlg');

        if (!$user) {
            echo "<script>
                alert('Silakan login terlebih dahulu');
                window.location.href='" . base_url('Login_C') . "';
            </script>";
            return;
        }

        if (!isset($_FILES['ft_byr']) ||
            $_FILES['ft_byr']['error'] !== UPLOAD_ERR_OK) {
            echo "<script>
                alert('Silakan pilih bukti pelunasan');
                window.history.back();
            </script>";
            return;
        }

        $sewa = $this->load->model('m_shop/Bayar_M');

        $file = $_FILES['ft_byr'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
            echo "<script>
                alert('File harus JPG, JPEG, atau PNG');
                window.history.back();
            </script>";
            return;
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            echo "<script>
                alert('Ukuran file maksimal 2 MB');
                window.history.back();
            </script>";
            return;
        }

        $mime = mime_content_type($file['tmp_name']);

        if (!in_array($mime, ['image/jpeg', 'image/png'])) {
            echo "<script>
                alert('File yang diunggah bukan gambar yang valid');
                window.history.back();
            </script>";
            return;
        }

        // Lokasi penyimpanan foto
        $folder = $_SERVER['DOCUMENT_ROOT']
            . '/dpwl-prita076/upload/pembayaran/';

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $kode_bayar = $sewa->buat_kode_bayar();
        $nama_file = 'BYR_' . $kode_bayar . '_' . time() . '.' . $ext;

        if (!move_uploaded_file($file['tmp_name'], $folder . $nama_file)) {
            echo "<script>
                alert('Gagal mengunggah bukti pembayaran');
                window.history.back();
            </script>";
            return;
        }

        $ft_byr = 'upload/pembayaran/' . $nama_file;

        $sisa = str_replace(['Rp', ' ', '.'], '', $_POST['nominal']);

        $data = [
            'kode_bayar'  => $kode_bayar,
            'tgl_wkt_byr' => date('Y-m-d H:i:s'),
            'ft_byr'      => $ft_byr,
            'mtode_byr'   => 'Transfer Bank',
            'jns_byr'     => 'Pelunasan',
            'nominal'     => $sisa,
            'sttus_byr'   => 'Menunggu Verifikasi',
            'tgl_wkt_ver' => null,
            'kode_sewa'   => $kode_sewa
        ];

        if ($sewa->simpanPembayaran($data)) {
            echo "<script>
                alert('Bukti pembayaran berhasil dikirim');
                window.location.href='" . base_url('Bayar_C/daftarPembayaran') . "';
            </script>";
        } else {
            unlink($folder . $nama_file);

            echo "<script>
                alert('Gagal menyimpan pembayaran');
                window.history.back();
            </script>";
        }

        exit;
    }

    public function verifikasi_bayar($kode_bayar)
    {
        $bayar = $this->load->model('m_shop/Bayar_M');

        $hasil = $bayar->ver_bayar($kode_bayar);

        if ($hasil) {
            $bayar->updateStatusSewa($kode_bayar);

            echo "<script>
                alert('Pembayaran berhasil diverifikasi!');
                window.location.href = '" . base_url('Sewa_C/data_bayar') . "';
            </script>";

        } else {
            echo "<script>
                alert('Verifikasi gagal!');
                window.location.href = '" . base_url('Sewa_C/data_bayar') . "';
            </script>";
        }

        exit;
    }
}
