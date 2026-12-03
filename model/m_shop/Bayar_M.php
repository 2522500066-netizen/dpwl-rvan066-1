<?php
class Bayar_M extends Model
{
    public function daftarPembayaran($email)
    {
        $stmt = $this->db->prepare("SELECT *
                FROM sewa, penyewa
                WHERE sewa.user_plg = penyewa.user_plg066
                AND sewa.user_plg = ?
                ORDER BY sewa.kode_sewa DESC");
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
        $data = $hasil->fetch_assoc();
        $nomor = ($data['nomor'] ?? 0) + 1;
        return 'BY' . str_pad($nomor, 5, '0', STR_PAD_LEFT);
    }

    public function databyr($email)
    {
        $stmt = $this->db->prepare("SELECT *
                FROM sewa, pilih, penyewa, mobil
                WHERE sewa.kode_sewa = pilih.kode_sewa
                AND sewa.user_plg = penyewa.user_plg066
                AND pilih.no_plat = mobil.no_plat
                AND sewa.user_plg = ?
                ORDER BY sewa.kode_sewa DESC");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $hasil;
    }
}