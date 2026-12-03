<?php
class Model_absensi extends CI_Model
{
    public $table = 'absensi';

    public function insert($data)
    {
        $query = $this->db->insert($this->table, $data);
        return $query;
    }
    public function join()
    {
        $this->db->select('a.*,b.*');
        $this->db->from('users a');
        $this->db->join('guru b', 'a.id_guru=b.id_guru');
        // $this->db->where('a.id_users');
        $query = $this->db->get();
        return $query;
    }
    public function guru()
    {
        $this->db->select('a.*,b.*');
        $this->db->from('users a');
        $this->db->join('guru b', 'a.id_guru=b.id_guru');
        return $this->db->get();
    }
    public function listabsen($id)
    {
        $this->db->select('a.*,b.*');
        $this->db->from('absensi a');
        $this->db->join('users b', 'a.id_users=b.id_users');
        $this->db->where('b.id_users', $id);
        return $this->db->get();
    }
    public function nama($id)
    {
        $this->db->select('*');
        $this->db->from('users a');
        $this->db->join('guru b', 'a.id_guru=b.id_guru');
        $this->db->where('a.id_users', $id);
        return $this->db->get();
    }
    public function dataGuru()
    {
        $this->db->select('alamat');
        $this->db->from('guru');
        $this->db->where('id_guru', $this->session->userdata('id_guru'));
        $query = $this->db->get();
        return $query;
    }
}
