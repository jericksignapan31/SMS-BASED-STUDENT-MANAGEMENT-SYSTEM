<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Attendance_model extends CI_Model
{
    public function get_students_by_section($section_ID, $school_ID)
    {
        $this->db->select("
            s.entity_ID,
            s.fname,
            s.mname,
            s.lname,
            s.suffix,
            p.parent_gardian_contact_no,
            p.parent_gardian_name
        ");
        $this->db->from('enrollment_tbl e');

        // Join students
        $this->db->join(
            'students_tbl s',
            's.entity_ID = e.Student_entity_ID',
            'inner'
        );

        // Join pivot table (student ↔ parent)
        $this->db->join(
            'student_parent_tbl sp',
            'sp.student_entity_ID = s.entity_ID',
            'left'
        );

        // Join parents
        $this->db->join(
            'parents_tbl p',
            'p.entity_ID = sp.parent_entity_ID',
            'left'
        );

        $this->db->where('e.section_ID', $section_ID);
        $this->db->where('e.school_ID', $school_ID);

        $this->db->order_by('s.lname', 'ASC');

        return $this->db->get()->result_array();
    }

    public function get_attendance_today($section_ID, $subject_ID, $date)
    {
        return $this->db
            ->where([
                'section_ID' => $section_ID,
                'subject_ID' => $subject_ID,
                'attendance_date' => $date
            ])
            ->get('attendance_tbl')
            ->result_array();
    }

    // ✅ UPSERT attendance (NO DUPLICATES)
    public function save_attendance($data)
    {
        $this->db->where([
            'student_entity_ID' => $data['student_entity_ID'],
            'section_ID'        => $data['section_ID'],
            'subject_ID'        => $data['subject_ID'],
            'attendance_date'   => $data['attendance_date']
        ]);

        return $this->db->insert('attendance_tbl', $data);
    }

    // Get distinct attendance dates for header columns
    public function get_attendance_dates($section_ID, $subject_ID)
    {
        return $this->db
            ->distinct()
            ->select('attendance_date')
            ->from('attendance_tbl')
            ->where('section_ID', $section_ID)
            ->where('subject_ID', $subject_ID)
            ->order_by('attendance_date', 'ASC')
            ->get()
            ->result_array();
    }

    public function get_attendance_matrix($section_ID, $subject_ID)
    {
        return $this->db
            ->select('
            s.entity_ID,
            s.lname,
            s.fname,
            s.mname,
            a.attendance_date,
            a.status
        ')
            ->from('students_tbl s')
            ->join(
                'attendance_tbl a',
                'a.student_entity_ID = s.entity_ID
             AND a.section_ID = ' . $this->db->escape($section_ID) . '
             AND a.subject_ID = ' . $this->db->escape($subject_ID),
                'left'
            )
            ->order_by('s.lname', 'ASC')
            ->get()
            ->result_array();
    }
}
