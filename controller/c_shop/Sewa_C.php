<?php
class Sewa_C extends Controller
{
    public function simpan($no_plat)
    {
        // Ambil email pelanggan dari session
        $email = $this->session->userdata('EmailPlg');
        if (!$email) {
            echo "<script>
                alert('Silakan login terlebih dahulu!');
                window.history.back();
            </script>";
            exit;
        }

        $sewa = $this->load->model('m_shop/Sewa_M');
        $kode = $sewa->Cektransaksi($email);
        if (!$kode) {
            $kode = $sewa->buat_kode_sewa();
        // HEADER: Tabel sewa
            $data_sewa = [
                'kode_sewa'   => $kode,
                'tgl_mulai'   => date('Y-m-d'),
                'tgl_selesai' => date('Y-m-d'),
                'status_sewa' => 'Keranjang',
                'user_plg'    => $email
            ];
            $hasil = $sewa->simpan($data_sewa);
        }

        //Cek keberadaan data mobil
        $cekdata = $sewa->CekDataPilih($kode, $no_plat);
        if (!$cekdata) {
        //Data detail
            $hrgmobil = $this->load->model('m_master/Mobil_M');
            $smbilhrg = $hrgmobil->detailmobil($no_plat);
            // Validasi status ketersediaan mobil
            if (!$smbilhrg || $smbilhrg['status_unit'] != 'Tersedia') {

                echo "<script>
                    alert('Mohon maaf, mobil sudah tidak tersedia!');
                    window.location.href = '" . base_url('shopping') . "';
                </script>";

                exit;
            }
            $data_pilih = [
                'kode_sewa' => $kode,
                'no_plat' => $no_plat,
                'hrg_sewa' => $smbilhrg['hrg_hari'],
                'n_hari' => 0
            ];
            $dtpilih = $sewa->simpandetail($data_pilih);
        } else {
            echo "<script>
                alert('Mobil sudah dipilih...');
                window.location.href = base_url('shopping');
            </script>";
            exit;
        }

        if ($dtpilih !== false) {
            echo "<script>
                alert('Mobil berhasil dimasukkan ke keranjang!');
                window.location.href = '" . base_url('shopping') . "';
            </script>";
            exit;
        } else {
            echo "<script>
            alert('Gagal menyimpan data penyewaan!');
            window.history.back();
        </script>";
            exit;
        }
    }

    public function keranjang()
    {
        $email = $this->session->userdata('EmailPlg');
        if (!$email) {
            echo "<script>
            alert('silakan login terlebih dahulu!');
            window.location.href = '" . base_url('login') . "';
            </script>";
            exit;
        }

        $sewa = $this->load->model('m_shop/Sewa_M');
        $datakeranjang = $sewa->DTKeranjang($email);
        $data = [
            'datakeranjang' => $datakeranjang
        ];

        $cekdata = $this->load->model('m_shop/Sewa_M');
        $dt['dtkeranjang'] = $cekdata->DataKeranjang($email);
        $data['pesan'] = $this->session->set_flashdata('pesan');
        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('v_master_Shop/keranjang_view', $data);
        $this->load->view('layoutshop/footershop');
    }

    public function hapus($parameter)
    {
        $data = explode('|', $parameter);
        $no_plat = $data[0];
        $kode_sewa = $data[1];

        $mobil = $this->load->model('m_shop/Sewa_M');
        $hapus = $mobil->HapusDtKeranjang($no_plat, $kode_sewa);

        if ($hapus) {
            echo "<script>alert('Data mobil dikeranjang berhasil dihapus!');
            window.location.href = '" . base_url('Sewa_C/keranjang') . "';
            </script>";
        } else {
            echo "<script>alert('Data mobil dikeranjang gagal dihapus!');window.history.back();</script>";
        }
    }

    public function updatekeranjang()
    {
        $kode_sewa = $_POST['kode_sewa'] ?? '';
        $tgl_mulai = $_POST['tgl_mulai'] ?? '';
        $tgl_selesai = $_POST['tgl_selesai'] ?? '';
        $wkt_ambil = $_POST['wkt_ambil'] ?? '';

        // Validasi format tanggal
        $mulai = DateTime::createFromFormat('Y-m-d', $tgl_mulai);
        $selesai = DateTime::createFromFormat('Y-m-d', $tgl_selesai);

        // Hitung lama sewa berdasarkan selisih tanggal
        $n_hari = $mulai->diff($selesai)->days;

        // Jika tanggal sama, dianggap menyewa minimal 1 hari
        if ($n_hari < 1) {
            $n_hari = 1;
        }

        // Ubah format datetime-local menjadi format MySQL
        $wkt_ambil = str_replace('T', ' ', $wkt_ambil);

        $model = $this->load->model('m_shop/Sewa_M');
        $data = [
            'kode_sewa' => $kode_sewa,
            'tgl_mulai' => $tgl_mulai,
            'tgl_selesai' => $tgl_selesai,
            'wkt_ambil' => $wkt_ambil,
            'n_hari' => $n_hari
        ];

        $hasil = $model->updatekeranjang($data);

        if ($hasil) {
            $this->session->set_flashdata('pesan', 'Keranjang berhasil diperbarui...');
        } else {
            $this->session->set_flashdata('pesan', 'Keranjang gagal diperbarui...');
        }

        redirect('Sewa_C/keranjang');
    }

