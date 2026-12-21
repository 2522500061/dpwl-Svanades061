<?php
class Kembali_M extends Model
{
    public function daftar_kembali()
    {
        $sql = "SELECT s.kode_sewa, s.tgl_mulai, s.tgl_selesai, s.status_sewa, p.nm_lngkp061 AS nm_lngkp, p.no_hp061 AS no_hp,
                (SELECT GROUP_CONCAT(DISTINCT CONCAT(m2.no_plat, ' - ', m2.nm_mobil) SEPARATOR '<br>')
                 FROM pilih pl2 JOIN mobil m2 ON pl2.no_plat = m2.no_plat
                 WHERE pl2.kode_sewa = s.kode_sewa) AS daftar_mobil,
                b.kode_bayar, b.tgl_wkt_byr, b.jns_byr, b.sttus_byr AS status_byr,
                k.*
                FROM sewa s
                JOIN penyewa p ON s.user_plg = p.user_plg061
                LEFT JOIN bayar b ON b.kode_sewa = s.kode_sewa AND b.kode_bayar = (SELECT MAX(b2.kode_bayar) FROM bayar b2 WHERE b2.kode_sewa = s.kode_sewa)
                LEFT JOIN kembali k ON k.kode_bayar = b.kode_bayar
                WHERE s.status_sewa = 'Lunas'
                ORDER BY s.tgl_selesai DESC";
        $stmt = $this->db->prepare($sql);
        if(!$stmt){
            die("SQL Error di Kembali_M: " . $this->db->error);
        }
        $stmt->execute();
        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $hasil;
    }
}
?>