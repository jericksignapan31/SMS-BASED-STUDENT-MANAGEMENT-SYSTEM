<?php

class Login_Model extends CI_Model
{

    public function getUserByEmail($email)
    {
        $this->db->where('parent_gardian_contact_email', $email);
        $query = $this->db->get('parents_tbl');

        if ($query->num_rows() == 1) {
            return $query->row(); // Return the user record (includes hashed password)
        }

        return false;
    }

    function getUserInfo($email, $password)
    {
        $this->db->select('*'); // select both fields
        $this->db->from('parents_tbl');
        $this->db->where('parent_gardian_contact_email', $email);
        $this->db->where('parent_password', $password); // consider hashing in production

        $query = $this->db->get();
        if ($query->num_rows() == 1) {
            return $query->row(); // return the entire row as object
        }
        return false;
    }

    public function get_school_id_by_student($student_entity_ID)
    {
        $query = $this->db
            ->select('school_ID')
            ->from('students_tbl')
            ->where('entity_ID', $student_entity_ID)
            ->limit(1)
            ->get();

        $row = $query->row();

        return $row ? $row->school_ID : null;
    }

    public function get_student_id_by_parent($parent_entity_ID)
    {
        $row = $this->db
            ->select('student_entity_ID')
            ->from('student_parent_tbl')
            ->where('parent_entity_ID', $parent_entity_ID)
            ->limit(1)
            ->get()
            ->row();

        return $row ? $row->student_entity_ID : null;
    }
}
