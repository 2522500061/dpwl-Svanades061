<?php
class Bayar_C extends Controller
{
    public function DaftarPembayaran()
    {
        $email = $this->session->userdata('EmailPlg');
        if (!$email) {
            echo "<script>
                alert('Silakan login terlebih dahulu');
                window.history.back();
            </script>";
            exit;
        }

        $sewa_m  = $this->load->model('m_shop/Sewa_M');
        $bayar_m = $this->load->model('m_shop/Bayar_M');

        $dt['dtsewa']      = $bayar_m->dataPembayaran($email);
        $dt['dtkeranjang'] = $sewa_m->DataKeranjang($email);

        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop', $dt);
        $this->load->view('v_master_shop/daftarbayar_view', $dt);
        $this->load->view('layoutshop/footershop', $dt);
    }

    public function checkout()
    {
        $email = $this->session->userdata('EmailPlg');
        if (!$email) {
            echo "<script>
                alert('Silakan login terlebih dahulu');
                window.history.back();
            </script>";
            exit;
        }

        $sewa_m  = $this->load->model('m_shop/Sewa_M');
        $bayar_m = $this->load->model('m_shop/Bayar_M');

        $dt['dtkeranjang'] = $sewa_m->DataKeranjang($email);
        $dt['total'] = 0;
        if (is_array($dt['dtkeranjang'])) {
            foreach ($dt['dtkeranjang'] as $item) {
                $dt['total'] += $item->harga * $item->qty;
            }
        } else {
            $dt['dtkeranjang'] = [];
        }

        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop', $dt);
        $this->load->view('v_master_shop/checkout', $dt);
        $this->load->view('layoutshop/footershop', $dt);
    }

    public function prosesBayar()
    {
        $email  = $this->session->userdata('EmailPlg');
        $metode = $_POST['metode'] ?? '';
        $nama   = $_POST['nama'] ?? '';
        $wa     = $_POST['wa'] ?? '';
        $alamat = $_POST['alamat'] ?? '';

        if (empty($metode)) {
            echo "<script>
                alert('Pilih metode pembayaran dulu!');
                window.history.back();
            </script>";
            exit;
        }

        $bayar_m = $this->load->model('m_shop/Bayar_M');
        $sewa_m  = $this->load->model('m_shop/Sewa_M');

        $kode = $bayar_m->simpanPembayaran($email, $nama, $wa, $alamat, $metode);
        $sewa_m->hapusSemuaKeranjang($email);

        $dt['kode']   = $kode;
        $dt['metode'] = $metode;
        $dt['nama']   = $nama;
        $dt['dtkeranjang'] = []; // Biar headershop nggak error

        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop', $dt);
        $this->load->view('v_master_shop/sukses', $dt);
        $this->load->view('layoutshop/footershop', $dt);
    }

    public function pembayaran($kode_sewa)
    {
        $email = $this->session->userdata('EmailPlg');
        if (!$email) {
            echo "<script>
                alert('Silakan login terlebih dahulu');
                window.history.back();
            </script>";
            exit;
        }

        $bayar_m = $this->load->model('m_shop/Bayar_M');
        $sewa_m  = $this->load->model('m_shop/Sewa_M');

        $dt['dtbayar']     = $bayar_m->dataPembayaranByKode($kode_sewa);
        $dt['dtkeranjang'] = $sewa_m->DataKeranjang($email);
        $dt['total_sewa']  = $dt['dtbayar']['total_sewa'];
        $dt['kode_sewa']   = $kode_sewa;

        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop', $dt);
        $this->load->view('v_master_shop/bayar_view', $dt);
        $this->load->view('layoutshop/footershop', $dt);
    }

