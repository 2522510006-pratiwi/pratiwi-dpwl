<?php
class Penyewa_M006 extends Model
{
    public function datapenyewa()
    {
        $sql = $this->db->prepare("SELECT user_plg006, Sandi006, Nik006, nm_lngkp006, no_hp006, almt_lngkp006, ft_ktp, ft_sim_a FROM penyewa");
        $sql->execute();
        return $sql->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function cekuser($user_plg)
    {
        $sql = $this->db->prepare("SELECT user_plg006 FROM penyewa WHERE user_plg006 = ?");
        $sql->bind_param("s", $user_plg);
        $sql->execute();
        return $sql->get_result()->num_rows > 0;
    }

    public function getpenyewaById($user_plg)
    {
        $sql = $this->db->prepare("SELECT * FROM penyewa WHERE user_plg006 = ?");
        $sql->bind_param("s", $user_plg);
        $sql->execute();
        return $sql->get_result()->fetch_assoc();
    }

    public function simpan($data)
    {
        $sql = $this->db->prepare("INSERT INTO penyewa (user_plg006, Sandi006, Nik006, nm_lngkp006, no_hp006, almt_lngkp006, ft_ktp, ft_sim_a) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $sql->bind_param(
            "ssssssss",
            $data['user_plg006'],
            $data['Sandi006'],
            $data['Nik006'],
            $data['nm_lngkp006'],
            $data['no_hp006'],
            $data['almt_lngkp006'],
            $data['ft_ktp'],
            $data['ft_sim_a']
        );
        return $sql->execute();
    }

    public function update($data)
    {
        $sql = $this->db->prepare("UPDATE penyewa SET Sandi006 = ?, Nik006 = ?, nm_lngkp006 = ?, no_hp006 = ?, almt_lngkp006 = ?, ft_ktp = ?, ft_sim_a = ? WHERE user_plg006 = ?");
        $sql->bind_param(
            "ssssssss",
            $data['Sandi006'],
            $data['Nik006'],
            $data['nm_lngkp006'],
            $data['no_hp006'],
            $data['almt_lngkp006'],
            $data['ft_ktp'],
            $data['ft_sim_a'],
            $data['user_plg006']
        );
        return $sql->execute();
    }

    public function hapus($user_plg)
    {
        $sql = $this->db->prepare("DELETE FROM penyewa WHERE user_plg006 = ?");
        $sql->bind_param("s", $user_plg);
        return $sql->execute();
    }
}