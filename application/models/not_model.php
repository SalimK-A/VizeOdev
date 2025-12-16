<?php
class Not_model extends CI_Model {

    public function ekle($data)
    {
        return $this->db->insert("ogrenci_not", $data);
    }
}