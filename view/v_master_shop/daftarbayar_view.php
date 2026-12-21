<!-- Page Header Start -->
<div class="container-fluid bg-secondary mb-5">
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 150px">
        <h1 class="font-weight-semi-bold text-uppercase mb-3">DAFTAR PEMBAYARAN</h1>
        <div class="d-inline-flex">
            <p class="m-0"><a href="">Home</a></p>
            <p class="m-0 px-2">-</p>
            <p class="m-0">Daftar Pembayaran</p>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Daftar Pembayaran Start -->
<div class="container-fluid pt-5">
    <div class="row px-xl-5">
        <div class="col-lg-12 table-responsive mb-5">
            <h4 class="mb-3">Riwayat Penyewaan</h4>
            <table class="table table-bordered text-center mb-0">
                <thead class="bg-secondary text-dark">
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
                <tbody>
                    <?php $no = 1; foreach($dtsewa as $s): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $s['kode_sewa'] ?></td>
                        <td>
                            Mulai: <?= $s['tgl_mulai'] ?><br>
                            Selesai: <?= $s['tgl_selesai'] ?>
                        </td>
                        <td><?= $s['wkt_ambil'] ?></td>
                        <!-- INI YANG DIGANTI 1 - BIAR MOBILNYA 2 BARIS, KAYAK DOSEN -->
                        <td style="text-align:left"><?= $s['list_mobil'] ?? ($s['no_plat'] . ' - ' . $s['nm_mobil']) ?></td>
                        <td>
                            <span class="badge badge-success"><?= $s['status_sewa'] ?></span>
                        </td>
                        <td>
                            <!-- ===== INI YANG DIGANTI 2 - AKSI JADI 2 TOMBOL, KAYAK DOSEN ===== -->
                            <?php if($s['status_sewa'] == 'Verifikasi'): ?>
                                <a href="<?= base_url('c_shop/Bayar_C/pembayaran/'.$s['kode_sewa']) ?>" class="btn btn-dark btn-sm btn-block mb-1">Pembayaran</a>
                                <button class="btn btn-danger btn-sm btn-block" disabled>Pelunasan</button>
                            <?php elseif($s['status_sewa'] == 'DP'): ?>
                                <button class="btn btn-dark btn-sm btn-block mb-1" disabled>🔒 Pembayaran</button>
                                <a href="<?= base_url('c_shop/Bayar_C/pelunasan/'.$s['kode_sewa']) ?>" class="btn btn-danger btn-sm btn-block">Pelunasan</a>
                            <?php elseif($s['status_sewa'] == 'Lunas'): ?>
                                <button class="btn btn-dark btn-sm btn-block mb-1" disabled>🔒 Pembayaran</button>
                                <button class="btn btn-danger btn-sm btn-block mb-1" disabled>Pelunasan</button>
                                <!-- INI YANG BARU KAK - PAS UDAH Lunas, MUNCUL CETAK KWITANSI KAYAK DOSEN -->
                                <a href="<?= base_url('c_shop/Bayar_C/cetak_kwitansi_sewa/'.$s['kode_sewa']) ?>" target="_blank" class="btn btn-success btn-sm btn-block">✔ Cetak Kwitansi</a>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm" disabled>Menunggu Verifikasi</button>
                            <?php endif; ?>
                            <!-- ===== SAMPAI SINI ===== -->
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($dtsewa)): ?>
                    <tr><td colspan="7">Belum ada riwayat penyewaan</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Daftar Pembayaran End -->