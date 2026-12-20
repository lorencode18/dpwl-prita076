
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>DATA SEWA</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Transaksi Sewa</h3>
                </div>

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode Sewa</th>
                                <th>Tanggal Sewa</th>
                                <th>Waktu Pengambilan</th>
                                <th>Data Penyewa</th>
                                <th>Mobil yang Disewa</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($datasewa)) : ?>

                                <?php $no = 1; ?>

                                <?php foreach ($datasewa as $row) : ?>

                                    <tr>

                                        <td>
                                            <?= $no++; ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['kode_sewa']); ?>
                                        </td>

                                        <td>
                                            <strong>Mulai:</strong><br>
                                            <?= htmlspecialchars($row['tgl_mulai']); ?>

                                            <br><br>

                                            <strong>Selesai:</strong><br>
                                            <?= htmlspecialchars($row['tgl_selesai']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['wkt_ambil'] ?? '-'); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['nm_lngkp076']); ?>
                                            <br>
                                            <?= htmlspecialchars($row['no_hp076']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['no_plat'] . ' - ' . $row['nm_mobil']); ?>
                                        </td>

                                        <td>

                                            <?php if ($row['status_sewa'] == 'Diajukan') : ?>

                                                <span class="badge badge-warning">
                                                    Diajukan
                                                </span>

                                            <?php else : ?>

                                                <span class="badge badge-success">
                                                    Verifikasi
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                        <td>

                                            <?php if ($row['status_sewa'] == 'Diajukan') : ?>

                                                <a href="<?= base_url('Sewa_C/verifikasi/' . urlencode($row['kode_sewa'])); ?>"
                                                    class="btn btn-success btn-sm"
                                                    onclick="return confirm('Apakah Anda yakin ingin memverifikasi transaksi ini?')">

                                                    <i class="fa fa-check"></i>
                                                    Verifikasi

                                                </a>

                                            <?php elseif ($row['status_sewa'] == 'Verifikasi') : ?>

                                                <a href="<?= base_url('Sewa_C/batalverifikasi/' . urlencode($row['kode_sewa'])); ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Apakah Anda yakin ingin membatalkan verifikasi transaksi ini?')">

                                                    <i class="fa fa-times"></i>
                                                    Batal Verifikasi

                                                </a>

                                            <?php endif; ?>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else : ?>

                                <tr>
                                    <td colspan="8" class="text-center">
                                        Belum ada transaksi yang diajukan.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>
            </div>

        </div>
    </section>

</div>
