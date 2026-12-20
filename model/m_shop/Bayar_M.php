
<?php
class Bayar_M extends Model
{ 
    public function daftarPembayaran($email)
    {
        $stmt = $this->db->prepare(
            "SELECT
                sewa.kode_sewa,
                sewa.tgl_mulai,
                sewa.tgl_selesai,
                sewa.wkt_ambil,
                sewa.status_sewa,
                sewa.user_plg,
                pilih.no_plat,
                pilih.hrg_sewa,
                pilih.n_hari,
                mobil.nm_mobil,
                mobil.ft_depan,
                bayar.kode_bayar,
                bayar.sttus_byr,
                bayar.nominal,
                bayar.ft_byr,
                bayar.tgl_wkt_byr
            FROM sewa
            INNER JOIN pilih
                ON sewa.kode_sewa = pilih.kode_sewa
            INNER JOIN mobil
                ON pilih.no_plat = mobil.no_plat
            LEFT JOIN bayar
                ON bayar.kode_bayar = (
                    SELECT b.kode_bayar
                    FROM bayar b
                    WHERE b.kode_sewa = sewa.kode_sewa
                    ORDER BY b.tgl_wkt_byr DESC, b.kode_bayar DESC
                    LIMIT 1
                )
            WHERE sewa.user_plg = ?
            AND sewa.status_sewa IN ('Diajukan', 'Verifikasi', 'DP', 'Lunas')
            ORDER BY sewa.kode_sewa DESC"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $hasil;
    }

    public function buat_kode_bayar()
    {
        $sql = "SELECT MAX(CAST(SUBSTRING(kode_bayar, 3) AS UNSIGNED)) AS nomor
                FROM bayar";

        $hasil = $this->db->query($sql);
        $data = $hasil->fetch_assoc();

        $nomor = ($data['nomor'] ?? 0) + 1;

        return 'BY' . str_pad($nomor, 5, '0', STR_PAD_LEFT);
    }

    public function databyr($kode_sewa, $email, $jenis = 'DP')
    {
        // Menentukan status sewa berdasarkan jenis pembayaran
        $status = ($jenis == 'Pelunasan') ? 'DP' : 'Verifikasi';

        $stmt = $this->db->prepare(
            "SELECT
                sewa.kode_sewa,
                sewa.tgl_mulai,
                sewa.tgl_selesai,
                sewa.wkt_ambil,
                sewa.status_sewa,
                sewa.user_plg,
                pilih.no_plat,
                pilih.hrg_sewa,
                pilih.n_hari,
                penyewa.nm_lngkp076 AS nm_lngkp076,
                penyewa.no_hp076 AS no_hp076,
                mobil.nm_mobil
            FROM sewa
            INNER JOIN pilih
                ON sewa.kode_sewa = pilih.kode_sewa
            INNER JOIN penyewa
                ON sewa.user_plg = penyewa.user_plg076
            INNER JOIN mobil
                ON pilih.no_plat = mobil.no_plat
            WHERE sewa.kode_sewa = ?
            AND sewa.user_plg = ?
            AND sewa.status_sewa = ?"
        );

        $stmt->bind_param("sss", $kode_sewa, $email, $status);
        $stmt->execute();

        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $hasil;
    } 

    public function simpanPembayaran($data)
    {
        $stmt = $this->db->prepare("INSERT INTO bayar
            (kode_bayar, tgl_wkt_byr, ft_byr, mtode_byr,
            jns_byr, nominal, sttus_byr, tgl_wkt_ver, kode_sewa)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param(
            "sssssdsss",
            $data['kode_bayar'],
            $data['tgl_wkt_byr'],
            $data['ft_byr'],
            $data['mtode_byr'],
            $data['jns_byr'],
            $data['nominal'],
            $data['sttus_byr'],
            $data['tgl_wkt_ver'],
            $data['kode_sewa']
        );

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    public function ver_bayar($kode_bayar)
    {
        $sql = "UPDATE bayar
                SET sttus_byr = 'Lunas',
                    tgl_wkt_ver = NOW()
                WHERE kode_bayar = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $kode_bayar);
        $hasil = $stmt->execute();
        $stmt->close();
        return $hasil;
    }


    public function updateStatusSewa($kode_bayar)
    {
        $sql = "SELECT kode_sewa, jns_byr
                FROM bayar
                WHERE kode_bayar = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $kode_bayar);
        $stmt->execute();

        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$data) {
            return false;
        }

        if ($data['jns_byr'] == 'DP') {
            $status = 'DP';
        } elseif ($data['jns_byr'] == 'Pelunasan') {
            $status = 'Lunas';
        } else {
            return false;
        }

        $sql = "UPDATE sewa
                SET status_sewa = ?
                WHERE kode_sewa = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            "ss",
            $status,
            $data['kode_sewa']
        );

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }
}