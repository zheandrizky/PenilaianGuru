<?php
class Model_penilaian extends CI_Model
{
    public $table = 'nilai';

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
    public function update($id, $data)
    {
        $query = $this->db
            ->where('id_nilai', $id)
            ->update($this->table, $data);

        return $query;
    }
    public function get_where($where)
    {
        $query = $this->db
            ->where($where)
            ->get($this->table);
        return $query;
    }
    public function delete($id)
    {
        $query = $this->db
            ->where('id_nilai', $id)
            ->delete($this->table);
        return $query;
    }
    public function getjoin()
    {
        $this->db->select('a.*,b.*,c.*,d.*,e.*');
        $this->db->from('nilai a');
        $this->db->join('periode b', 'a.id_periode=b.id_periode', 'left');
        $this->db->join('guru c', 'a.id_guru=c.id_guru', 'left');
        $this->db->join('kriteria d', 'a.id_kriteria=d.id_kriteria', 'left');
        $this->db->join('indikator e', 'a.id_indikator=e.id_indikator', 'left');
        $query = $this->db->get();
        return $query;
    }
    public function getjoin1()
    {
        $this->db->select('c.id_guru,c.nama_guru');
        $this->db->from('nilai a');
        $this->db->join('periode b', 'a.id_periode=b.id_periode', 'left');
        $this->db->join('guru c', 'a.id_guru=c.id_guru', 'left');
        $this->db->join('kriteria d', 'a.id_kriteria=d.id_kriteria', 'left');
        $this->db->group_by('c.id_guru,c.nama_guru');
        $query = $this->db->get();
        return $query;
    }

    public function getjoinwhere($tempat)
    {
        $this->db->select('*');
        $this->db->from('nilai a');
        $this->db->join('periode b', 'a.id_periode=b.id_periode', 'left');
        $this->db->join('guru c', 'a.id_guru=c.id_guru', 'left');
        $this->db->join('kriteria d', 'a.id_kriteria=d.id_kriteria', 'left');
        $this->db->join('indikator e', 'a.id_indikator=e.id_indikator', 'left');
        $this->db->where($tempat);
        $query = $this->db->get();
        return $query;
    }

    public function where_guru($where)
    {
        $this->db->select('*');
        $this->db->from('nilai');
        $this->db->where($where);
        $query = $this->db->get();
        return $query;
    }

    // public function carinilai($nilai1, $nilai2, $nilai3)
    // {
    //     $this->db->select('a.*,b.*,c.*,d.*,e.*');
    //     $this->db->from('nilai a');
    //     $this->db->join('periode b', 'a.id_periode=b.id_periode', 'left');
    //     $this->db->join('guru c', 'a.id_guru=c.id_guru', 'left');
    //     $this->db->join('kriteria d', 'a.id_kriteria=d.id_kriteria', 'left');
    //     $this->db->join('indikator e', 'a.id_indikator=e.id_indikator', 'left');
    //     $this->db->where('c.id_guru', $nilai1);
    //     $this->db->where('a.id_nilai', $nilai2);
    //     $this->db->where('e.id_indikator', $nilai3);
    //     $query = $this->db->get();
    //     return $query->result();
    // }
}
