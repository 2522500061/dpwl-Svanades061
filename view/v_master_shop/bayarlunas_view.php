<!-- Page Header Start -->
<div class="container-fluid bg-secondary mb-5">
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 150px">
        <h1 class="font-weight-semi-bold text-uppercase mb-3">Pembayaran (Pelunasan) Sewa Mobil</h1>
        <div class="d-inline-flex">
            <p class="m-0"><a href="<?= base_url('c_shop/Shopping/index') ?>">Home</a></p>
            <p class="m-0 px-2">-</p>
            <p class="m-0">Pembayaran Pelunasan</p>
        </div>
    </div>
</div>
<!-- Page Header End -->

<?php
// Hitung DP 10% & Sisa, sesuai gambar
$total = $dtbayar['total_sewa'];
$dp    = $total * 10 / 100;
$sisa  = $total - $dp;
?>

<!-- Pembayaran Pelunasan Start -->
<div class="container-fluid pt-5">
    <div class="row px-xl-5">
        <div class="col-lg-12">
            <h4 class="text-center mb-1">Pembayaran (Pelunasan) Sewa Mobil</h4>
            <p class="text-center text-muted mb-4">Silakan lakukan pembayaran pelunasan dan upload bukti transfer.</p>
        </div>

        <!-- Kiri : Ringkasan Transaksi -->
        <div class="col-lg-6 mb-5">
            <div class="card">
                <div class="card-header bg-secondary">
                    <h6 class="m-0 font-weight-semi-bold">Ringkasan Transaksi</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td>Kode Sewa</td>
                            <td>: <b><?= $dtbayar['kode_sewa'] ?></b></td>
                        </tr>
                        <tr>
                            <td>Nama Penyewa</td>
                            <td>: <?= $dtbayar['nama_penyewa'] ?></td>
                        </tr>
                        <tr>
                            <td>Nomor HP</td>
                            <td>: <?= $dtbayar['no_hp'] ?></td>
                        </tr>
                        <tr>
                            <td>Tanggal Mulai</td>
                            <td>: <?= $dtbayar['tgl_mulai'] ?></td>
                        </tr>
                        <tr>
                            <td>Tanggal Selesai</td>
                            <td>: <?= $dtbayar['tgl_selesai'] ?></td>
                        </tr>
                        <tr>
                            <td>Waktu Pengambilan</td>
                            <td>: <?= $dtbayar['wkt_ambil'] ?></td>
                        </tr>
                        <tr>
                            <td>Mobil</td>
                            <td>: <?= $dtbayar['nm_mobil'] ?> (<?= $dtbayar['no_plat'] ?>)</td>
                        </tr>
                        <tr>
                            <td><b>Total Biaya Sewa</b></td>
                            <td>: <b>Rp <?= number_format($total, 0, ',', '.') ?></b></td>
                        </tr>
                        <tr>
                            <td>DP (10%)</td>
                            <td>: Rp <?= number_format($dp, 0, ',', '.') ?></td>
                        </tr>
                        <tr>
                            <td><b>Sisa Pembayaran</b></td>
                            <td>: <b>Rp <?= number_format($sisa, 0, ',', '.') ?></b></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Kanan : Upload Bukti Pembayaran -->
        <div class="col-lg-6 mb-5">
            <div class="card">
                <div class="card-header bg-success">
                    <h6 class="m-0 text-white font-weight-semi-bold">Upload Bukti Pembayaran</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <b>Informasi Pembayaran</b><br>
                        Silakan transfer pelunasan sewa sesuai dengan jumlah yang tertera di formulir.<br>
                        <b>No. Rek Mandiri : 166982938678</b>
                    </div>

                    <form action="<?= base_url('c_shop/Bayar_C/SimpanLunas') ?>" method="post" enctype="multipart/form-data">
                        <!-- Data hidden buat dikirim ke SimpanLunas() -->
                        <input type="hidden" name="kode_sewa" value="<?= $dtbayar['kode_sewa'] ?>">
                        <input type="hidden" name="total_sewa" value="<?= $total ?>">
                        <input type="hidden" name="bayar" value="<?= $sisa ?>">
                        <input type="hidden" name="sisa" value="0">

                        <div class="form-group">
                            <label>Nominal Pembayaran Pelunasan</label>
                            <input type="text" class="form-control" value="Rp <?= number_format($sisa, 0, ',', '.') ?>" readonly>
                        </div>

                        <div class="form-group">
                            <label>Metode Pembayaran</label>
                            <select name="metode_bayar" class="form-control" required>
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="Transfer Mandiri">Transfer Mandiri</option>
                                <option value="Cash">Cash</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Bukti Transfer</label>
                            <input type="file" name="bukti_transfer" class="form-control-file" accept=".jpg,.jpeg,.png,.pdf" required>
                            <small class="text-muted">Format: JPG, JPEG, PNG, PDF. Maksimal 2 MB.</small>
                        </div>

                        <button type="submit" class="btn btn-success btn-block font-weight-semi-bold">
                            <i class="fa fa-upload"></i> Kirim Bukti Pembayaran
                        </button>
                        <a href="<?= base_url('c_shop/Bayar_C/DaftarPembayaran') ?>" class="btn btn-light btn-block">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Pembayaran Pelunasan End -->