<?php
class Model_sekolah extends CI_Model
{
    public $table = 'sekolah';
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
            ->where('id_sekolah', $id)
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
            ->where('id_sekolah', $id)
            ->delete($this->table);
        return $query;
    }
}
