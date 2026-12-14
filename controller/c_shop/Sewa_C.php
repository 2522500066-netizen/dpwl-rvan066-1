<?php

class Sewa_C extends Controller
{
    private function info_user()
    {
        $email = $this->session->userdata('emailuser') ?? '';

        $info['nm_user'] = !empty($email)
            ? explode('@', $email)[0]
            : 'Revandisastra';

        return $info;
    }

    // =========================================================
    // BAGIAN 1: TRANSAKSI DARI SISI PENYEWA / PELANGGAN (SHOP)
    // =========================================================

    public function simpan($no_plat = null)
    {
        $email = $this->session->userdata('EmailPlg');
        if (empty($email)) {
            echo "<script>
                alert('Silakan login sebagai penyewa terlebih dahulu!');
                window.location.href = '" . base_url('Login_C/penyewa') . "';
            </script>";
            exit;
        }

        $no_plat = rawurldecode((string) $no_plat);
        $sewa = $this->load->model('m_shop/Sewa_M');

        $kode = $sewa->CekTransaksi($email);
        $hasil = false;
        if (!$kode) {
            $kode = $sewa->buat_kode_sewa();
            $data_sewa = [
                'kode_sewa'   => $kode,
                'tgl_mulai'   => date('Y-m-d'),
                'tgl_selesai' => date('Y-m-d'),
                'status_sewa' => 'Keranjang',
                'user_plg'    => $email
            ];
            $hasil = $sewa->simpan($data_sewa);
        }

        $cekdata = $sewa->CekDataPilih($kode, $no_plat);
        if (!$cekdata) {
            $hrgmobil = $this->load->model('m_master/Mobil_M');
            $ambilhrg = method_exists($hrgmobil, 'detailmobil')
                ? $hrgmobil->detailmobil($no_plat)
                : $hrgmobil->get_by_id($no_plat);

            $data_pilih = [
                'kode_sewa' => $kode,
                'no_plat'   => $no_plat,
                'hrg_sewa'  => $ambilhrg['hrg_hari'] ?? 0,
                'n_hari'    => 1
            ];
            $dtpilih = $sewa->simpandetail($data_pilih);
        } else {
            echo "<script>
                alert('Mobil Sudah dipilih..!');
                window.location.href = '" . base_url('Shopping/index') . "';
            </script>";
            exit;
        }

        if ($hasil !== false || $dtpilih !== false) {
            echo "<script>
                alert('Mobil berhasil dimasukkan ke keranjang! Kode Sewa: " . $kode . "');
                window.location.href = '" . base_url('Shopping/index') . "';
            </script>";
            exit;
        } else {
            echo "<script>
                alert('Gagal memasukkan mobil ke keranjang!');
                window.location.href = '" . base_url('Shopping/index') . "';
            </script>";
            exit;
        }
    }

    public function keranjang()
    {
        $email = $this->session->userdata('EmailPlg');
        if (empty($email)) {
            echo "<script>
                alert('Silakan login sebagai penyewa terlebih dahulu!');
                window.location.href = '" . base_url('Login_C/penyewa') . "';
            </script>";
            exit;
        }

        $sewa = $this->load->model('m_shop/Sewa_M');
        $data['EmPlg']         = $email;
        $data['NmPlg']         = $this->session->userdata('NmPlg');
        $data['dtkeranjang']   = $sewa->DataKeranjang($email);
        $data['datakeranjang'] = $sewa->DtKeranjang($email);
        $data['pesan']         = $this->session->set_flashdata('pesan');

        $this->load->view('layoutshop/headershop', $data);
        $this->load->view('layoutshop/menushop');
        $this->load->view('v_master_shop/keranjang_view', $data);
        $this->load->view('layoutshop/footershop');
    }

    public function hapus($parameter)
    {
        $data = explode('|', $parameter);
        $no_plat   = rawurldecode($data[0]);
        $kode_sewa = $data[1];
        $mobil = $this->load->model('m_shop/Sewa_M');
        $hapus = $mobil->HapusDtKeranjang($no_plat, $kode_sewa);
        if ($hapus) {
            echo "<script>alert('Data mobil dikeranjang berhasil dihapus!');
            window.location.href = '" . base_url('Sewa_C/keranjang') . "';
            </script>";
        } else {
            echo "<script>alert('Data mobil dikeranjang gagal dihapus!');window.history.back();</script>";
        }
    }

