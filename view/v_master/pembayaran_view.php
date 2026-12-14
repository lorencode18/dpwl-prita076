
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>DATA PEMBAYARAN</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Pembayaran Pelanggan</h3>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode Bayar</th>
                                <th>Kode Sewa</th>
                                <th>Data Penyewa</th>
                                <th>Tanggal Pembayaran</th>
                                <th>Metode</th>
                                <th>Jenis</th>
                                <th>Nominal</th>
                                <th>Bukti Transfer</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($datapembayaran)) : ?>
                                <?php $no = 1; ?>

                                <?php foreach ($datapembayaran as $row) : ?>
                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td>
                                            <?= htmlspecialchars($row['kode_bayar']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['kode_sewa']); ?>
                                        </td>

                                        <td>
                                            <strong>
                                                <?= htmlspecialchars($row['nm_lngkp076']); ?>
                                            </strong>
                                            <br>
                                            <?= htmlspecialchars($row['no_hp076']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['tgl_wkt_byr']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['mtode_byr']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['jns_byr']); ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format($row['nominal'], 0, ',', '.'); ?>
                                        </td>

                                        <td class="text-center">
                                            <?php if (!empty($row['ft_byr'])) : ?>

                                                <a href="<?= base_url($row['ft_byr']); ?>"
                                                   target="_blank"
                                                   class="btn btn-info btn-sm">
                                                    <i class="fa fa-image"></i>
                                                    Lihat Bukti
                                                </a>

                                            <?php else : ?>

                                                <span class="badge badge-secondary">
                                                    Tidak Ada Bukti
                                                </span>

                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <?php if ($row['sttus_byr'] == 'Menunggu') : ?>

                                                <span class="badge badge-warning">
                                                    Menunggu
                                                </span>

                                            <?php elseif ($row['sttus_byr'] == 'Verifikasi') : ?>

                                                <span class="badge badge-success">
                                                    Verifikasi
                                                </span>

                                            <?php elseif ($row['sttus_byr'] == 'Ditolak') : ?>

                                                <span class="badge badge-danger">
                                                    Ditolak
                                                </span>

                                            <?php else : ?>

                                                <span class="badge badge-secondary">
                                                    <?= htmlspecialchars($row['sttus_byr']); ?>
                                                </span>

                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <?php if ($row['sttus_byr'] == 'Menunggu') : ?>

                                                <a href="<?= base_url('Sewa_C/verifikasi_pembayaran/' . $row['kode_bayar']); ?>"
                                                class="btn btn-success btn-sm"
                                                onclick="return confirm('Verifikasi pembayaran ini?')">
                                                    <i class="fas fa-check"></i> Verifikasi
                                                </a>

                                                <a href="<?= base_url('Sewa_C/tolak_pembayaran/' . $row['kode_bayar']); ?>"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Tolak bukti pembayaran ini?')">
                                                    <i class="fas fa-times"></i> Tolak
                                                </a>

                                            <?php else : ?>

                                                <span class="text-muted">Sudah diperiksa</span>

                                            <?php endif; ?>
                                        </td>

                                        </tr>
                                        <?php endforeach; ?>

                            <?php else : ?>

                                <tr>
                                    <td colspan="10" class="text-center">
                                        Belum ada data pembayaran.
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
