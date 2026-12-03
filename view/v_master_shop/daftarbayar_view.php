<div class="container-fluid py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="font-weight-bold">Daftar Pembayaran Sewa</h2>
            <p class="text-muted">Pilih transaksi sewa untuk melakukan pembayaran DP.</p>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Riwayat Transaksi Sewa</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Kode Sewa</th>
                                <th>Nama Penyewa</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($dtsewa)) : ?>
                                <?php $no = 1; foreach ($dtsewa as $row) : ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><strong><?= htmlspecialchars($row['kode_sewa']) ?></strong></td>
                                        <td><?= htmlspecialchars($row['nm_lngkp066'] ?? '') ?></td>
                                        <td><?= date('d M Y', strtotime($row['tgl_mulai'])) ?></td>
                                        <td><?= date('d M Y', strtotime($row['tgl_selesai'])) ?></td>
                                        <td>
                                            <a href="<?= base_url('Bayar_C/pembayaran/' . $row['kode_sewa']) ?>" 
                                               class="btn btn-sm btn-success">
                                                Bayar DP
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Belum ada data transaksi sewa.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>