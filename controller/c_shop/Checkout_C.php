<?php
class Checkout_C extends Controller
{
    public function index()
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

        $dt['dtkeranjang'] = $cekdata->DataKeranjang($this->session->userdata('EmailPlg'));
        $dt['dtsewa'] = $sewa->dataPembayaran($email);

        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop', $dt);
        $this->load->view('v_master_shop/checkout_view', $dt);
        $this->load->view('layoutshop/footershop', $dt);
    }
}
?>