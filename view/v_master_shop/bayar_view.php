<!-- Page Header Start -->
<div class="container-fluid bg-secondary mb-5">
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 150px">
        <h1 class="font-weight-semi-bold text-uppercase mb-3">Pembayaran Sewa Mobil</h1>
        <div class="d-inline-flex">
            <p class="m-0"><a href="">Home</a></p>
            <p class="m-0 px-2">-</p>
            <p class="m-0">Pembayaran</p>
        </div>
    </div>
</div>
<!-- Page Header End -->

<?php
$dp = $total_sewa * 30 / 100;
$sisa = $total_sewa - $dp;
?>

<div class="container-fluid pt-5">
    <div class="row px-xl-5">
        <!-- KIRI : RINGKASAN TRANSAKSI -->
        <div class="col-lg-7 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h5 class="m-0 font-weight-bold">Ringkasan Transaksi</h5>
                </div>
                <div class="card-body p-4">
                    <table class="table table-borderless mb-0">
                        <tr><td width="40%">Kode Sewa</td><td>: <?= $dtbayar['kode_sewa'] ?></td></tr>
                        <tr><td>Nama Penyewa</td><td>: <?= $dtbayar['nama_penyewa'] ?? '-' ?></td></tr>
                        <tr><td>Nomor HP</td><td>: <?= $dtbayar['no_hp'] ?? '-' ?></td></tr>
                        <tr><td>Tanggal Mulai</td><td>: <?= date('d M Y', strtotime($dtbayar['tgl_mulai'])) ?></td></tr>
                        <tr><td>Tanggal Selesai</td><td>: <?= date('d M Y', strtotime($dtbayar['tgl_selesai'])) ?></td></tr>
                        <tr><td>Waktu Pengambilan</td><td>: <?= $dtbayar['wkt_ambil'] ?></td></tr>
                        <tr><td>Mobil</td><td>: <?= $dtbayar['nm_mobil'] ?> (<?= $dtbayar['no_plat'] ?>)</td></tr>
                        <tr class="border-top"><td><b>Total Biaya Sewa</b></td><td><b>: Rp <?= number_format($total_sewa, 0, ',', '.') ?></b></td></tr>
                        <tr><td>DP (30%)</td><td>: Rp <?= number_format($dp, 0, ',', '.') ?></td></tr>
                        <tr><td>Sisa Pembayaran</td><td>: Rp <?= number_format($sisa, 0, ',', '.') ?></td></tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- KANAN : UPLOAD BUKTI -->
        <div class="col-lg-5 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-success text-white text-center py-3">
                    <h5 class="m-0 font-weight-bold">Upload Bukti Pembayaran</h5>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-info small">
                        <b>Informasi Pembayaran</b><br>
                        Silakan transfer DP sebesar 30% dari total biaya sewa sesuai nominal yang tertera.<br>
                        No. Rek Mandiri : 10202202382878.
                    </div>

                    <form action="<?= base_url('c_shop/Bayar_C/simpan_bayar') ?>" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="kode_sewa" value="<?= $kode_sewa ?>">
                        <input type="hidden" name="total_sewa" value="<?= $total_sewa ?>">

                        <div class="form-group">
                            <label>Nominal Pembayaran DP</label>
                            <input type="text" class="form-control bg-light" name="nominal" value="Rp <?= number_format($dp, 0, ',', '.') ?>" readonly>
                        </div>

                        <div class="form-group">
                            <label>Metode Pembayaran</label>
                            <select name="metode" class="form-control">
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="Tunai">Tunai</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Bukti Transfer</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="bukti" name="bukti" accept="image/*" required>
                                <label class="custom-file-label" for="bukti">Choose File</label>
                            </div>
                            <small class="text-muted">Format JPG, PNG, JPEG, maks 2MB</small>
                        </div>

                        <button type="submit" class="btn btn-success btn-block font-weight-bold py-2">Kirim Bukti Pembayaran</button>

                        <!-- TOMBOL KEMBALI - INI YANG TADI HILANG -->
                        <a href="<?= base_url('c_shop/Bayar_C/DaftarPembayaran') ?>" class="btn btn-outline-secondary btn-block mt-2">← Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('bukti').addEventListener('change', function(e){
    var fileName = e.target.files[0].name;
    e.target.nextElementSibling.innerText = fileName;
});
</script>