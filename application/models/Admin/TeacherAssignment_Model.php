<?php
defined('BASEPATH') or exit('No direct script access allowed');

class TeacherAssignment_Model extends CI_Model
{
    public function get_all_subjects_by_school($school_ID)
    {
        return $this->db->select('*')
            ->from('subject_tbl')
            ->where('s_ID', $school_ID)
            ->get()
            ->result_array();
    }
    public function get_subjects_by_grade_and_section($grade_level, $section_name)
    {
        $this->db->where('grade_lvl', $grade_level);
        $this->db->where('section_name', $section_name);
        $query = $this->db->get('subject_tbl'); // or your correct table
        return $query->result_array();
    }

    public function get_sections_by_grade($school_id, $grade_level = null)
    {
        if (empty($grade_level)) return [];
        return $this->db->select('section_ID, section_name AS section_Name, grade_level')
            ->from('section_tbl')
            ->where([
                'school_ID' => $school_id,
                'grade_level' => $grade_level
            ])->get()->result_array();
    }

    public function get_elementary_subjects()
    {
        // Adjust 'department_name' or 'level' column depending on your DB structure
        $this->db->select('subject_name');
        $this->db->from('subject_tbl');
        $this->db->where('department_name', 'Elementary');
        $query = $this->db->get();

        return $query->result_array(); // Returns array of subjects
    }


    public function get_teachers_grouped_by_department($school_id)
    {
        $query = $this->db
            ->select('teacher_tbl.entity_id, teacher_tbl.fname, teacher_tbl.lname, department_tbl.department_name')
            ->from('teacher_tbl')
            ->join('department_tbl', 'teacher_tbl.Department = department_tbl.id', 'left')
            ->where('teacher_tbl.school_ID', $school_id)
            ->get();

        $result = [];
        foreach ($query->result_array() as $row) {
            $dept = $row['department_name'];
            if (!isset($result[$dept])) $result[$dept] = [];
            $result[$dept][] = $row;
        }
        return $result;
    }

    public function get_all_teachers($s_ID)
    {
        return $this->db
            ->select('teacher_tbl.teacher_id, teacher_tbl.fname, teacher_tbl.mname, teacher_tbl.lname, teacher_tbl.suffix, teacher_tbl.Department, department_tbl.department_name')
            ->from('teacher_tbl')
            ->join('department_tbl', 'teacher_tbl.Department = department_tbl.id', 'left')
            ->where('department_tbl.s_ID', $s_ID)
            ->order_by('teacher_tbl.lname', 'ASC')
            ->get()
            ->result_array();
    }


    public function assign_teacher_to_subject($school_id, $section_name, $subject_name, $teacher_id)
    {
        $existing = $this->db->get_where('sched_tbl', [
            's_ID' => $school_id,
            'section_name' => $section_name,
            'subject_name' => $subject_name
        ])->row_array();

        if ($existing) {
            $this->db->where('id', $existing['id'])->update('sched_tbl', ['teacher_id' => $teacher_id]);
        } else {
            $this->db->insert('sched_tbl', [
                's_ID' => $school_id,
                'section_name' => $section_name,
                'subject_name' => $subject_name,
                'teacher_id' => $teacher_id
            ]);
        }
    }

    public function check_existing_schedule($grade_level, $section_ID, $subject_ID, $day_str, $time_start, $time_end)
    {
        return $this->db->where('grade_level', $grade_level)
            ->where('section_ID', $section_ID)
            ->where('subject_ID', $subject_ID)
            ->where('day', $day_str)
            ->where('time_start', $time_start)
            ->where('time_end', $time_end)
            ->get('schedule_tbl')
            ->row();
    }

    public function update_teacher_in_schedule($sched_ID, $teacher_ID)
    {
        return $this->db->where('sched_ID', $sched_ID)
            ->update('schedule_tbl', ['teacher_ID' => $teacher_ID]);
    }

    public function check_existing_schedule_tbl($section_ID, $subject_ID, $school_ID, $sy_ID)
    {
        $this->db->where('section_ID', $section_ID);
        $this->db->where('subject_ID', $subject_ID);
        $this->db->where('school_ID', $school_ID);
        $this->db->where('sy_ID', $sy_ID);

        $query = $this->db->get('schedule_tbl');
        return $query->row(); // returns null if not found
    }

    public function save_assignment($data)
    {
        return $this->db->insert('schedule_tbl', $data);
    }

    public function get_schedule_by_grade_section($school_ID, $grade_level, $section_ID, $sy_ID)
    {
        $this->db->select('
            sched.sched_ID,
            sched.subject_ID,
            sched.teacher_ID,
            sched.grade_level,
            sched.section_ID,
            sched.time_start,
            sched.time_end,
            sched.day,
            t.fname, t.mname, t.lname, t.suffix,
            sub.subject_name AS subject_Name,
            sub.Department_ID AS subject_department_id
        ');
        $this->db->from('schedule_tbl AS sched');
        $this->db->join('teacher_tbl AS t', 't.teacher_id = sched.teacher_ID', 'left');
        $this->db->join('subject_tbl AS sub', 'sub.subject_ID = sched.subject_ID', 'left');
        $this->db->where('sched.school_ID', $school_ID);
        $this->db->where('sched.grade_level', $grade_level);
        $this->db->where('sched.section_ID', $section_ID);
        $this->db->where('sched.sy_ID', $sy_ID);
        $this->db->order_by('sched.time_start', 'ASC');

        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_teachers_by_subject($subject_ID)
    {
        // Step 1: Get the Department_ID of the given subject
        $this->db->select('Department_ID');
        $this->db->where('subject_ID', $subject_ID);
        $subject = $this->db->get('subject_tbl')->row_array();

        if (!$subject) {
            return []; // No subject found
        }

        $department_ID = $subject['Department_ID'];

        // Step 2: Get all teachers under that department
        $this->db->where('Department', $department_ID);
        return $this->db->get('teacher_tbl')->result_array();
    }

    public function get_schedule_by_id($sched_ID)
    {
        $this->db->where('sched_ID', $sched_ID);
        return $this->db->get('schedule_tbl')->row_array();
    }

    public function delete_schedule($sched_ID)
    {
        return $this->db->where('sched_ID', $sched_ID)
            ->delete('schedule_tbl');
    }

    public function update_schedule($sched_ID, $data)
    {
        $this->db->where('sched_ID', $sched_ID);
        return $this->db->update('schedule_tbl', $data);
    }
}
