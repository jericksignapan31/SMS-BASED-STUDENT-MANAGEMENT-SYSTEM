<?php

class Subject_Model extends CI_Model
{

    public function get_by_school_grouped($school_id, $department_id = null)
    {
        $grouped = [];
        for ($g = 1; $g <= 6; $g++) {
            $grouped[$g] = [];
        }

        if (empty($department_id)) {
            return $grouped;
        }

        $query = $this->db
            ->select('subject_ID, subject_Name, grade_lvl, Department_ID')
            ->from('subject_tbl')
            ->where('s_ID', $school_id)
            ->where('Department_ID', (int)$department_id)
            ->where_in('grade_lvl', [1, 2, 3, 4, 5, 6])
            ->order_by('grade_lvl ASC, subject_Name ASC')
            ->get();

        foreach ($query->result_array() as $row) {
            $grade = (int) $row['grade_lvl'];
            if (isset($grouped[$grade])) {
                $grouped[$grade][] = $row;
            }
        }

        return $grouped;
    }

    public function subject_exists($school_ID, $sub_name, $grade_lvl, $department_id)
    {
        // ✅ Clean and prepare input
        $school_id    = (int) $school_ID;
        $department_id = (int) $department_id;
        $grade_lvl     = (int) $grade_lvl;
        $sub_name      = trim($sub_name);

        // ✅ Build query step-by-step for readability
        $this->db->select('subject_ID')
            ->from('subject_tbl')
            ->where([
                's_ID'          => $school_id,
                'grade_lvl'     => $grade_lvl,
                'Department_ID' => $department_id
            ])
            ->where('subject_Name', $sub_name)
            ->limit(1);

        // ✅ Execute query
        $query = $this->db->get();

        // ✅ Return TRUE if subject exists, otherwise FALSE
        return ($query->num_rows() > 0);
    }

    public function create($subject_data)
    {
        return $this->db->insert('subject_tbl', $subject_data);
    }

    function delete_subject($subject_id)
    {
        $this->db->where('subject_ID', $subject_id);
        return $this->db->delete('subject_tbl');
    }

    public function update_subject($sub_ID, $data)
    {
        return $this->db->where('subject_ID', $sub_ID)
            ->update('subject_tbl', $data);
    }


    public function subject_exists_for_update($school_ID, $sub_name, $grade_lvl, $sub_ID)
    {
        $this->db->where('s_ID', $school_ID)
            ->where('subject_Name', $sub_name)
            ->where('grade_lvl', $grade_lvl);

        if (!empty($sub_ID)) {
            $this->db->where('subject_ID !=', $sub_ID);
        }

        $query = $this->db->get('subject_tbl');
        return $query->num_rows() > 0;
    }

    public function get_sections_by_grade($school_id, $grade_level)
    {
        return $this->db
            ->select('section_Name')
            ->from('section_tbl')
            ->where('school_ID', $school_id)
            ->where('grade_level', $grade_level)
            ->order_by('section_Name', 'ASC')
            ->get()
            ->result_array();
    }

    public function get_subjects_by_grade($s_ID, $grade_lvl)
    {
        return $this->db
            ->select('*')
            ->from('subject_tbl')
            ->where('s_ID', $s_ID)
            ->where('grade_lvl', $grade_lvl)
            ->order_by('subject_Name', 'ASC')
            ->get()
            ->result_array();
    }
}