    public function updatekeranjang()
    {
        $kode_sewa   = $_POST['kode_sewa'] ?? '';
        $tgl_mulai   = $_POST['tgl_mulai'] ?? '';
        $tgl_selesai = $_POST['tgl_selesai'] ?? '';
        $wkt_ambil   = $_POST['wkt_ambil'] ?? '';

        $mulai   = DateTime::createFromFormat('Y-m-d', $tgl_mulai);
        $selesai = DateTime::createFromFormat('Y-m-d', $tgl_selesai);
        $n_hari  = $mulai->diff($selesai)->days;
        if ($n_hari < 1) {
            $n_hari = 1;
        }

        $wkt_ambil = str_replace('T', ' ', $wkt_ambil);

        $model = $this->load->model('m_shop/Sewa_M');
        $data = [
            'kode_sewa'   => $kode_sewa,
            'tgl_mulai'   => $tgl_mulai,
            'tgl_selesai' => $tgl_selesai,
            'wkt_ambil'   => $wkt_ambil,
            'n_hari'      => $n_hari
        ];

        $hasil = $model->updatekeranjang($data);
        if ($hasil) {
            $this->session->set_flashdata('pesan', 'Keranjang berhasil diperbarui...');
        } else {
            $this->session->set_flashdata('pesan', 'Keranjang gagal diperbarui...');
        }
        redirect('Sewa_C/keranjang');
    }

    public function checkout($kode_sewa)
    {
        $model = $this->load->model('m_shop/Sewa_M');
        $dt['dtcheckout'] = $model->datacheckout($kode_sewa);
        $sewa = $dt['dtcheckout'][0];
        $dt['kode_sewa']   = $sewa['kode_sewa'];
        $dt['tgl_mulai']   = $sewa['tgl_mulai'];
        $dt['tgl_selesai'] = $sewa['tgl_selesai'];
        $dt['wkt_ambil']   = $sewa['wkt_ambil'];
        $total_sewa = 0;
        foreach ($dt['dtcheckout'] as $m) {
            $subtotal = $m['hrg_sewa'] * $m['n_hari'];
            $total_sewa += $subtotal;
        }
        $cekdata = $this->load->model('m_shop/Sewa_M');
        $dt['total_sewa']  = $total_sewa;
        $dt['dp']          = $total_sewa * 0.30;
        $dt['sisa']        = $total_sewa - $dt['dp'];
        $dt['EmPlg']       = $this->session->userdata('EmailPlg');
        $dt['NmPlg']       = $this->session->userdata('NmPlg');
        $dt['dtkeranjang'] = $cekdata->DataKeranjang($this->session->userdata('EmailPlg'));
        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('v_master_shop/checkout_view', $dt);
        $this->load->view('layoutshop/footershop');
    }

    public function ajukantransaksi($kode_sewa)
    {
        $model = $this->load->model('m_shop/Sewa_M');
        $hasil = $model->ajukantransaksi($kode_sewa);
        if ($hasil) {
            echo "<script>
                alert('Transaksi berhasil diajukan. Silakan lanjutkan pembayaran DP 30% dari total Pembayaran...');
                window.location.href = '" . base_url('Shopping') . "';
            </script>";
        } else {
            echo "<script>
                alert('Pengajuan transaksi gagal.');
                window.location.href = '" . base_url('Sewa_C/keranjang') . "';
            </script>";
        }
    }

    public function simpanPembayaran($kode_sewa = null)
    {
        $model      = $this->load->model('m_shop/Sewa_M');
        $bayarModel = $this->load->model('m_shop/Bayar_M');

        $kode_sewa = trim($_POST['kode_sewa'] ?? (string) $kode_sewa);
        $tgl_bayar = date('Y-m-d');
        $metode    = trim($_POST['metode'] ?? 'Transfer Bank');

        // Hitung nominal DP 30% otomatis dari data checkout
        $dtcheckout = $model->datacheckout($kode_sewa);
        $total_sewa = 0;
        foreach ($dtcheckout as $m) {
            $total_sewa += ($m['hrg_sewa'] * $m['n_hari']);
        }
        $jml_bayar = $total_sewa * 0.30;

        // Upload bukti transfer (membaca input name="ft_byr" dari bayar_view.php)
        $nama_file = '';
        $file_key = null;
        foreach (['ft_byr', 'bukti_bayar', 'bukti', 'foto_bukti'] as $key) {
            if (!empty($_FILES[$key]['name'])) {
                $file_key = $key;
                break;
            }
        }

        if ($file_key !== null) {
            $ext = pathinfo($_FILES[$file_key]['name'], PATHINFO_EXTENSION);
            $nama_file = 'bukti_' . $kode_sewa . '_' . time() . '.' . $ext;
            $tujuan = 'assets/img/bukti/' . $nama_file;
            if (!is_dir('assets/img/bukti')) {
                mkdir('assets/img/bukti', 0777, true);
            }
            move_uploaded_file($_FILES[$file_key]['tmp_name'], $tujuan);
        }

        $data = [
            'kode_bayar' => $bayarModel->buat_kode_bayar(),
            'kode_sewa'  => $kode_sewa,
            'tgl_bayar'  => $tgl_bayar,
            'jml_bayar'  => $jml_bayar,
            'metode'     => $metode,
            'ft_byr'     => $nama_file
        ];

        $hasil = $bayarModel->simpanBayar($data);

        if ($hasil) {
            echo "<script>
                alert('Bukti pembayaran berhasil dikirim! Menunggu verifikasi admin.');
                window.location.href = '" . base_url('Bayar_C/daftarPembayaran') . "';
            </script>";
        } else {
            echo "<script>
                alert('Gagal menyimpan pembayaran!');
                window.history.back();
            </script>";
        }
    }

