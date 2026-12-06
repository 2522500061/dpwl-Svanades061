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
                AND sewa.status_sewa IN ('Diajukan', 'Verifikasi')";
        $hasil = $this->db->query($sql);
        return $hasil->fetch_all(MYSQLI_ASSOC);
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
}
?>