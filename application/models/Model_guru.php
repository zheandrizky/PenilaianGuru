<?php
class Model_guru extends CI_Model
{
    public $table = 'guru';
    public function get()
    {
        $query = $this->db->get($this->table);
        return $query;
    }
    public function add($data)
    {
        $query = $this->db->insert($this->table, $data);
        return $query;
    }
    public function insert_id()
    {
        $query = $this->db
            ->select('id_guru')
            ->from('guru');
        // ->where('id_guru', $id);
        return $query;
    }
    public function update($id, $data)
    {
        $query = $this->db
            ->where('id_guru', $id)
            ->update($this->table, $data);
        return $query;
    }
    public function get_where($where)
    {
        return $this->db
            ->where($where)
            ->get($this->table);
    }
    public function delete($id)
    {
        $query = $this->db
            ->where('id_guru', $id)
            ->delete($this->table);
        return $query;
    }
    public function guru()
    {
        // $this->db->select('a.id_users,a.username,a.email,a.set_active,b.id_guru,b.nama_guru,b.alamat,b.no_telp,b.jenis_kelamin');
        $this->db->select('*');
        $this->db->from('users a');
        $this->db->join('guru b', 'a.id_guru=b.id_guru');
        $this->db->join('periode c', 'b.id_periode=c.id_periode');
        $query = $this->db->get();
        return $query->result();
    }
    public function ambil_id_guru($id)
    {
        $hasil =
            $this->db
            // ->select('jurusan.nama_jurusan, jurusan.detail, users.id')
            ->where('guru.id_guru', $id)
            ->join('users', 'users.id_guru=guru.id_guru')
            // ->join('tb_sekolah', 'tb_sekolah.id=users.id_sekolah')
            // ->join('tb_periode', 'tb_periode.id=users.id_periode')
            // ->join('pimpinan', 'pimpinan.id=users.id_pimpinan')
            ->get('guru');
        if ($hasil->num_rows() > 0) {
            return $hasil->result();
        } else {
            return false;
        }
    }
    public function get_niai_guru($id)
    {
        $hasil =
            $this->db
            // ->select('jurusan.nama_jurusan, jurusan.detail, users.id')
            ->where('nilai.id_guru', $id)
            ->join('guru', 'nilai.id_guru=guru.id_guru', 'left')
            ->join('indikator', 'indikator.id_indikator=nilai.id_indikator', 'left')
            // ->join('tb_periode', 'tb_periode.id=users.id_periode')
            // ->join('pimpinan', 'pimpinan.id=users.id_pimpinan')
            ->get('nilai');
        if ($hasil->num_rows() > 0) {
            return $hasil->result();
        } else {
            return false;
        }
    }

    public function tes()
    {
        $this->db->select_sum('nilai');
        $query = $this->db->get('nilai');
    }
}
