<?php
class Grades_model extends CI_Model
{
    public function get_students_with_grades(
        $s_ID,
        $section_ID,
        $subject_ID,
        $school_year
    ) {
        $this->db->select('
            s.entity_ID AS student_entity_ID,
            s.Student_ID,
            s.fname,
            s.mname,
            s.lname,
            g.record_ID AS grade_id,
            g.first_grading,
            g.second_grading,
            g.third_grading,
            g.forth_grading
        ');

        $this->db->from('students_tbl s');

        // ✅ CORRECT JOIN (each column used ONCE)
        $this->db->join(
            'grades_tbl g',
            'g.student_entity_ID = s.entity_ID
         AND g.SY = ' . $this->db->escape($school_year) . '
         AND g.s_ID = ' . (int)$s_ID . '
         AND g.section_ID = ' . (int)$section_ID . '
         AND g.subject_ID = ' . (int)$subject_ID,
            'left'
        );

        // Student-side filters
        $this->db->where('s.school_ID', (int)$s_ID);
        $this->db->where('g.section_ID', (int)$section_ID);

        $this->db->order_by('s.lname', 'ASC');

        return $this->db->get()->result_array();
    }


    public function get_students_by_section($section_id)
    {
        return $this->db
            ->where('section_ID', $section_id)
            ->get('enrollment_tbl')
            ->result();
    }

    public function insert($data)
    {
        return $this->db->insert('grades_tbl', $data);
    }

    public function exists($student_entity_id, $section_id, $subject_id, $s_ID)
    {
        return $this->db
            ->where('student_entity_ID', $student_entity_id)
            ->where('section_ID', $section_id)
            ->where('subject_ID', $subject_id)
            ->where('s_ID', $s_ID)
            ->get('grades_tbl')
            ->num_rows() > 0;
    }
    
    public function update_grades($data, $record_id)
    {
        $this->db->where('record_ID', $record_id);
        return $this->db->update('grades_tbl', $data);
    }
}
