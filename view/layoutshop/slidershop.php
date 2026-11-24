<!-- Slider Start -->
<div id="header-carousel" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner">
        <?php if (!empty($dtmobil)) : ?>
            <?php $no = 0; foreach ($dtmobil as $m) : ?>
                <div class="carousel-item <?= ($no == 0) ? 'active' : ''; ?>" style="height: 410px;">
                    <img class="img-fluid" src="<?= base_url('img/' . ($m['ft_depan'] ?? 'Depan_BN_1234_A.jpg')); ?>" alt="<?= htmlspecialchars($m['nm_mobil'] ?? ''); ?>" style="object-fit: cover; width: 100%; height: 100%;">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-3" style="max-width: 700px;">
                            <h4 class="text-light text-uppercase font-weight-medium mb-3">
                                Rp <?= number_format($m['hrg_hari'], 0, ',', '.'); ?> / Hari
                            </h4>
                            <h3 class="display-4 text-white font-weight-semi-bold mb-4">
                                <?= htmlspecialchars($m['nm_mobil']); ?>
                            </h3>
                            <a href="<?= base_url('?url=Shopping/detail/' . rawurlencode($m['no_plat'])); ?>" class="btn btn-light py-2 px-3">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            <?php $no++; endforeach; ?>
        <?php else : ?>
            <div class="carousel-item active" style="height: 410px;">
                <img class="img-fluid" src="<?= base_url('img/Depan_BN_1234_A.jpg'); ?>" alt="Rental Mobil">
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                    <div class="p-3" style="max-width: 700px;">
                        <h4 class="text-light text-uppercase font-weight-medium mb-3">Sewa Mobil Terbaik</h4>
                        <h3 class="display-4 text-white font-weight-semi-bold mb-4">Pilihan Armada Lengkap</h3>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <a class="carousel-control-prev" href="#header-carousel" data-slide="prev">
        <div class="btn btn-dark" style="width: 45px; height: 45px;">
            <span class="carousel-control-prev-icon mb-n2"></span>
        </div>
    </a>
    <a class="carousel-control-next" href="#header-carousel" data-slide="next">
        <div class="btn btn-dark" style="width: 45px; height: 45px;">
            <span class="carousel-control-next-icon mb-n2"></span>
        </div>
    </a>
</div>
<!-- Slider End -->