    public function checkout($kode_sewa)
    {
        $model = $this->load->model('m_shop/Sewa_M');
        $dt['dtcheckout'] = $model->datacheckout($kode_sewa);

        $sewa = $dt['dtcheckout'][0];
        $dt['kode_sewa'] = $sewa['kode_sewa'];
        $dt['tgl_mulai'] = $sewa['tgl_mulai'];
        $dt['tgl_selesai'] = $sewa['tgl_selesai'];
        $dt['wkt_ambil'] = $sewa['wkt_ambil'];

        $total_sewa = 0;
        foreach ($dt['dtcheckout'] as $m) {
            $subtotal = $m['hrg_sewa'] * $m['n_hari'];
            $total_sewa += $subtotal;
        }

        $cekdata = $this->load->model('m_shop/Sewa_M');
        $dt['total_sewa'] = $total_sewa;
        $dt['dp'] = $total_sewa * 0.30;
        $dt['sisa'] = $total_sewa - $dt['dp'];
        $dt['dtkeranjang'] = $cekdata->DataKeranjang($this->session->userdata('EmailPlg'));

        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('v_master_shop/checkout_view', $dt);
        $this->load->view('layoutshop/footershop');
    }

    public function ajukantransaksi($kode_sewa)
    {
        $model = $this->load->model('m_shop/Sewa_M');
        $hasil = $model->ajukantransaksi($kode_sewa);

        if ($hasil) {
            echo "<script>
                alert('Transaksi berhasil diajukan. Silakan lanjutkan pembayaran DP 30% dari total pembayaran...');
                window.location.href = '" . base_url('shopping') . "';
            </script>";
        } else {
            echo "<script>
                alert('Pengajuan transaksi gagal.');
                window.location.href = '" . base_url('Sewa_C/keranjang') . "';
            </script>";
        }
    }

    public function data_sewa()
    {
        $model = $this->load->model('m_shop/Sewa_M');

        $data['datasewa'] = $model->data_sewa_admin();

        $data['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('v_master/sewaview', $data);
        $this->load->view('layout/footer');
    }

    public function verifikasi($kode_sewa)
    {
        $model = $this->load->model('m_shop/Sewa_M');

        $hasil = $model->verifikasi($kode_sewa);

        if ($hasil) {
            echo "<script>
                alert('Transaksi berhasil diverifikasi!');
                window.location.href = '" . base_url('Sewa_C/data_sewa') . "';
            </script>";
        } else {
            echo "<script>
                alert('Verifikasi gagal! Periksa status transaksi.');
                window.location.href = '" . base_url('Sewa_C/data_sewa') . "';
            </script>";
        }
    }

    public function batalverifikasi($kode_sewa)
    {
        $model = $this->load->model('m_shop/Sewa_M');

        $hasil = $model->batalverifikasi($kode_sewa);

        if ($hasil) {
            echo "<script>
                alert('Verifikasi transaksi berhasil dibatalkan!');
                window.location.href = '" . base_url('Sewa_C/data_sewa') . "';
            </script>";
        } else {
            echo "<script>
                alert('Batal verifikasi gagal! Periksa status transaksi.');
                window.location.href = '" . base_url('Sewa_C/data_sewa') . "';
            </script>";
        }
    }

    public function data_pembayaran()
    {
        $model = $this->load->model('m_shop/Bayar_M');

        $data['datapembayaran'] = $model->data_pembayaran_admin();

        $data['nm_user'] = explode(
            '@',
            $this->session->userdata('emailuser')
        )[0];

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('v_master/pembayaran_view', $data);
        $this->load->view('layout/footer');
    }


    public function verifikasi_pembayaran($kode_bayar)
    {
        $model = $this->load->model('m_shop/Bayar_M');

        $hasil = $model->ubah_status_pembayaran(
            $kode_bayar,
            'Verifikasi'
        );

        if ($hasil) {
            echo "<script>
                alert('Pembayaran berhasil diverifikasi!');
                window.location.href = '" . base_url('Sewa_C/data_pembayaran') . "';
            </script>";
        } else {
            echo "<script>
                alert('Verifikasi pembayaran gagal!');
                window.location.href = '" . base_url('Sewa_C/data_pembayaran') . "';
            </script>";
        }
    }
}
