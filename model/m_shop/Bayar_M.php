<?php
class Bayar_M extends Model
{
    public function buat_kode_bayar()
    {
        $sql = "SELECT MAX(CAST(SUBSTRING(kode_bayar, 3) AS UNSIGNED)) AS nomor FROM bayar";
        $data = $this->db->query($sql)->fetch_assoc();
        $nomor = ($data['nomor'] ?? 0) + 1;
        return "BY" . str_pad($nomor, 5, "0", STR_PAD_LEFT);
    }

    // ===== INI YANG DIBENERIN - BIAR 1 KODE SEWA CUMA 1 BARIS, KAYAK DOSEN =====
    public function databyr($email)
    {
        $sql = "SELECT sewa.*, mobil.nm_mobil, pilih.hrg_sewa AS total_sewa, pilih.n_hari, pilih.no_plat,
                penyewa.nm_lngkp061 AS nama_penyewa, penyewa.nm_lngkp061 AS nm_lngkp061, penyewa.nm_lngkp061 AS nama, penyewa.no_hp061 AS no_hp
                FROM sewa, pilih, mobil, penyewa
                WHERE sewa.kode_sewa = pilih.kode_sewa
                AND pilih.no_plat = mobil.no_plat
                AND penyewa.user_plg061 = sewa.user_plg
                AND sewa.user_plg = '$email'
                AND sewa.status_sewa IN ('Diajukan', 'Verifikasi', 'DP', 'Lunas')";
        $hasil = $this->db->query($sql);
        $rows = $hasil->fetch_all(MYSQLI_ASSOC);

        // INI YANG DITAMBAH - KELOMPOKIN PER KODE SEWA
        // Biar kalau 1 sewa ada 2 mobil, tetap jadi 1 baris aja, mobilnya ditumpuk
        $data = [];
        foreach ($rows as $row) {
            $kode = $row['kode_sewa'];
            if (!isset($data[$kode])) {
                $data[$kode] = $row;
                $data[$kode]['list_mobil'] = $row['no_plat'] . ' - ' . $row['nm_mobil'];
            } else {
                $data[$kode]['list_mobil'] .= '<br>' . $row['no_plat'] . ' - ' . $row['nm_mobil'];
            }
        }
        return array_values($data);
    }
    // ===== SAMPAI SINI =====

    public function dataPembayaran($email)
    {
        return $this->databyr($email);
    }

    public function dataPembayaranByKode($kode_sewa)
    {
        $sql = "SELECT sewa.*, mobil.nm_mobil, pilih.hrg_sewa AS total_sewa, pilih.n_hari, pilih.no_plat,
                penyewa.nm_lngkp061 AS nama_penyewa, penyewa.nm_lngkp061 AS nm_lngkp061, penyewa.nm_lngkp061 AS nama, penyewa.no_hp061 AS no_hp
                FROM sewa, pilih, mobil, penyewa
                WHERE sewa.kode_sewa = pilih.kode_sewa
                AND pilih.no_plat = mobil.no_plat
                AND penyewa.user_plg061 = sewa.user_plg
                AND sewa.kode_sewa = '$kode_sewa'";
        $hasil = $this->db->query($sql);
        return $hasil->fetch_assoc();
    }

    public function databayar($email)
    {
        return $this->databyr($email);
    }

    // ===== INI YANG DIBENERIN TOTAL - DISESUAIIN SAMA TABEL bayar YANG ASLI =====
    public function SimpanPembayaran($data, $nama = null, $wa = null, $alamat = null, $metode = null)
    {
        // Kalau dipanggil dari prosesBayar() yang kirim 5 parameter
        if (is_string($data)) {
            return $this->buat_kode_bayar();
        }

        // Kalau dipanggil dari simpan_bayar() / simpanLunas() yang kirim array
        // NAMA KOLOM UDAH DISAMAIN SAMA PHPMYADMIN:
        // tgl_byr -> tgl_wkt_byr, flt_byr -> ft_byr, status_byr -> sttus_byr, ktg_byr -> mtode_byr
        $sql = "INSERT INTO bayar (kode_bayar, tgl_wkt_byr, ft_byr, mtode_byr, jns_byr, nominal, sttus_byr, tgl_wkt_ver, kode_sewa)
                VALUES ('".$data['kode_bayar']."', '".$data['tgl_wkt_byr']."', '".$data['ft_byr']."', '".$data['mtode_byr']."', '".$data['jns_byr']."', '".$data['nominal']."', '".$data['sttus_byr']."', NULL, '".$data['kode_sewa']."')";
        $hasil = $this->db->query($sql);
        if (!$hasil) {
            return false;
        }

        // INI YANG BARU - HABIS SIMPAN, STATUS SEWA LANGSUNG DIUBAH
        // Kalau jns_byr = DP, status sewa jadi DP
        // Kalau jns_byr = Pelunasan, status sewa jadi Lunas
        if ($data['jns_byr'] == 'DP') {
            $this->UpdateStatusSewa($data['kode_sewa'], 'DP');
        } else if ($data['jns_byr'] == 'Pelunasan') {
            $this->UpdateStatusSewa($data['kode_sewa'], 'Lunas');
        }

        return true;
    }

    public function SimpanLunas($data, $kode_sewa)
    {
        return $this->SimpanPembayaran($data);
    }

    public function UpdateStatusSewa($kode_sewa, $status)
    {
        $sql = "UPDATE sewa SET status_sewa = '$status' WHERE kode_sewa = '$kode_sewa'";
        return $this->db->query($sql);
    }
    // ===== SAMPAI SINI =====

    // ===== INI YANG DIBENERIN - BIAR STATUSNYA Lunas, KAYAK DOSEN, BUKAN Terverifikasi =====
    public function ver_bayar($kode_bayar)
    {
        // Ambil dulu data bayarnya, biar tau ini DP atau Pelunasan
        $cek = $this->db->query("SELECT * FROM bayar WHERE kode_bayar = '$kode_bayar'")->fetch_assoc();
        if (!$cek) return false;

        // YANG DIGANTI CUMA INI KAK - DARI Terverifikasi JADI Lunas
        $sql = "UPDATE bayar SET sttus_byr = 'Lunas', tgl_wkt_ver = NOW() WHERE kode_bayar = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $kode_bayar);
        $hasil = $stmt->execute();
        $stmt->close();

        // Kalau yang diverifikasi itu Pelunasan, status sewa jadi Lunas
        // Kalau DP, status sewa tetap DP
        if ($cek['jns_byr'] == 'Pelunasan') {
            $this->UpdateStatusSewa($cek['kode_sewa'], 'Lunas');
        }

        return $hasil;
    }
    // ===== SAMPAI SINI =====
}
?>