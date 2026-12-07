<!-- Page Header Start -->
<div class="container-fluid bg-secondary mb-5">
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 150px">
        <h1 class="font-weight-semi-bold text-uppercase mb-3">Daftar Pembayaran</h1>
        <div class="d-inline-flex">
            <p class="m-0"><a href="<?= base_url() ?>">Home</a></p>
            <p class="m-0 px-2">/</p>
            <p class="m-0">Daftar Pembayaran</p>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Riwayat Penyewaan Start -->
<div class="container-fluid pt-2 pb-5">
    <div class="container">
        <h4 class="font-weight-semi-bold mb-4">Riwayat Penyewaan</h4>

        <div class="table-responsive">
            <table class="table table-bordered text-left mb-0">
                <thead class="bg-white text-dark">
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
                <tbody class="bg-secondary">
                    <?php if (!empty($dtsewa)) : ?>
                        <?php $no = 1; foreach ($dtsewa as $row) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['kode_sewa']) ?></td>
                                <td>
                                    <strong>Mulai:</strong><br>
                                    <?= date('d M Y', strtotime($row['tgl_mulai'])) ?><br><br>
                                    <strong>Selesai:</strong><br>
                                    <?= date('d M Y', strtotime($row['tgl_selesai'])) ?>
                                </td>
                                <td>
                                    <?php 
                                    $wkt = $row['wkt_ambil'] ?? ($row['waktu_pengambilan'] ?? '');
                                    echo !empty($wkt) ? date('d M Y H:i', strtotime($wkt)) : '-'; 
                                    ?>
                                </td>
                                <td>
                                    <?= !empty($row['mobil_disewa']) ? $row['mobil_disewa'] : '-' ?>
                                </td>
                                <td>
                                    <?php 
                                    $status = $row['status_sewa'] ?? ($row['status'] ?? 'Verifikasi');
                                    $badgeColor = ($status == 'Verifikasi') ? 'badge-success' : 'badge-warning';
                                    ?>
                                    <span class="badge <?= $badgeColor ?> px-2 py-1" style="background-color: #28a745; color: #fff;">
                                        <?= htmlspecialchars($status) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= base_url('Bayar_C/pembayaran/' . $row['kode_sewa']) ?>" 
                                       class="btn btn-sm btn-success" style="background-color: #28a745; border-color: #28a745; color: #fff;">
                                        <i class="fas fa-money-bill-wave mr-1"></i> Pembayaran
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data riwayat penyewaan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Riwayat Penyewaan End -->