<?php

class Enrollment_Model_Model extends CI_Model
{

    public function is_enrolled($entity_ID, $sy_ID)
    {
        $this->db->where('Student_entity_ID', $entity_ID);
        $this->db->where('SY_ID', $sy_ID);
        return $this->db->get('enrollment_tbl')->num_rows() > 0;
    }
}
