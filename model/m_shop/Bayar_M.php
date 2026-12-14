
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

    public function simpanPembayaran($kode_bayar, $ft_byr, $nominal, $kode_sewa)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO bayar
            (
                kode_bayar,
                tgl_wkt_byr,
                ft_byr,
                mtode_byr,
                jns_byr,
                nominal,
                sttus_byr,
                tgl_wkt_ver,
                kode_sewa
            )
            VALUES (?, NOW(), ?, 'Transfer Bank', 'DP', ?, 'Menunggu', NULL, ?)"
        );

        $stmt->bind_param(
            "ssds",
            $kode_bayar,
            $ft_byr,
            $nominal,
            $kode_sewa
        );

        $hasil = $stmt->execute();

        $stmt->close();

        return $hasil;
    }

    public function data_pembayaran_admin()
    {
        $sql = "SELECT
                    bayar.kode_bayar,
                    bayar.tgl_wkt_byr,
                    bayar.ft_byr,
                    bayar.mtode_byr,
                    bayar.jns_byr,
                    bayar.nominal,
                    bayar.sttus_byr,
                    bayar.tgl_wkt_ver,
                    bayar.kode_sewa,
                    penyewa.nm_lngkp076,
                    penyewa.no_hp076,
                    sewa.user_plg
                FROM bayar
                INNER JOIN sewa
                    ON bayar.kode_sewa = sewa.kode_sewa
                INNER JOIN penyewa
                    ON sewa.user_plg = penyewa.user_plg076
                ORDER BY bayar.tgl_wkt_byr DESC";

        $hasil = $this->db->query($sql);

        return $hasil->fetch_all(MYSQLI_ASSOC);
    }


    public function ubah_status_pembayaran($kode_bayar, $status)
    {
        $this->db->begin_transaction();

        try {
            $stmt = $this->db->prepare(
                "SELECT kode_sewa
                FROM bayar
                WHERE kode_bayar = ?
                AND sttus_byr = 'Menunggu'"
            );

            $stmt->bind_param("s", $kode_bayar);
            $stmt->execute();

            $data = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$data) {
                $this->db->rollback();
                return false;
            }

            $kode_sewa = $data['kode_sewa'];

            $stmt = $this->db->prepare(
                "UPDATE bayar
                SET sttus_byr = ?, tgl_wkt_ver = NOW()
                WHERE kode_bayar = ?
                AND sttus_byr = 'Menunggu'"
            );

            $stmt->bind_param("ss", $status, $kode_bayar);
            $stmt->execute();

            if ($stmt->affected_rows == 0) {
                $stmt->close();
                $this->db->rollback();
                return false;
            }

            $stmt->close();

            if ($status == 'Verifikasi') {

                $stmt = $this->db->prepare(
                    "UPDATE mobil
                    INNER JOIN pilih
                    ON mobil.no_plat = pilih.no_plat
                    SET mobil.status_unit = 'Tidak Tersedia'
                    WHERE pilih.kode_sewa = ?"
                );

                $stmt->bind_param("s", $kode_sewa);
                $stmt->execute();

                if ($stmt->affected_rows == 0) {
                    $stmt->close();
                    $this->db->rollback();
                    return false;
                }

                $stmt->close();
            }

            $this->db->commit();
            return true;

        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }
    }
}
