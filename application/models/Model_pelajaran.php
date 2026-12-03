<?php
class Model_pelajaran extends CI_Model
{
    public $table = 'pelajaran';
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
            ->where('id_pelajaran', $id)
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
            ->where('id_pelajaran', $id)
            ->delete($this->table);
        return $query;
    }
    public function join()
    {
        $this->db->select('*');
        $this->db->from('pelajaran a');
        $this->db->join('guru b', 'a.id_guru=b.id_guru');
        return $this->db->get();
    }
}
