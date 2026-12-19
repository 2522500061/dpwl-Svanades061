<?php
class Cart_C extends Controller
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

        $dt['dtkeranjang'] = $cekdata->DataKeranjang($this->session->userdata('EmailPlg'));

        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop', $dt);
        $this->load->view('v_master_shop/keranjang_view', $dt);
        $this->load->view('layoutshop/footershop', $dt);
    }
}
?>