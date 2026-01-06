<?php

class Student_model extends CI_Model
{
    function get_SY($s_ID)
    {
        $this->db->select('sy_ID AS SY_ID, sy_ID, school_ID, s_ID, SY, status, no_max_students_per_classroom');
        $this->db->where('school_ID', $s_ID);
        $this->db->order_by('sy_ID', 'DESC'); // Order from latest to oldest
        $this->db->limit(1); // Only get the latest
        $query = $this->db->get('sy_tbl');
        return $query->row_array(); // Return single latest SY row
    }

    public function get_latest_sy_id()
    {
        $this->db->select('sy_ID AS SY_ID');
        $this->db->from('sy_tbl');
        $this->db->order_by('sy_ID', 'DESC');
        $this->db->limit(1);

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row()->SY_ID;
        }

        return null;
    }

    public function get_latest_sy_id_for_attendance()
    {
        $this->db->select('sy_ID AS SY_ID');
        $this->db->from('sy_tbl');
        $this->db->order_by('sy_ID', 'ASC');
        $this->db->limit(1);

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row()->SY_ID;
        }

        return null;
    }

    public function count_by_parent($parent_id)
    {
        return $this->db
            ->where('parent_ID', $parent_id)
            ->count_all_results('parents_tbl');
    }

    public function get_student_by_parent($parent_id)
    {
        return $this->db
            ->select('students_tbl.*, students_tbl.student_ID AS Student_ID')
            ->from('parents_tbl')
            ->join(
                'students_tbl',
                'parents_tbl.student_Entity_ID = students_tbl.entity_ID',
                'inner'
            )
            ->where('parents_tbl.parent_ID', $parent_id)
            ->get()
            ->result();
    }

    public function get_student_info_by_id($student_entity_ID)
    {
        return $this->db
            ->select('
                students_tbl.*,
                students_tbl.student_ID AS Student_ID,
                section_tbl.grade_level,
                enrollment_tbl.section_ID,
                section_tbl.section_name
            ')
            ->from('students_tbl')

            // Join enrollment
            ->join(
                'enrollment_tbl',
                'enrollment_tbl.student_ID = students_tbl.entity_ID',
                'left'
            )

            // Join section
            ->join(
                'section_tbl',
                'section_tbl.section_ID = enrollment_tbl.section_ID',
                'left'
            )

            ->where('students_tbl.entity_ID', $student_entity_ID)
            ->get()
            ->row_array();
    }

    public function get_student_grades_by_sy($student_entity_ID, $sy_id)
    {
        $this->db->select('
            grades_tbl.*,
            grades_tbl.sy_ID AS grade_sy,

            sy_tbl.SY_ID AS sy_id,
            sy_tbl.SY AS school_year,

            subject_tbl.subject_ID AS subject_id,
            subject_tbl.subject_name
        ');
        $this->db->from('grades_tbl');

        // Join School Year
        $this->db->join('sy_tbl', 'sy_tbl.SY_ID = grades_tbl.sy_ID', 'inner');

        // Join Subject
        $this->db->join('subject_tbl', 'subject_tbl.subject_ID = grades_tbl.subject_ID', 'inner');

        $this->db->where('grades_tbl.student_ID', $student_entity_ID);
        $this->db->where('grades_tbl.sy_ID', $sy_id);

        return $this->db->get()->result_array();
    }

    public function get_student_attendance_by_sy($student_entity_ID, $sy_id)
    {
        $query = $this->db
            ->select([
                'subject_tbl.subject_name',
                'sy_tbl.SY',

                "SUM(CASE WHEN attendance_tbl.status = 'Present' THEN 1 ELSE 0 END) AS present_days",
                "SUM(CASE WHEN attendance_tbl.status = 'Absent' THEN 1 ELSE 0 END) AS absent_days",
                "SUM(CASE WHEN attendance_tbl.status = 'Late' THEN 1 ELSE 0 END) AS late_days",
                "SUM(CASE WHEN attendance_tbl.status = 'Excused' THEN 1 ELSE 0 END) AS excused_days",
            ], false)
            ->from('attendance_tbl')
            ->join(
                'subject_tbl',
                'subject_tbl.subject_ID = attendance_tbl.subject_ID',
                'inner'
            )
            ->join(
                'sy_tbl',
                'sy_tbl.SY_ID = attendance_tbl.sy_ID',
                'inner'
            )
            ->where('attendance_tbl.student_entity_ID', (int) $student_entity_ID)
            ->where('attendance_tbl.sy_ID', (int) $sy_id)
            ->group_by([
                'attendance_tbl.subject_ID',
                'subject_tbl.subject_name',
                'sy_tbl.SY'
            ])
            ->get();

        return $query->result(); // returns array of objects
    }

    public function get_student_SPR($student_entity_ID, $sy_id)
    {
        $this->db->select('
            g.grade_ID,
            g.student_ID,
            g.first_grading,
            g.second_grading,
            g.third_grading,
            g.forth_grading,
            g.sy_ID,
            s.subject_name,
            sy.SY
        ');
        $this->db->from('grades_tbl g');

        // JOIN SUBJECT
        $this->db->join(
            'subject_tbl s',
            's.subject_ID = g.subject_ID',
            'left'
        );

        // JOIN SCHOOL YEAR
        $this->db->join(
            'sy_tbl sy',
            'sy.SY_ID = g.sy_ID',
            'left'
        );

        $this->db->where('g.student_ID', $student_entity_ID);
        $this->db->order_by('g.sy_ID', 'ASC');
        $this->db->order_by('s.subject_name', 'ASC');

        return $this->db->get()->result();
    }
}
