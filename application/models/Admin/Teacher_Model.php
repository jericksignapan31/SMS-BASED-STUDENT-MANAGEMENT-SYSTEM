<?php

class Teacher_Model extends CI_Model
{

    public function teacher_exists($teacher_id, $school_ID)
    {
        $this->db->where('teacher_id', $teacher_id);
        $this->db->where('school_ID', $school_ID);
        $query = $this->db->get('teacher_tbl'); // adjust table name if needed

        return $query->num_rows() > 0;
    }

    public function insert_teacher($data)
    {
        return $this->db->insert('teacher_tbl', $data);
    }

    public function get_all_subjects()
    {
        return $this->db->get('subject_tbl')->result_array();
    }

    public function get_all_teachers_with_department($s_ID)
    {
        $this->db->select('teacher_tbl.teacher_ID, teacher_tbl.teacher_id, teacher_tbl.entity_id, teacher_tbl.fname, teacher_tbl.lname, teacher_tbl.mname, teacher_tbl.email, teacher_tbl.profile, teacher_tbl.Department, department_tbl.department_name');
        $this->db->from('teacher_tbl');
        $this->db->join('department_tbl', 'teacher_tbl.Department = department_tbl.id', 'left');

        // Add the WHERE condition for school_ID
        $this->db->where('teacher_tbl.school_ID', $s_ID);

        $this->db->order_by('teacher_tbl.lname', 'ASC');

        $query = $this->db->get();
        return $query->result_array();
    }

    function delete_teacher($id)
    {
        $this->db->where('entity_id', $id);
        return $this->db->delete('teacher_tbl');
    }

    public function get_teacher_by_id($id)
    {
        $this->db->select('teacher_tbl.*, department_tbl.department_name');
        $this->db->from('teacher_tbl');
        $this->db->join('department_tbl', 'teacher_tbl.Department = department_tbl.id', 'left');
        $this->db->where('teacher_tbl.entity_id', (int)$id);
        $query = $this->db->get();

        return $query->row_array();
    }
    public function update_teacher($id, $data)
    {
        $this->db->where('entity_id', $id);
        return $this->db->update('teacher_tbl', $data);
    }

    public function get_departments_by_school($school_ID)
    {
        return $this->db->select('id, department_name')
            ->from('department_tbl')
            ->where('s_ID', (int)$school_ID)
            ->order_by('department_name', 'ASC')
            ->get()
            ->result_array();
    }

    public function search_teachers($clean_query)
    {
        $this->db->from('teacher_tbl');
        $this->db->group_start();
        $this->db->like('teacher_id', $clean_query);
        $this->db->or_like('fname', $clean_query);
        $this->db->or_like('lname', $clean_query);
        $this->db->or_like('mname', $clean_query);
        $this->db->or_like("CONCAT(fname, ' ', lname)", $clean_query, false); // don't escape CONCAT
        $this->db->or_like("CONCAT(fname, ' ', mname, ' ', lname)", $clean_query, false); // don't escape CONCAT
        $this->db->group_end();

        return $this->db->get()->result_array();
    }
}