    // ===== INI YANG DIBENERIN TOTAL - BIAR FILE PNG NGGAK DITOLAK LAGI =====
    public function simpan_bayar()
    {
        $user = $this->session->userdata('EmailPlg');
        if (!$user) {
            echo "<script>alert('Silahkan login terlebih dahulu'); window.location.href='" . base_url('Login_C') . "'</script>";
            return;
        }

        $kode_sewa = $_POST['kode_sewa'];
        $sewa = $this->load->model('m_shop/Bayar_M');

        // INI YANG DIBENERIN: cari file dari semua nama yang mungkin di form
        // Soalnya di form bisa namanya flt_byr, ft_byr, bukti, atau bukti_transfer
        $file = null;
        foreach (['flt_byr', 'ft_byr', 'bukti', 'bukti_transfer', 'file_bukti', 'bukti_bayar'] as $nama_input) {
            if (isset($_FILES[$nama_input]) && !empty($_FILES[$nama_input]['name'])) {
                $file = $_FILES[$nama_input];
                break;
            }
        }
        if (!$file) {
            echo "<script>alert('Pilih bukti transfer dulu!'); window.history.back();</script>";
            return;
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
            echo "<script>alert('File harus JPG, JPEG, atau PNG'); window.history.back();</script>";
            return;
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            echo "<script>alert('Ukuran file maksimal 2 MB'); window.history.back();</script>";
            return;
        }

        $mime = mime_content_type($file['tmp_name']);
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/jpg'])) {
            echo "<script>alert('File yang diunggah bukan gambar yang valid'); window.history.back();</script>";
            return;
        }

        $nama_file = 'BYR_' . uniqid() . '.' . $ext;
        $folder = 'upload/pembayaran/';

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        if (!move_uploaded_file($file['tmp_name'], $folder . $nama_file)) {
            echo "<script>alert('Gagal mengunggah bukti pembayaran'); window.history.back();</script>";
            return;
        }

        $nominal = str_replace(['Rp.', 'Rp', ' ', ',', '.'], '', $_POST['nominal']);
        // INI YANG DIBENERIN: nama kolom disamain sama tabel bayar di phpMyAdmin
        // tgl_byr -> tgl_wkt_byr, flt_byr -> ft_byr, status_byr -> sttus_byr, ktg_byr dihapus, ditambah mtode_byr
        $data = [
            'kode_bayar'  => $sewa->buat_kode_bayar(),
            'tgl_wkt_byr' => date('Y-m-d H:i:s'),
            'ft_byr'      => $nama_file,
            'mtode_byr'   => $_POST['metode'] ?? 'Transfer Bank',
            'jns_byr'     => 'DP',
            'nominal'     => $nominal,
            'sttus_byr'   => 'Menunggu Verifikasi',
            'tgl_wkt_ver' => null,
            'kode_sewa'   => $kode_sewa
        ];

