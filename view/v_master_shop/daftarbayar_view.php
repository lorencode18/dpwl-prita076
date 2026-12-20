
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h2>DAFTAR PEMBAYARAN</h2>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Riwayat Penyewaan</h5>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Kode Sewa</th>
                                    <th>Tanggal Sewa</th>
                                    <th>Waktu Pengambilan</th>
                                    <th>Mobil yang Disewa</th>
                                    <th>Status Sewa</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (!empty($dtsewa)) : ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($dtsewa as $row) : ?>

                                        <tr>

                                            <td><?= $no++ ?></td>

                                            <td>
                                                <?= htmlspecialchars($row['kode_sewa']) ?>
                                            </td>

                                            <td>
                                                <small>
                                                    <b>Mulai:</b><br>
                                                    <?= date('d M Y', strtotime($row['tgl_mulai'])) ?>

                                                    <br><br>

                                                    <b>Selesai:</b><br>
                                                    <?= date('d M Y', strtotime($row['tgl_selesai'])) ?>
                                                </small>
                                            </td>

                                            <td>
                                                <?= !empty($row['wkt_ambil'])
                                                    ? date('d M Y H:i', strtotime($row['wkt_ambil']))
                                                    : '-' ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row['no_plat']) ?>
                                                -
                                                <?= htmlspecialchars($row['nm_mobil']) ?>
                                            </td>

                                            <!-- Status Sewa -->
                                            <td>
                                                <?php if ($row['status_sewa'] == 'Verifikasi') : ?>

                                                    <span class="badge badge-success">
                                                        Verifikasi
                                                    </span>

                                                <?php elseif ($row['status_sewa'] == 'DP') : ?>

                                                    <span class="badge badge-success">
                                                        DP
                                                    </span>

                                                <?php elseif ($row['status_sewa'] == 'Lunas') : ?>

                                                    <span class="badge badge-success">
                                                        Lunas
                                                    </span>

                                                <?php else : ?>

                                                    <span class="badge badge-secondary">
                                                        <?= htmlspecialchars($row['status_sewa']) ?>
                                                    </span>

                                                <?php endif; ?>
                                            </td>

                                            <!-- Aksi -->
                                            <td>

                                                <?php if ($row['status_sewa'] == 'Verifikasi') : ?>

                                                    <a href="<?= base_url('Bayar_C/pembayaran/' . $row['kode_sewa']) ?>"
                                                        class="btn btn-success btn-sm">
                                                        <i class="fas fa-money-bill-wave"></i>
                                                        Pembayaran
                                                    </a>

                                                <?php elseif ($row['status_sewa'] == 'DP') : ?>

                                                    <button type="button"
                                                        class="btn btn-secondary btn-sm"
                                                        disabled>
                                                        <i class="fas fa-lock"></i>
                                                        Pembayaran
                                                    </button>

                                                    <br><br>

                                                    <a href="<?= base_url('Bayar_C/pelunasan/' . $row['kode_sewa']) ?>"
                                                        class="btn btn-danger btn-sm">
                                                        <i class="fas fa-money-bill-wave"></i>
                                                        Pelunasan
                                                    </a>

                                                <?php elseif ($row['status_sewa'] == 'Lunas') : ?>

                                                    <button type="button"
                                                        class="btn btn-secondary btn-sm"
                                                        disabled>
                                                        <i class="fas fa-lock"></i>
                                                        Pembayaran
                                                    </button>

                                                    <br><br>

                                                    <button type="button"
                                                        class="btn btn-secondary btn-sm"
                                                        disabled>
                                                        <i class="fas fa-lock"></i>
                                                        Pelunasan
                                                    </button>

                                                <?php endif; ?>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else : ?>

                                    <tr>
                                        <td colspan="7" class="text-center">
                                            Belum ada riwayat penyewaan.
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>
    </section>

</div>
