<?php
class Bayar_C extends Controller
{
    public function daftarPembayaran()
    {
        $email = $this->session->userdata('EmailPlg');
        if (!$email) {
            echo "<script>
                alert('Silakan login terlebih dahulu!');
                window.history.back();
            </script>";
            exit;
        }
        $cekdata = $this->load->model('m_shop/sewa_M');
        $sewa = $this->load->model('m_shop/Bayar_M');
        
        $dt['dtsewa'] = $sewa->daftarPembayaran($email);
        $dt['dtkeranjang'] = $cekdata->DataKeranjang($email);
        
        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('v_master_shop/daftarbayar_view', $dt);
        $this->load->view('layoutshop/footershop');
    }

    public function pembayaran($kode_sewa)
    {
        $email = $this->session->userdata('EmailPlg');
        if (!$email) {
            echo "<script>
                alert('Silakan login terlebih dahulu!');
                window.history.back();
            </script>";
            exit;
        }
        $cekdata = $this->load->model('m_shop/sewa_M');
        $sewa = $this->load->model('m_shop/Bayar_M');
        
        $dt['kdbyr'] = $sewa->buat_kode_bayar();
        // Kirim $email dan $kode_sewa agar data spesifik untuk kode sewa yang dipilih
        $dt['dtbayar'] = $sewa->databyr($email, $kode_sewa);
        
        $total = 0;
        if (!empty($dt['dtbayar'])) {
            foreach ($dt['dtbayar'] as $row) {
                $total += ($row['hrg_sewa'] * $row['n_hari']);
            }
        }
        
        $dt['total_sewa'] = $total;
        $dt['dp']         = $total * 0.3;
        $dt['sisa']       = $total - $dt['dp'];
        $dt['dtkeranjang'] = $cekdata->DataKeranjang($email);
        
        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('v_master_shop/bayar_view', $dt);
        $this->load->view('layoutshop/footershop');
    }
}