        if ($sewa->simpanPembayaran($data)) {
            echo "<script>alert('Bukti pembayaran berhasil dikirim'); window.location.href='" . base_url('c_shop/Bayar_C/DaftarPembayaran') . "'</script>";
        } else {
            unlink($folder . $nama_file);
            echo "<script>alert('Gagal menyimpan pembayaran'); window.history.back();</script>";
        }
    }
    // ===== SAMPAI SINI =====

    // DIBENERIN, DITAMBAHIN $kode_sewa
    public function pelunasan($kode_sewa = null)
    {
        // Cek login pelanggan
        $email = $this->session->userdata('EmailPlg');
        if (!$email) {
            echo "<script>
                alert('Silahkan login terlebih dahulu');
                window.history.back();
            </script>";
            exit;
        }

        if (!$kode_sewa) {
            $kode_sewa = $_POST['kode_sewa'] ?? '';
        }

        $sewa_m  = $this->load->model('m_shop/Sewa_M');
        $bayar_m = $this->load->model('m_shop/Bayar_M');

        $dt['kubyr']   = $bayar_m->buat_kode_bayar();
        $dt['dtbayar'] = $bayar_m->dataPembayaranByKode($kode_sewa);
        $dt['utbayar'] = $bayar_m->databayar($email);

        $total = 0;
        if (!empty($dt['dtbayar'])) {
            $total = $dt['dtbayar']['total_sewa'];
        } else {
            foreach ($dt['utbayar'] as $row) {
                $total = $total + $row['hrg_sewa'] * $row['n_hari'];
            }
        }

        $dt['total_sewa']  = $total;
        $dt['kode_sewa']   = $kode_sewa;
        $dt['dp']          = $total * (30 / 100);
        $dt['sisa']        = $total - $dt['dp'];
        // INI YANG DIBENERIN, DARI datakeranjang JADI dtkeranjang
        $dt['dtkeranjang'] = $sewa_m->DataKeranjang($email);

        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop', $dt);
        $this->load->view('v_master_shop/bayarlunas_view', $dt);
        $this->load->view('layoutshop/footershop', $dt);
    }

    // ===== INI JUGA DIBENERIN - SAMA KAYAK simpan_bayar =====
    public function simpanLunas($kode_sewa = null)
    {
        $user = $this->session->userdata('EmailPlg');
        if (!$user) {
            echo "<script>alert('Silahkan login terlebih dahulu'); window.location.href='" . base_url('Login_C') . "'</script>";
            return;
        }

        if (!$kode_sewa) {
            $kode_sewa = $_POST['kode_sewa'] ?? '';
        }

        $sewa = $this->load->model('m_shop/Bayar_M');

        $file = null;
        foreach (['flt_byr', 'ft_byr', 'bukti', 'bukti_transfer', 'file_bukti', 'bukti_bayar'] as $nama_input) {
            if (isset($_FILES[$nama_input]) && !empty($_FILES[$nama_input]['name'])) {
                $file = $_FILES[$nama_input];
                break;
            }
        }
        if (!$file) {
            echo "<script>alert('Pilih bukti transfer dulu!'); window.history.back();</script>";
            return;
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
            echo "<script>alert('File harus JPG, JPEG, atau PNG'); window.history.back();</script>";
            return;
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            echo "<script>alert('Ukuran file maksimal 2 MB'); window.history.back();</script>";
            return;
        }

        $mime = mime_content_type($file['tmp_name']);
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/jpg'])) {
            echo "<script>alert('File yang diunggah bukan gambar yang valid'); window.history.back();</script>";
            return;
        }

        $nama_file = 'BYR_' . uniqid() . '.' . $ext;
        $folder = 'upload/pembayaran/';

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        if (!move_uploaded_file($file['tmp_name'], $folder . $nama_file)) {
            echo "<script>alert('Gagal mengunggah bukti pembayaran'); window.history.back();</script>";
            return;
        }

        $sisa = str_replace(['Rp.', 'Rp', ' ', ',', '.'], '', $_POST['nominal'] ?? $_POST['bayar'] ?? '0');
        $data = [
            'kode_bayar'  => $sewa->buat_kode_bayar(),
            'tgl_wkt_byr' => date('Y-m-d H:i:s'),
            'ft_byr'      => $nama_file,
            'mtode_byr'   => $_POST['metode'] ?? 'Transfer Bank',
            'jns_byr'     => 'Pelunasan',
            'nominal'     => $sisa,
            'sttus_byr'   => 'Menunggu Verifikasi',
            'tgl_wkt_ver' => null,
            'kode_sewa'   => $kode_sewa
        ];

        if ($sewa->simpanPembayaran($data)) {
            echo "<script>alert('Bukti pembayaran berhasil dikirim'); window.location.href='" . base_url('c_shop/Bayar_C/DaftarPembayaran') . "'</script>";
        } else {
            unlink($folder . $nama_file);
            echo "<script>alert('Gagal menyimpan pembayaran'); window.history.back();</script>";
        }
    }

    // ===== INI YANG BARU, SESUAI SLIDE - ADMIN VERIFIKASI PELUNASAN =====
    public function verifikasi_bayar($kode_bayar)
    {
        $sewa = $this->load->model('m_shop/Bayar_M');
        // INI YANG DIBENERIN, DARI verifikasi_bayar JADI ver_bayar
        // Soalnya di Bayar_M.php namanya ver_bayar, sesuai slide terakhir
        $hasil = $sewa->ver_bayar($kode_bayar);

        if ($hasil) {
            echo "<script>
                alert('Status transaksi berhasil diperbarui!');
                window.location.href = '" . base_url('c_shop/Sewa_C/data_bayar') . "';
            </script>";
        } else {
            echo "<script>
                alert('Gagal memperbarui status transaksi!');
                window.location.href = '" . base_url('c_shop/Sewa_C/data_bayar') . "';
            </script>";
        }
        exit;
    }
    // ===== SAMPAI SINI =====
}
?>