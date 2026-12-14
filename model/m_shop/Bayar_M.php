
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
                mobil.ft_depan
            FROM sewa
            INNER JOIN pilih
                ON sewa.kode_sewa = pilih.kode_sewa
            INNER JOIN mobil
                ON pilih.no_plat = mobil.no_plat
            WHERE sewa.user_plg = ?
            AND sewa.status_sewa IN ('Diajukan', 'Verifikasi')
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



    public function databyr($kode_sewa, $email)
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
                penyewa.nm_lngkp076,
                penyewa.no_hp076,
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
            AND sewa.status_sewa = 'Verifikasi'"
        );

        $stmt->bind_param("ss", $kode_sewa, $email);
        $stmt->execute();

        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $hasil;
    }
}
