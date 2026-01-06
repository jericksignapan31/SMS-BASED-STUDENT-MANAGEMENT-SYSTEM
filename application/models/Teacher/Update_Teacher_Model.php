<?php 

class Update_Teacher_Model extends CI_Model {

    public function update_teacher($id, $data) {
        $this->db->where('teacher_id', $id);
        $this->db->update('teacher_tbl', $data);
    }

     // ✅ Fetch teacher record by ID (to verify password)
    public function get_teacher_by_id($id)
    {
        return $this->db->where('teacher_id', $id)
                        ->get('teacher_tbl')
                        ->row_array();
    }

    // ✅ Update hashed password
    public function update_teacher_password($id, $data)
    {
        $this->db->where('teacher_id', $id);
        return $this->db->update('teacher_tbl', $data);
    }
}