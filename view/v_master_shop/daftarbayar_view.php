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
                        <td><?= $s['nm_mobil'] ?> (<?= $s['no_plat'] ?>)</td>
                        <td>
                            <span class="badge badge-success"><?= $s['status_sewa'] ?></span>
                        </td>
                        <td>
                            <?php if($s['status_sewa'] == 'Verifikasi'): ?>
                                <a href="<?= base_url('c_shop/Bayar_C/pembayaran/'.$s['kode_sewa']) ?>" class="btn btn-success btn-sm">Pembayaran</a>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm" disabled>Menunggu Verifikasi</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Daftar Pembayaran End -->