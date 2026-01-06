<?php

class Admin_Model extends CI_Model
{

    public function update_Admin($id, $data)
    {
        $this->db->where('admin_ID', $id);
        return $this->db->update('admin_tbl', $data);
    }

    public function get_admin_by_id($adminId)
    {
        return $this->db->get_where('admin_tbl', ['admin_ID' => $adminId])->row_array();
    }

    public function update_password($id, $hashedPassword)
    {
        return $this->db->update('admin_tbl', ['password' => $hashedPassword], ['admin_ID' => $id]);
    }

    public function check_sy_exists($sy, $school_ID)
    {
        $this->db->where('SY', $sy);
        $this->db->where('school_ID', $school_ID);
        $query = $this->db->get('sy_tbl'); // replace with your actual table name

        return $query->num_rows() > 0; // true if exists
    }

    function insert_sy($data)
    {
        return $this->db->insert('sy_tbl', $data);
    }
}
