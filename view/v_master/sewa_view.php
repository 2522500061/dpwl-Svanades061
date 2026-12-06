<!-- Isi doang, sidebar + header pake punya template -->
<div class="content-wrapper">
  <section class="content-header">
    <h1>DATA SEWA</h1>
  </section>
  <section class="content">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Daftar Transaksi Sewa</h3></div>
      <div class="card-body">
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
            <?php $no = 1; foreach($sewa as $s) { ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= $s['kode_sewa'] ?></td>
              <td>
                Mulai:<br><b><?= date('d M Y', strtotime($s['tgl_mulai'])) ?></b><br><br>
                Selesai:<br><b><?= date('d M Y', strtotime($s['tgl_selesai'])) ?></b>
              </td>
              <td><?= $s['wkt_ambil'] ? date('d M Y H:i', strtotime($s['wkt_ambil'])) : '-' ?></td>
              <td>
                <b><?= $s['nama_penyewa'] ?? '-' ?></b><br>
                <?= $s['user_plg'] ?>
              </td>
              <td><?= $s['list_mobil'] ?></td>
              <td>
                <?php if($s['status_sewa'] == 'Diajukan') { ?>
                  <span class="badge badge-warning">Diajukan</span>
                <?php } else { ?>
                  <span class="badge badge-success">Verifikasi</span>
                <?php } ?>
              </td>
              <td>
                <?php if($s['status_sewa'] == 'Diajukan') { ?>
                  <a href="<?= base_url('c_shop/Sewa_C/verifikasi/'.$s['kode_sewa']) ?>" onclick="return confirm('Apakah Anda yakin ingin memverifikasi transaksi ini?')" class="btn btn-success btn-sm">Verifikasi</a>
                <?php } else { ?>
                  <a href="<?= base_url('c_shop/Sewa_C/batal_verifikasi/'.$s['kode_sewa']) ?>" onclick="return confirm('Apakah Anda yakin ingin membatalkan verifikasi ini?')" class="btn btn-danger btn-sm">Batal Verifikasi</a>
                <?php } ?>
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>