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

    public function SimpanPembayaran($data, $nama = null, $wa = null, $alamat = null, $metode = null)
    {
        if (is_string($data)) {
            return $this->buat_kode_bayar();
        }

        $sql = "INSERT INTO bayar (kode_bayar, tgl_wkt_byr, ft_byr, mtode_byr, jns_byr, nominal, sttus_byr, tgl_wkt_ver, kode_sewa)
                VALUES ('".$data['kode_bayar']."', '".$data['tgl_wkt_byr']."', '".$data['ft_byr']."', '".$data['mtode_byr']."', '".$data['jns_byr']."', '".$data['nominal']."', '".$data['sttus_byr']."', NULL, '".$data['kode_sewa']."')";
        $hasil = $this->db->query($sql);
        if (!$hasil) {
            return false;
        }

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

    public function ver_bayar($kode_bayar)
    {
        $cek = $this->db->query("SELECT * FROM bayar WHERE kode_bayar = '$kode_bayar'")->fetch_assoc();
        if (!$cek) return false;

        $tgl_ver = date('Y-m-d H:i:s');
        $sql = "UPDATE bayar SET sttus_byr = 'Lunas', tgl_wkt_ver = ? WHERE kode_bayar = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ss", $tgl_ver, $kode_bayar);
        $hasil = $stmt->execute();
        $stmt->close();

        if ($cek['jns_byr'] == 'Pelunasan') {
            $this->UpdateStatusSewa($cek['kode_sewa'], 'Lunas');
        }

        return $hasil;
    }

    // ===== INI YANG BARU - BUAT KWITANSI, UDAH BISA TRANSMISI, NGGAK ERROR LAGI =====
    // FUNGSI BANTU - CARI KOLOM TRANSMISI APAPUN NAMANYA, BIAR NGGAK PERLU NEBAK
    private function ambilTransmisi($row)
    {
        // Cek semua nama kolom transmisi yang mungkin ada di tabel mobil kakak
        foreach (['jns_transmisi', 'transmisi', 'jenis_transmisi', 'tipe_transmisi', 'transmisi_mobil', 'jns_transmisi061', 'transmisi061'] as $kolom) {
            if (!empty($row[$kolom])) return $row[$kolom];
        }
        return '-';
    }

    public function dataKwitansi($kode_bayar)
    {
        // PAKAI mobil.* BIAR APAPUN NAMA KOLOM TRANSMISINYA, TETEP KEAMBIL, NGGAK ERROR
        $sql = "SELECT bayar.*, sewa.*, penyewa.nm_lngkp061 AS nama_penyewa, penyewa.no_hp061 AS no_hp,
                mobil.*, pilih.no_plat
                FROM bayar, sewa, penyewa, pilih, mobil
                WHERE bayar.kode_sewa = sewa.kode_sewa
                AND penyewa.user_plg061 = sewa.user_plg
                AND sewa.kode_sewa = pilih.kode_sewa
                AND pilih.no_plat = mobil.no_plat
                AND bayar.kode_bayar = '$kode_bayar'
                LIMIT 1";
        $hasil = $this->db->query($sql);
        if (!$hasil) return null;
        $row = $hasil->fetch_assoc();
        if ($row) $row['jns_transmisi'] = $this->ambilTransmisi($row);
        return $row;
    }

    public function dataKwitansiBySewa($kode_sewa)
    {
        $sql = "SELECT bayar.*, sewa.*, penyewa.nm_lngkp061 AS nama_penyewa, penyewa.no_hp061 AS no_hp,
                mobil.*, pilih.no_plat
                FROM bayar, sewa, penyewa, pilih, mobil
                WHERE bayar.kode_sewa = sewa.kode_sewa
                AND penyewa.user_plg061 = sewa.user_plg
                AND sewa.kode_sewa = pilih.kode_sewa
                AND pilih.no_plat = mobil.no_plat
                AND bayar.kode_sewa = '$kode_sewa'
                ORDER BY bayar.kode_bayar DESC
                LIMIT 1";
        $hasil = $this->db->query($sql);
        if (!$hasil) return null;
        $row = $hasil->fetch_assoc();
        if ($row) $row['jns_transmisi'] = $this->ambilTransmisi($row);
        return $row;
    }

    public function listMobilKwitansi($kode_sewa)
    {
        // SAMA, PAKAI mobil.* BIAR NGGAK ERROR LAGI
        $sql = "SELECT pilih.no_plat, mobil.*
                FROM pilih, mobil
                WHERE pilih.no_plat = mobil.no_plat
                AND pilih.kode_sewa = '$kode_sewa'";
        $hasil = $this->db->query($sql);
        if (!$hasil) return [];
        $rows = $hasil->fetch_all(MYSQLI_ASSOC);
        // Isi jns_transmisi nya otomatis dari kolom manapun yang ketemu
        foreach ($rows as &$r) {
            $r['jns_transmisi'] = $this->ambilTransmisi($r);
        }
        return $rows;
    }
    // ===== SAMPAI SINI BUAT KWITANSI =====
}
?>