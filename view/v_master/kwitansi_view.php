<!DOCTYPE html>
<html>
<head>
<title>Bukti Pembayaran <?= $b['kode_bayar'] ?? '-' ?></title>
<style>
  body{background:#f2f2f2; font-family:Arial; margin:0; padding:20px;}
  .kertas{background:#fff; max-width:700px; margin:auto; padding:30px; border:1px solid #ddd;}
  h2,h4{text-align:center; margin:2px;}
  .judul{font-size:11px; letter-spacing:2px; color:#666;}
  hr{border:1px solid #007bff;}
  .info{width:100%; font-size:14px;}
  .info td{padding:4px;}
  table.mobil{width:100%; border-collapse:collapse; margin-top:10px; font-size:14px;}
  table.mobil th, table.mobil td{border:1px solid #ddd; padding:8px; text-align:left;}
  table.mobil th{background:#f8f9fa;}
  .footer{text-align:center; margin-top:15px; font-size:13px;}
  .btn{padding:8px 15px; border:none; border-radius:4px; color:#fff; cursor:pointer; text-decoration:none; display:inline-block; font-size:14px;}
  .btn-print{background:#007bff;}
  .btn-back{background:#6c757d;}
  @media print{ .no-print{display:none;} body{background:#fff; padding:0;} }
</style>
</head>
<body>
<div class="kertas">
  <h2>RENTAL MOBIL</h2>
  <h4 class="judul">BUKTI PEMBAYARAN</h4><hr>

  <b style="color:#007bff; font-size:13px;">INFORMASI PEMBAYARAN</b>
  <table class="info">
    <tr><td width="180">Kode Pembayaran</td><td>: <?= $b['kode_bayar'] ?? '-' ?></td></tr>
    <tr><td>Kode Sewa</td><td>: <?= $b['kode_sewa'] ?? '-' ?></td></tr>
    <tr><td>Nama Penyewa</td><td>: <?= $b['nama_penyewa'] ?? $b['nm_lngkp'] ?? '-' ?></td></tr>
    <tr><td>Jenis Pembayaran</td><td>: <?= $b['jns_byr'] ?? '-' ?></td></tr>
    <tr><td>Metode Pembayaran</td><td>: <?= $b['mtode_byr'] ?? '-' ?></td></tr>
    <tr><td>Nominal</td><td>: <b>Rp <?= number_format($b['nominal'] ?? 0, 0, ',', '.') ?></b></td></tr>
    <tr><td>Tanggal Pembayaran</td><td>: <?= !empty($b['tgl_wkt_byr']) ? date('d-m-Y H:i', strtotime($b['tgl_wkt_byr'])) : '-' ?></td></tr>
  </table>

  <br><b style="color:#007bff; font-size:13px;">MOBIL YANG DISEWA</b>
  <table class="mobil">
    <tr><th>No.</th><th>No. Plat</th><th>Nama Mobil</th><th>Jenis Transmisi</th></tr>
    <?php $no=1; foreach(($list_mobil ?? [$b]) as $m): ?>
    <?php if(empty($m['no_plat'])) continue; ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $m['no_plat'] ?? '-' ?></td>
      <td><?= $m['nm_mobil'] ?? '-' ?></td>
      <td><?= $m['jns_transmisi'] ?? $m['transmisi'] ?? '-' ?></td>
    </tr>
    <?php endforeach; ?>
  </table>

  <p class="footer">Terima kasih telah menggunakan layanan kami.<br><b>RENTAL MOBIL</b></p>

  <div style="text-align:center;" class="no-print">
    <button class="btn btn-print" onclick="window.print()">Cetak Bukti Pembayaran</button>
    <!-- INI YANG DIBENERIN KAK - DARI window.history.back() JADI LINK LANGSUNG KE DATA PEMBAYARAN -->
    <!-- Soalnya kwitansi kebuka di tab baru, history.back() nya nggak jalan, makanya nggak bisa diklik -->
    <a href="<?= base_url('c_shop/Sewa_C/data_bayar') ?>" class="btn btn-back">Kembali</a>
  </div>
</div>
</body>
</html>