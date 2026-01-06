<?php

class Section_Model extends CI_Model
{

    public function check_existing_section($section, $gLevel, $school_ID)
    {
        $this->db->where('section_Name', $section);
        $this->db->where('grade_level', $gLevel);
        $this->db->where('school_ID', $school_ID);
        $query = $this->db->get('section_tbl');

        return $query->num_rows() > 0;
    }

    function insert_section($data)
    {
        return $this->db->insert('section_tbl', $data);
    }

    function get_all_sections($s_ID)
    {
        $this->db->where('school_ID', $s_ID);
        $this->db->order_by('grade_level', 'ASC');
        $this->db->order_by('section_Name', 'ASC');
        return $this->db->get('section_tbl')->result_array();
    }

    function get_sections_with_enrollment_count($school_ID)
    {
        $this->db->select('
            section_tbl.section_ID,
            section_tbl.section_name,
            section_tbl.grade_level,
            COUNT(enrollment_tbl.section_ID) AS enrolled_count
        ');
        $this->db->from('section_tbl');
        $this->db->where('section_tbl.school_ID', $school_ID);
        $this->db->join('enrollment_tbl', 'enrollment_tbl.section_ID = section_tbl.section_ID', 'left');
        $this->db->group_by(['section_tbl.section_ID', 'section_tbl.section_name', 'section_tbl.grade_level']);
        $this->db->order_by('section_tbl.grade_level', 'ASC');

        return $this->db->get()->result_array();
    }

    public function check_duplicate_section($school_ID, $section_name, $grade_level, $exclude_section_ID)
    {
        $this->db->where('school_ID', $school_ID);
        $this->db->where('section_Name', $section_name);
        $this->db->where('grade_level', $grade_level);
        $this->db->where('section_ID !=', $exclude_section_ID); // Exclude current section

        $query = $this->db->get('section_tbl');
        return $query->num_rows() > 0; // returns TRUE if duplicate exists
    }

    public function update_section($data, $section_ID)
    {
        $this->db->where('section_ID', $section_ID);
        return $this->db->update('section_tbl', $data);
    }

    function delete_section($id)
    {
        $this->db->where('section_ID', $id);
        return $this->db->delete('section_tbl');
    }

    public function search_section($query)
    {
        $this->db->select('section_tbl.*, sy_tbl.SY');
        $this->db->from('section_tbl');
        $this->db->join('sy_tbl', 'sy_tbl.sy_ID = section_tbl.sy_ID');

        if (is_numeric($query)) {
            $this->db->where('grade_level', (int)$query);
        } else {
            $this->db->group_start();
            $this->db->like('section_Name', $query);
            $this->db->or_like('sy_tbl.SY', $query);
            $this->db->group_end();
        }

        // Sort alphabetically by section name (ascending)
        $this->db->order_by('section_Name', 'ASC');

        return $this->db->get()->result_array();
    }

    public function get_section_details($section_id, $s_ID)
    {
        return $this->db->where('section_ID', $section_id)
            ->get('section_tbl')
            ->row_array();
    }

    public function get_all_subject_in_section($s_ID, $grade_lvl, $section_id)
    {
        $sql = "
            SELECT 
                sub.subject_ID,
                sub.subject_Name,
                sub.grade_lvl,

                GROUP_CONCAT(
                    CONCAT(
                        sch.day, ' ',
                        sch.time_start, ' - ',
                        sch.time_end
                    )
                    ORDER BY sch.day, sch.time_start
                    SEPARATOR '\\n'
                ) AS schedule_details,

                MAX(t.teacher_ID) AS teacher_ID,
                MAX(t.fname) AS fname,
                MAX(t.lname) AS lname,
                MAX(t.mname) AS mname,
                MAX(t.suffix) AS suffix

            FROM subject_tbl AS sub

            LEFT JOIN schedule_tbl AS sch
                ON sch.subject_ID = sub.subject_ID
                AND sch.section_ID = ?

            LEFT JOIN teacher_tbl AS t
                ON t.teacher_ID = sch.teacher_ID

            WHERE sub.s_ID = ?
            AND sub.grade_lvl = ?

            GROUP BY 
                sub.subject_ID,
                sub.subject_Name,
                sub.grade_lvl

            ORDER BY sub.subject_Name ASC
        ";

        $query = $this->db->query($sql, [$section_id, $s_ID, $grade_lvl]);
        return $query->result_array();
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

    public function get_subject_details($subject_ID, $s_ID)
    {
        return $this->db
            ->select('subject_ID, subject_Name, grade_lvl, Department_ID')
            ->from('subject_tbl')
            ->where('subject_ID', $subject_ID)
            ->where('s_ID', $s_ID)
            ->get()
            ->row_array();
    }

    public function get_teachers_by_section($section_id, $school_id)
    {
        $sql = "
            SELECT DISTINCT 
                t.teacher_ID,
                t.fname,
                t.mname,
                t.lname,
                t.suffix,
                t.profile
            FROM teacher_tbl AS t
            INNER JOIN schedule_tbl AS sch ON sch.teacher_ID = t.teacher_ID
            INNER JOIN subject_tbl AS sub ON sub.subject_ID = sch.subject_ID
            WHERE sch.section_ID = ? 
            AND sub.s_ID = ?
            ORDER BY t.lname, t.fname
        ";

        $query = $this->db->query($sql, [$section_id, $school_id]);
        return $query->result_array();
    }


    public function get_students_by_section($section_id, $school_id)
    {
        $sql = "
            SELECT 
                s.Student_ID,
                s.entity_ID,
                s.fname,
                s.mname,
                s.lname,
                s.suffix,
                s.profile,
                e.grade_lvl,
                e.section_ID
            FROM students_tbl AS s
            INNER JOIN enrollment_tbl AS e 
                ON s.entity_ID = e.Student_entity_ID
            WHERE e.section_ID = ? 
            AND e.school_ID = ?
            ORDER BY s.lname ASC, s.fname
        ";

        $query = $this->db->query($sql, [$section_id, $school_id]);
        return $query->result_array();
    }
}
