
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">DATA PEMBAYARAN</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="#">Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Data PEMBAYARAN
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">

                        <div class="card-header">
                            <h3 class="card-title">
                                Daftar Transaksi Pembayaran
                            </h3>
                        </div>

                        <div class="card-body">
                            <table class="table table-bordered table-striped">

                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Kode Pembayaran</th>
                                        <th>Data Penyewa</th>
                                        <th>Mobil yang disewa</th>
                                        <th>Status bayar</th>
                                        <th>Bukti Pembayaran</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php if (!empty($dtbayar)) : ?>

                                        <?php $no = 1; ?>

                                        <?php foreach ($dtbayar as $s) : ?>

                                            <tr>
                                                <td><?= $no++ ?></td>

                                                <td>
                                                    <?= htmlspecialchars($s['kode_bayar']) ?>
                                                    <br>
                                                    <?= date('d M Y', strtotime($s['tgl_wkt_byr'])) ?>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars($s['nm_lngkp']) ?>
                                                    <br>
                                                    <?= htmlspecialchars($s['no_hp']) ?>
                                                </td>

                                                <td>
                                                    <?= nl2br(
                                                        htmlspecialchars(
                                                            str_replace(
                                                                '<br>',
                                                                "\n",
                                                                $s['daftar_mobil']
                                                            )
                                                        )
                                                    ) ?>
                                                </td>

                                                <td>
                                                    <span class="badge badge-warning">
                                                        <?= htmlspecialchars($s['sttus_byr']) ?>
                                                    </span>

                                                    <br>

                                                    <?php if ($s['jns_byr'] == 'DP') : ?>

                                                        <?= 'DP : Rp. ' . number_format($s['dp'], 0, ',', '.') ?>

                                                    <?php elseif ($s['jns_byr'] == 'Pelunasan') : ?>

                                                        <?= 'Pelunasan : Rp. ' . number_format($s['sisa'], 0, ',', '.') ?>

                                                    <?php endif; ?>
                                                </td>

                                                <!-- Bukti Pembayaran -->
                                                <td>
                                                    <?php if (!empty($s['ft_byr'])) : ?>

                                                        <a href="<?= base_url($s['ft_byr']) ?>"
                                                           target="_blank">

                                                            <img src="<?= base_url($s['ft_byr']) ?>"
                                                                 width="100"
                                                                 height="70"
                                                                 style="object-fit: cover; border-radius: 5px;">

                                                        </a>

                                                    <?php else : ?>

                                                        <span class="badge badge-secondary">
                                                            Belum ada bukti
                                                        </span>

                                                    <?php endif; ?>
                                                </td>

                                                <!-- Aksi -->
                                                <td>

                                                    <?php if ($s['sttus_byr'] == 'Menunggu Verifikasi') : ?>

                                                        <a href="<?= base_url('Bayar_C/verifikasi_bayar/' . $s['kode_bayar']) ?>"
                                                            class="btn btn-success btn-sm"
                                                            onclick="return confirm('Apakah Anda yakin ingin memverifikasi transaksi ini?')">

                                                            <i class="fas fa-check"></i>
                                                            Verifikasi

                                                        </a>

                                                    <?php elseif ($s['sttus_byr'] == 'Lunas') : ?>

                                                        <button class="btn btn-secondary btn-sm" disabled>
                                                            Verifikasi Bayar Selesai
                                                        </button>

                                                    <?php else : ?>

                                                        <button class="btn btn-secondary btn-sm" disabled>
                                                            Belum Dapat Diverifikasi
                                                        </button>

                                                    <?php endif; ?>

                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    <?php else : ?>

                                        <tr>
                                            <td colspan="6" class="text-center">
                                                Belum ada data pembayaran.
                                            </td>
                                        </tr>

                                    <?php endif; ?>

                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
