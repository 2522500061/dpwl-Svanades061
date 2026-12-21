<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">DATA PENGEMBALIAN</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Data Pengembalian</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Daftar Transaksi Pengembalian Mobil</h3>
        </div>
        <div class="card-body">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>No.</th>
                <th>Kode Sewa</th>
                <th>Data Penyewa</th>
                <th>Mobil yang Disewa</th>
                <th>Status Bayar</th>
                <th>Status Pengembalian</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if(!empty($dtkembali)): ?>
                <?php $no = 1; foreach($dtkembali as $k): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td>
                    <b><?= $k['kode_sewa'] ?></b><br>
                    <small><?= date('d M Y', strtotime($k['tgl_mulai'])) ?> s/d <?= date('d M Y', strtotime($k['tgl_selesai'])) ?></small>
                  </td>
                  <td>
                    <?= $k['nm_lngkp'] ?><br>
                    <small><?= $k['no_hp'] ?></small>
                  </td>
                  <td><?= $k['daftar_mobil'] ?></td>
                  <td>
                    <!-- INI YANG DIBENERIN KAK - PATOKAN KE status_sewa, BUKAN KE status_byr LAGI -->
                    <!-- SOALNYA SW00001 NGGAK ADA DI TABEL BAYAR, MAKANYA TADI MUNCUL - -->
                    <!-- KALAU status_sewa NYA UDAH Lunas, YA PASTI Lunas, NGGAK USAH NGECEK BAYAR LAGI -->
                    <?php if(($k['status_sewa'] ?? '') == 'Lunas' || in_array($k['status_byr'] ?? '', ['Lunas', 'Terverifikasi'])): ?>
                      <span class="badge bg-success">Lunas</span>
                    <?php elseif(!empty($k['status_byr'])): ?>
                      <span class="badge bg-warning"><?= $k['status_byr'] ?></span>
                    <?php else: ?>
                      <span class="badge bg-warning">-</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if(!empty($k['stts_blk']) && $k['stts_blk'] == 'Dikembalikan'): ?>
                      <span class="badge bg-success">Sudah Dikembalikan</span><br>
                      <small><?= date('d-m-Y H:i', strtotime($k['tgl_wkt_blk'])) ?></small>
                    <?php else: ?>
                      <span class="badge bg-warning">Belum Dikembalikan</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if(empty($k['stts_blk']) || $k['stts_blk'] != 'Dikembalikan'): ?>
                      <a href="<?= base_url('c_master/Kembali_C/proses/'.$k['kode_bayar']) ?>" class="btn btn-sm btn-primary">
                        <i class="fas fa-check"></i> Proses Pengembalian
                      </a>
                    <?php else: ?>
                      <span class="badge bg-secondary">Selesai</span>
                    <?php endif; ?>
                  </td>
                </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="7" class="text-center">Belum ada data pengembalian. Belum ada sewa yang Lunas.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>