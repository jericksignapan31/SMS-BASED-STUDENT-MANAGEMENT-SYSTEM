<?php

class Enrollment_Model extends CI_Model
{

    public function is_enrolled($entity_ID, $sy_ID)
    {
        $this->db->where('student_ID', $entity_ID);
        $this->db->where('sy_ID', $sy_ID);
        return $this->db->get('enrollment_tbl')->num_rows() > 0;
    }
}
