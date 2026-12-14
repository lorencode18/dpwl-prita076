
<div class="container-fluid py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="font-weight-bold">Daftar Pembayaran</h2>
            <p class="text-muted">
                Silakan pilih transaksi sewa yang akan dibayar.
            </p>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>No</th>
                        <th>Kode Sewa</th>
                        <th>Mobil</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($dtsewa)) { ?>
                        <?php $no = 1; ?>

                        <?php foreach ($dtsewa as $row) { ?>
                            <tr>
                                <td><?= $no++ ?></td>

                                <td>
                                    <?= htmlspecialchars($row['kode_sewa']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['nm_mobil']) ?>
                                </td>

                                <td>
                                    <?= date('d-m-Y', strtotime($row['tgl_mulai'])) ?>
                                </td>

                                <td>
                                    <?= date('d-m-Y', strtotime($row['tgl_selesai'])) ?>
                                </td>

                                <td>
                                    <?php if ($row['status_sewa'] == 'Diajukan') { ?>

                                        <span class="badge badge-warning">
                                            Menunggu Verifikasi Sewa
                                        </span>

                                    <?php } elseif ($row['status_sewa'] == 'Verifikasi') { ?>

                                        <?php if (empty($row['sttus_byr'])) { ?>

                                            <span class="badge badge-secondary">
                                                Belum Dibayar
                                            </span>

                                        <?php } elseif ($row['sttus_byr'] == 'Menunggu') { ?>

                                            <span class="badge badge-warning">
                                                Menunggu Verifikasi
                                            </span>

                                        <?php } elseif ($row['sttus_byr'] == 'Verifikasi') { ?>

                                            <span class="badge badge-success">
                                                Terverifikasi
                                            </span>

                                        <?php } elseif ($row['sttus_byr'] == 'Ditolak') { ?>

                                            <span class="badge badge-danger">
                                                Ditolak
                                            </span>

                                        <?php } ?>

                                    <?php } ?>
                                </td>

                                <td>
                                    <?php if ($row['status_sewa'] == 'Diajukan') { ?>

                                        <button type="button"
                                            class="btn btn-secondary btn-sm" disabled>
                                            Menunggu Verifikasi
                                        </button>

                                    <?php } elseif ($row['status_sewa'] == 'Verifikasi') { ?>

                                        <?php if (empty($row['sttus_byr'])) { ?>

                                            <a href="<?= base_url('Bayar_C/pembayaran/' . $row['kode_sewa']) ?>"
                                                class="btn btn-success btn-sm">
                                                Bayar
                                            </a>

                                        <?php } elseif ($row['sttus_byr'] == 'Menunggu') { ?>

                                            <button type="button"
                                                class="btn btn-secondary btn-sm" disabled>
                                                Menunggu Verifikasi
                                            </button>

                                        <?php } elseif ($row['sttus_byr'] == 'Verifikasi') { ?>

                                            <button type="button"
                                                class="btn btn-success btn-sm" disabled>
                                                Terverifikasi
                                            </button>

                                        <?php } elseif ($row['sttus_byr'] == 'Ditolak') { ?>

                                            <a href="<?= base_url('Bayar_C/pembayaran/' . $row['kode_sewa']) ?>"
                                                class="btn btn-danger btn-sm">
                                                Upload Ulang
                                            </a>

                                        <?php } ?>

                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada transaksi yang dapat dibayar.
                            </td>
                        </tr>

                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
