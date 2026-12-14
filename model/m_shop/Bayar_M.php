<?php
class Bayar_M extends Model
{
    public function daftarPembayaran($email)
    {
        $stmt = $this->db->prepare("SELECT 
                    sewa.*, 
                    penyewa.*,
                    GROUP_CONCAT(CONCAT(mobil.no_plat, ' - ', mobil.nm_mobil) SEPARATOR '<br>') AS mobil_disewa
                FROM sewa
                JOIN penyewa ON sewa.user_plg = penyewa.user_plg066
                LEFT JOIN pilih ON sewa.kode_sewa = pilih.kode_sewa
                LEFT JOIN mobil ON pilih.no_plat = mobil.no_plat
                WHERE sewa.user_plg = ?
                GROUP BY sewa.kode_sewa
                ORDER BY sewa.kode_sewa ASC");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $hasil;
    }

    public function buat_kode_bayar()
    {
        $sql = "SELECT MAX(CAST(SUBSTRING(kode_bayar, 3) AS UNSIGNED)) AS nomor
                FROM bayar";
        $hasil = $this->db->query($sql);
        $data = $hasil ? $hasil->fetch_assoc() : [];
        $nomor = ($data['nomor'] ?? 0) + 1;
        return 'BY' . str_pad($nomor, 5, '0', STR_PAD_LEFT);
    }

    public function databyr($email, $kode_sewa = null)
    {
        if ($kode_sewa !== null) {
            $stmt = $this->db->prepare("SELECT *
                    FROM sewa, pilih, penyewa, mobil
                    WHERE sewa.kode_sewa = pilih.kode_sewa
                    AND sewa.user_plg = penyewa.user_plg066
                    AND pilih.no_plat = mobil.no_plat
                    AND sewa.user_plg = ?
                    AND sewa.kode_sewa = ?
                    ORDER BY sewa.kode_sewa DESC");
            $stmt->bind_param("ss", $email, $kode_sewa);
        } else {
            $stmt = $this->db->prepare("SELECT *
                    FROM sewa, pilih, penyewa, mobil
                    WHERE sewa.kode_sewa = pilih.kode_sewa
                    AND sewa.user_plg = penyewa.user_plg066
                    AND pilih.no_plat = mobil.no_plat
                    AND sewa.user_plg = ?
                    ORDER BY sewa.kode_sewa DESC");
            $stmt->bind_param("s", $email);
        }
        $stmt->execute();
        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $hasil;
    }

    // Simpan ke tabel bayar secara dinamis menyesuaikan semua kolom di database
    public function simpanBayar($data)
    {
        $cols_res = $this->db->query("SHOW COLUMNS FROM bayar");
        if (!$cols_res) {
            return false;
        }

        $sekarang_tgl   = $data['tgl_bayar'] ?? date('Y-m-d');
        $sekarang_waktu = date('Y-m-d H:i:s');

        $mapping = [
            'kode_bayar'  => $data['kode_bayar'],
            'kode_sewa'   => $data['kode_sewa'],
            'tgl_wkt_byr' => $sekarang_waktu,
            'tgl_bayar'   => $sekarang_tgl,
            'tgl_byr'     => $sekarang_tgl,
            'jml_bayar'   => $data['jml_bayar'],
            'jml_byr'     => $data['jml_bayar'],
            'total_bayar' => $data['jml_bayar'],
            'dp'          => $data['jml_bayar'],
            'metode'      => $data['metode'],
            'metode_byr'  => $data['metode'],
            'ft_byr'      => $data['ft_byr'],
            'bukti_bayar' => $data['ft_byr'],
            'bukti_byr'   => $data['ft_byr'],
            'status_byr'  => 'Menunggu Verifikasi'
        ];

        $insert_cols = [];
        $insert_vals = [];

        while ($c = $cols_res->fetch_assoc()) {
            $field   = $c['Field'];
            $type    = strtolower($c['Type']);
            $is_null = strtoupper($c['Null']) === 'YES';
            $default = $c['Default'];
            $extra   = strtolower($c['Extra']);

            // Lewati kolom auto_increment
            if (strpos($extra, 'auto_increment') !== false) {
                continue;
            }

            if (array_key_exists($field, $mapping)) {
                $insert_cols[] = "`$field`";
                $insert_vals[] = "'" . $this->db->real_escape_string((string)$mapping[$field]) . "'";
            } elseif (!$is_null && $default === null) {
                // Jika ada kolom NOT NULL lain yang tidak punya default value, isi otomatis sesuai tipe datanya
                $insert_cols[] = "`$field`";
                if (strpos($type, 'datetime') !== false || strpos($type, 'timestamp') !== false) {
                    $insert_vals[] = "'" . $sekarang_waktu . "'";
                } elseif (strpos($type, 'date') !== false) {
                    $insert_vals[] = "'" . $sekarang_tgl . "'";
                } elseif (preg_match('/int|decimal|double|float/', $type)) {
                    $insert_vals[] = "'" . (float)($data['jml_bayar'] ?? 0) . "'";
                } else {
                    $insert_vals[] = "''";
                }
            }
        }

        if (empty($insert_cols)) {
            return false;
        }

        $sql = "INSERT INTO bayar (" . implode(', ', $insert_cols) . ") VALUES (" . implode(', ', $insert_vals) . ")";
        $hasil = $this->db->query($sql);

        if ($hasil) {
            $stmt = $this->db->prepare("UPDATE sewa SET status_sewa = 'Menunggu Verifikasi' WHERE kode_sewa = ?");
            $stmt->bind_param("s", $data['kode_sewa']);
            $stmt->execute();
            $stmt->close();
        }

        return $hasil;
    }

    public function GetAllBayarAdmin()
    {
        $sql = "SELECT bayar.*, sewa.tgl_mulai, sewa.tgl_selesai, sewa.status_sewa, sewa.user_plg, penyewa.*
                FROM bayar
                LEFT JOIN sewa ON bayar.kode_sewa = sewa.kode_sewa
                LEFT JOIN penyewa ON sewa.user_plg = penyewa.user_plg066
                ORDER BY bayar.kode_bayar DESC";
        $hasil = $this->db->query($sql);
        return $hasil ? $hasil->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function verifikasi_bayar($kode_sewa, $status = 'Lunas')
    {
        $stmt = $this->db->prepare("UPDATE sewa SET status_sewa = ? WHERE kode_sewa = ?");
        $stmt->bind_param("ss", $status, $kode_sewa);
        $hasil = $stmt->execute();
        $stmt->close();
        return $hasil;
    }

    public function hapus_bayar($kode_bayar)
    {
        $stmt = $this->db->prepare("DELETE FROM bayar WHERE kode_bayar = ?");
        $stmt->bind_param("s", $kode_bayar);
        $hasil = $stmt->execute();
        $stmt->close();
        return $hasil;
    }
}