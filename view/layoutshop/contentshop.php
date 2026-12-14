
<!-- Products Start -->
<div class="container-fluid pt-5">
    <div class="row px-xl-5 pb-3">

        <?php
        // Mengambil status mobil dari database
        $statusMobil = [];

        if (!empty($dtmobil)) {
            foreach ($dtmobil as $dataMobil) {
                $statusMobil[$dataMobil['no_plat']] = $dataMobil['status_unit'];
            }
        }
        ?>

        <!-- Mobil Avanza -->
        <?php
        $statusAvanza = isset($statusMobil['BN 1555 XY'])
            ? $statusMobil['BN 1555 XY']
            : 'Tidak Tersedia';
        ?>

        <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
            <div class="card product-item border-0 mb-4">

                <div class="card-header product-img position-relative overflow-hidden bg-transparent border p-0">
                   <img class="img-fluid w-100" src="<?= base_url('img/DepanBN 1555 XY.jpg'); ?>" alt="Avanza">
                </div>

                <div class="card-body border-left border-right text-center p-0 pt-4 pb-3">
                    <h6 class="text-truncate mb-3">Avanza</h6>

                    <div class="d-flex justify-content-center">
                        <h6>Rp250.000/hari</h6>
                    </div>

                    <?php if ($statusAvanza == 'Tersedia') : ?>
                        <span class="badge badge-success">Tersedia</span>
                    <?php else : ?>
                        <span class="badge badge-danger">Tidak Tersedia</span>
                    <?php endif; ?>
                </div>

                <div class="card-footer d-flex justify-content-between bg-light border">

                    <a href="<?= base_url('Shopping/detail/BN 1555 XY'); ?>" class="btn btn-sm text-dark p-0">
                        <i class="fas fa-eye text-danger mr-1"></i>View Detail
                    </a>

                    <?php if ($statusAvanza == 'Tersedia') : ?>
                        <a href="<?= base_url('Sewa_C/simpan/BN 1555 XY'); ?>" class="btn btn-sm text-dark p-0">
                            <i class="fas fa-shopping-cart text-info mr-1"></i>Pilih Sewa
                        </a>
                    <?php else : ?>
                        <button type="button" class="btn btn-sm text-muted p-0" disabled>
                            <i class="fas fa-ban mr-1"></i>Tidak Tersedia
                        </button>
                    <?php endif; ?>

                </div>
            </div>
        </div>


        <!-- Mobil BMW 320i -->
        <?php
        $statusBMW = isset($statusMobil['BN 1888 AB'])
            ? $statusMobil['BN 1888 AB']
            : 'Tidak Tersedia';
        ?>

        <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
            <div class="card product-item border-0 mb-4">

                <div class="card-header product-img position-relative overflow-hidden bg-transparent border p-0">
                    <img class="img-fluid w-100" src="<?= base_url('img/DepanBN 1888 AB.jpg'); ?>" alt="BMW 320i">
                </div>

                <div class="card-body border-left border-right text-center p-0 pt-4 pb-3">
                    <h6 class="text-truncate mb-3">BMW 320i</h6>

                    <div class="d-flex justify-content-center">
                        <h6>Rp800.000/hari</h6>
                    </div>

                    <?php if ($statusBMW == 'Tersedia') : ?>
                        <span class="badge badge-success">Tersedia</span>
                    <?php else : ?>
                        <span class="badge badge-danger">Tidak Tersedia</span>
                    <?php endif; ?>
                </div>

                <div class="card-footer d-flex justify-content-between bg-light border">

                    <a href="<?= base_url('Shopping/detail/BN 1888 AB'); ?>" class="btn btn-sm text-dark p-0">
                        <i class="fas fa-eye text-danger mr-1"></i>View Detail
                    </a>

                    <?php if ($statusBMW == 'Tersedia') : ?>
                        <a href="<?= base_url('Sewa_C/simpan/BN 1888 AB'); ?>" class="btn btn-sm text-dark p-0">
                            <i class="fas fa-shopping-cart text-info mr-1"></i>Pilih Sewa
                        </a>
                    <?php else : ?>
                        <button type="button" class="btn btn-sm text-muted p-0" disabled>
                            <i class="fas fa-ban mr-1"></i>Tidak Tersedia
                        </button>
                    <?php endif; ?>

                </div>
            </div>
        </div>


        <!-- Mobil Porsche 911 GT3 RS -->
        <?php
        $statusPorsche = isset($statusMobil['BN 1999 GT'])
            ? $statusMobil['BN 1999 GT']
            : 'Tidak Tersedia';
        ?>

        <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
            <div class="card product-item border-0 mb-4">

                <div class="card-header product-img position-relative overflow-hidden bg-transparent border p-0">
                    <img class="img-fluid w-100" src="<?= base_url('img/DepanBN 1999 GT.png'); ?>" alt="Porsche">
                </div>

                <div class="card-body border-left border-right text-center p-0 pt-4 pb-3">
                    <h6 class="text-truncate mb-3">Porsche 911 GT3 RS</h6>

                    <div class="d-flex justify-content-center">
                        <h6>Rp1.000.000/hari</h6>
                    </div>

                    <?php if ($statusPorsche == 'Tersedia') : ?>
                        <span class="badge badge-success">Tersedia</span>
                    <?php else : ?>
                        <span class="badge badge-danger">Tidak Tersedia</span>
                    <?php endif; ?>
                </div>

                <div class="card-footer d-flex justify-content-between bg-light border">

                    <a href="<?= base_url('Shopping/detail/BN 1999 GT'); ?>" class="btn btn-sm text-dark p-0">
                        <i class="fas fa-eye text-danger mr-1"></i>View Detail
                    </a>

                    <?php if ($statusPorsche == 'Tersedia') : ?>
                        <a href="<?= base_url('Sewa_C/simpan/BN 1999 GT'); ?>" class="btn btn-sm text-dark p-0">
                            <i class="fas fa-shopping-cart text-info mr-1"></i>Pilih Sewa
                        </a>
                    <?php else : ?>
                        <button type="button" class="btn btn-sm text-muted p-0" disabled>
                            <i class="fas fa-ban mr-1"></i>Tidak Tersedia
                        </button>
                    <?php endif; ?>

                </div>
            </div>
        </div>

    </div>
</div>
<!-- Products End -->
