<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>DATA SEWA</h1>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">

      <!-- TABEL DAFTAR TRANSAKSI SEWA -->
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
              <?php if (!empty($sewa)) : ?>
                <?php $no = 1; foreach ($sewa as $s) : ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $s['kode_sewa'] ?></td>
                  <td>
                    Mulai:<br><b><?= date('d M Y', strtotime($s['tgl_mulai'])) ?></b><br><br>
                    Selesai:<br><b><?= date('d M Y', strtotime($s['tgl_selesai'])) ?></b>
                  </td>
                  <td><?= !empty($s['wkt_ambil']) ? date('d M Y H:i', strtotime($s['wkt_ambil'])) : '-' ?></td>
                  <td>
                    <b><?= $s['nama_penyewa'] ?? '-' ?></b><br>
                    <?= $s['user_plg'] ?>
                  </td>
                  <td><?= $s['list_mobil'] ?? '-' ?></td>
                  <td>
                    <?php if ($s['status_sewa'] == 'Diajukan') : ?>
                      <span class="badge badge-warning">Diajukan</span>
                    <?php else : ?>
                      <span class="badge badge-success"><?= $s['status_sewa'] ?></span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if ($s['status_sewa'] == 'Diajukan') : ?>
                      <a href="<?= base_url('?url=c_shop/Sewa_C/verifikasi/' . $s['kode_sewa']) ?>" 
                         onclick="return confirm('Apakah Anda yakin ingin memverifikasi transaksi ini?')" 
                         class="btn btn-success btn-sm">Verifikasi</a>
                    <?php else : ?>
                      <a href="<?= base_url('?url=c_shop/Sewa_C/batal_verifikasi/' . $s['kode_sewa']) ?>" 
                         onclick="return confirm('Apakah Anda yakin ingin membatalkan verifikasi ini?')" 
                         class="btn btn-warning btn-sm">Batal Verifikasi</a>
                    <?php endif; ?>

                    <a href="<?= base_url('?url=c_shop/Sewa_C/admin_hapus/' . $s['kode_sewa']) ?>" 
                       onclick="return confirm('Yakin ingin menghapus transaksi ini?')" 
                       class="btn btn-danger btn-sm">Hapus</a>
                  </td>
                </tr>
                <?php endforeach; ?>
              <?php else : ?>
                <tr>
                  <td colspan="8" class="text-center">Belum ada data transaksi sewa.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </section>
</div>