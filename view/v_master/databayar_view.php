<?php
$dataBayar = $dataBayar ?? $dtbayar ?? $dtBayar ?? $data_bayar ?? $bayar ?? [];
?>
<!-- Content Wrapper -->
<div class="content-wrapper">
  <section class="content-header">
    <h1>DATA PEMBAYARAN</h1>
    <ol class="breadcrumb">
      <li><a href="<?= base_url('Admin_C') ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active">Data Pembayaran</li>
    </ol>
  </section>

  <section class="content">
    <div class="box">
      <div class="box-header">
        <h3 class="box-title">Daftar Transaksi Pembayaran</h3>
      </div>
      <div class="box-body table-responsive">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No.</th>
              <th>Kode Pembayaran</th>
              <th>Data Penyewa</th>
              <th>Mobil yang disewa</th>
              <th>Status bayar</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach ($dataBayar as $b) : ?>
            <tr>
              <td><?= $no++ ?></td>
              <td>
                <?= $b['kode_bayar'] ?? '-' ?><br>
                <small><?= date('d M Y', strtotime($b['tgl_wkt_byr'] ?? 'now')) ?></small>
              </td>
              <td>
                <?= $b['nama_penyewa'] ?? '-' ?><br>
                <small><?= $b['no_hp'] ?? '' ?></small>
              </td>
              <td>
                <?= $b['no_plat'] ?? '' ?> - <?= $b['nm_mobil'] ?? '-' ?>
              </td>
              <td>
                <!-- INI YANG DIGANTI - Lunas KUNING PAKAI WARNA LANGSUNG, BIAR PASTI KUNING KAYAK DOSEN -->
                <?php $status_tampil = ($b['sttus_byr'] == 'Terverifikasi' || $b['sttus_byr'] == 'Lunas') ? 'Lunas' : ($b['sttus_byr'] ?? '-'); ?>
                <span style="background:#f39c12; color:#fff; padding:2px 8px; border-radius:3px; font-size:12px;"><?= $status_tampil ?></span><br>
                <small><?= $b['jns_byr'] ?? '' ?> : Rp <?= number_format($b['nominal'] ?? 0, 0, ',', '.') ?></small>
              </td>
              <td>
                <?php if (($b['sttus_byr'] ?? '') == 'Menunggu Verifikasi') : ?>
                  <a href="<?= base_url('c_shop/Bayar_C/verifikasi_bayar/' . $b['kode_bayar']) ?>" class="btn btn-success btn-xs" onclick="return confirm('Verifikasi pembayaran ini?')">Verifikasi Bayar Selesai</a>
                <?php else : ?>
                  <button class="btn btn-default btn-xs" disabled>Verifikasi Bayar Selesai</button><br>
                  <!-- INI YANG BARU KAK - TOMBOL HIJAU CETAK KWITANSI KAYAK DOSEN -->
                  <a href="<?= base_url('c_shop/Bayar_C/cetak_kwitansi/' . $b['kode_bayar']) ?>" target="_blank" class="btn btn-success btn-xs" style="margin-top:5px;">✔ Cetak Kwitansi</a>
                <?php endif; ?>
                <!-- LIHAT BUKTI UDAH DIHAPUS, KARENA DOSEN NGGAK ADA -->
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($dataBayar)) : ?>
            <tr><td colspan="6" class="text-center">Belum ada data pembayaran</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>