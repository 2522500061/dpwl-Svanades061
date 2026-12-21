<?php
class Kembali_C extends Controller
{
    public function index()
    {
        $kembali = $this->load->model('m_master/Kembali_M');
        $dt['dtkembali'] = $kembali->daftar_kembali();
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];
        // INI YANG DITAMBAHIN KAK - HEADER NYA, BIAR CSS ADMINLTE NYA KE-LOAD
        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/daftarkembali_view', $dt);
        $this->load->view('layout/footer');
    }
}
?>