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

        $cekdata = $this->load->model('m_shop/sewa_M');
        $sewa = $this->load->model('m_shop/Bayar_M');

        $dt['dtsewa'] = $sewa->dataPembayaran($email);
        $dt['dtkeranjang'] = $cekdata->DataKeranjang($this->session->userdata('EmailPlg'));

        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop', $dt);
        $this->load->view('v_master_shop/daftarbayar_view', $dt);
        $this->load->view('layoutshop/footershop', $dt);
    }

    public function pembayaran($kode_sewa)
    {
        // cek login pelanggan
        $email = $this->session->userdata('EmailPlg');
        if (!$email) {
            echo "<script>
            alert('Silakan login terlebih dahulu');
            window.history.back();
            </script>";
            exit;
        }

        $sewa = $this->load->model('m_shop/Bayar_M');
        $cekdata = $this->load->model('m_shop/sewa_M');

        $dt['dtbayar'] = $sewa->dataPembayaranByKode($kode_sewa);
        $dt['dtkeranjang'] = $cekdata->DataKeranjang($this->session->userdata('EmailPlg'));

        // hitung total sewa
        $dt['total_sewa'] = $dt['dtbayar']['total_sewa'];
        $dt['kode_sewa'] = $kode_sewa;

        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop', $dt);
        $this->load->view('v_master_shop/bayar_view', $dt);
        $this->load->view('layoutshop/footershop', $dt);
    }
}
?>