    // =========================================================
    // BAGIAN 2: HALAMAN ADMIN (DATA SEWA, VERIFIKASI, INPUT)
    // =========================================================

    public function admin_index()
    {
        $model = $this->load->model('m_shop/Sewa_M');

        $dt['kode_baru'] = $model->buat_kode_sewa();
        $dt['sewa']      = $model->GetAllSewaAdmin();
        $dt['dtmobil']   = $model->GetMobilAdmin();
        $dt['dtpenyewa'] = $model->GetPenyewaAdmin();

        $info = $this->info_user();

        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master_shop/sewa_view', $dt);
        $this->load->view('layout/footer');
    }

    public function verifikasi($kode_sewa)
    {
        $model = $this->load->model('m_shop/Sewa_M');
        if ($model->ubah_status_sewa($kode_sewa, 'Verifikasi')) {
            echo "<script>
                alert('Transaksi berhasil diverifikasi!');
                window.location.href = '" . base_url('?url=c_shop/Sewa_C/admin_index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Gagal memverifikasi transaksi!');
                window.history.back();
            </script>";
        }
    }

    public function batal_verifikasi($kode_sewa)
    {
        $model = $this->load->model('m_shop/Sewa_M');
        if ($model->ubah_status_sewa($kode_sewa, 'Diajukan')) {
            echo "<script>
                alert('Verifikasi transaksi dibatalkan!');
                window.location.href = '" . base_url('?url=c_shop/Sewa_C/admin_index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Gagal membatalkan verifikasi!');
                window.history.back();
            </script>";
        }
    }

    public function admin_tambah()
    {
        $sewa = $this->load->model('m_shop/Sewa_M');
        $hrgmobil = $this->load->model('m_master/Mobil_M');

        $kode_sewa   = trim($_POST['kode_sewa'] ?? $sewa->buat_kode_sewa());
        $user_plg    = trim($_POST['user_plg'] ?? '');
        $no_plat     = trim($_POST['no_plat'] ?? '');
        $tgl_mulai   = trim($_POST['tgl_mulai'] ?? date('Y-m-d'));
        $tgl_selesai = trim($_POST['tgl_selesai'] ?? date('Y-m-d'));
        $wkt_ambil   = str_replace('T', ' ', trim($_POST['wkt_ambil'] ?? date('Y-m-d H:i:s')));
        $status_sewa = trim($_POST['status_sewa'] ?? 'Diajukan');

        $mulai   = DateTime::createFromFormat('Y-m-d', $tgl_mulai);
        $selesai = DateTime::createFromFormat('Y-m-d', $tgl_selesai);
        $n_hari  = ($mulai && $selesai) ? $mulai->diff($selesai)->days : 1;
        if ($n_hari < 1) {
            $n_hari = 1;
        }

        $ambilhrg = method_exists($hrgmobil, 'detailmobil')
            ? $hrgmobil->detailmobil($no_plat)
            : $hrgmobil->get_by_id($no_plat);
        $hrg_sewa = $ambilhrg['hrg_hari'] ?? 0;

        $data_sewa = [
            'kode_sewa'   => $kode_sewa,
            'tgl_mulai'   => $tgl_mulai,
            'tgl_selesai' => $tgl_selesai,
            'wkt_ambil'   => $wkt_ambil,
            'status_sewa' => $status_sewa,
            'user_plg'    => $user_plg
        ];
        $simpan_header = $sewa->SimpanSewaAdmin($data_sewa);

        $data_pilih = [
            'kode_sewa' => $kode_sewa,
            'no_plat'   => $no_plat,
            'hrg_sewa'  => $hrg_sewa,
            'n_hari'    => $n_hari
        ];
        $simpan_detail = $sewa->simpandetail($data_pilih);

        if ($simpan_header && $simpan_detail) {
            echo "<script>
                alert('Data sewa berhasil ditambahkan! Kode Sewa: " . $kode_sewa . "');
                window.location.href = '" . base_url('?url=c_shop/Sewa_C/admin_index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Gagal menyimpan data sewa!');
                window.history.back();
            </script>";
        }
    }

    public function admin_hapus($kode_sewa)
    {
        $sewa = $this->load->model('m_shop/Sewa_M');
        if ($sewa->HapusSewaAdmin($kode_sewa)) {
            echo "<script>
                alert('Transaksi sewa berhasil dihapus!');
                window.location.href = '" . base_url('?url=c_shop/Sewa_C/admin_index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Gagal menghapus transaksi sewa!');
                window.history.back();
            </script>";
        }
    }
}