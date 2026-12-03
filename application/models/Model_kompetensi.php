<?php
class Model_kompetensi extends CI_Model
{
    public $table = 'kompetensi';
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
            ->where('id_kompetensi', $id)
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
            ->where('id_kompetensi', $id)
            ->delete($this->table);
        return $query;
    }
}
