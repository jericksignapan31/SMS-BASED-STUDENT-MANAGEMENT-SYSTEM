<?php

class Student_Model extends CI_Model
{

    function get_SY($s_ID)
    {
        // Ensure consistent key casing expected by views/controllers
        $this->db->select('sy_ID AS SY_ID, school_ID, s_ID, SY, status, no_max_students_per_classroom');
        $this->db->where('school_ID', $s_ID);
        $this->db->order_by('sy_ID', 'DESC'); // Order from latest to oldest
        $this->db->limit(1); // Only get the latest
        $query = $this->db->get('sy_tbl');
        return $query->row_array(); // Return single latest SY row with SY_ID alias
    }

    public function student_exists_by_id($studentID, $school_ID)
    {
        return $this->db
            ->where('Student_ID', $studentID)
            ->where('school_ID', $school_ID)
            ->get('students_tbl')
            ->num_rows() > 0;
    }

    public function student_exists_by_name($fname, $lname, $mname, $suffix, $school_ID)
    {
        return $this->db
            ->where('fname', $fname)
            ->where('lname', $lname)
            ->where('mname', $mname)
            ->where('suffix', $suffix)
            ->where('school_ID', $school_ID)
            ->get('students_tbl')
            ->num_rows() > 0;
    }

    function get_all_sections($s_ID, $sy_room_limit)
    {
        $this->db->select('section_tbl.section_ID, section_tbl.school_ID, section_tbl.section_name AS section_Name, section_tbl.grade_level');
        $this->db->from('section_tbl');
        $this->db->where('section_tbl.school_ID', $s_ID);
        $this->db->order_by('section_tbl.grade_level', 'ASC');

        // Join enrollment count per section
        $this->db->join(
            '(SELECT section_ID, COUNT(*) AS enrolled_count 
          FROM enrollment_tbl 
          GROUP BY section_ID) AS e_count',
            'section_tbl.section_ID = e_count.section_ID',
            'left'
        );

        // Exclude sections where enrolled_count >= $sy_room_limit
        $this->db->where('(e_count.enrolled_count IS NULL OR e_count.enrolled_count < ' . (int)$sy_room_limit . ')', null, false);

        return $this->db->get()->result_array();
    }

    public function get_students_with_parents($school_id, $sy_id)
    {
        $this->db->select("
            s.entity_ID                               AS student_entity_id,
            s.student_ID                              AS Student_ID,
            s.fname, s.lname, s.mname, s.suffix,
            s.gender, s.birthdate, s.email,
            s.address_province                        AS province,
            s.address_city                            AS city,
            s.address_barangay                        AS barangay,
            s.address_street                          AS street,
            s.school_ID,

            p.parent_ID                               AS parent_entity_id,
            p.parent_gardian_name                     AS parent_gardian,
            p.parent_gardian_contact_no               AS parent_gardian_contact_no,
            p.parent_gardian_contact_email            AS parent_gardian_contact_email,
            p.parent_gardian_contact_address_province AS parent_province,
            p.parent_gardian_contact_address_city     AS parent_city,
            p.parent_gardian_contact_address_barangay AS parent_barangay,
            p.parent_gardian_contact_address_street   AS parent_street,
            p.student_Entity_ID,
            sec.grade_level                           AS grade_lvl,

            /* 1 if enrolled in current SY, else 0 */
            CASE WHEN e.enrollment_ID IS NULL THEN 0 ELSE 1 END AS is_enrolled_current_sy
        ", false);

        $this->db->from('students_tbl s');

        // If some students may not have a parent row yet, use LEFT join
        $this->db->join('parents_tbl p', 'p.student_Entity_ID = s.entity_ID', 'left');

        // Join enrollment for the current SY only (adjust table/columns as needed)
        $this->db->join(
            'enrollment_tbl e',
            'e.student_ID = s.entity_ID AND e.sy_ID = ' . $this->db->escape($sy_id),
            'left'
        );

        // Join section to get grade level
        $this->db->join('section_tbl sec', 'sec.section_ID = e.section_ID', 'left');

        if (!empty($school_id)) {
            $this->db->where('s.school_ID', $school_id);
        }

        return $this->db->get()->result_array();
    }

    public function get_by_lrn($student_id)
    {
        return $this->db->get_where('students_tbl', ['student_id' => $student_id])->row_array();
    }

    function enroll_student($enrollment_data)
    {
        return $this->db->insert('enrollment_tbl', $enrollment_data);
    }

    public function get_student_by_id($id)
    {
        $this->db->select('
            students_tbl.*,
            students_tbl.student_ID AS Student_ID,
            enrollment_tbl.*,
            section_tbl.section_name AS section_Name,
            section_tbl.grade_level AS grade_lvl,

            students_tbl.entity_ID AS student_entity_ID,
            parents_tbl.parent_ID AS parent_entity_ID,

            parents_tbl.*
        ');

        $this->db->from('students_tbl');

        // Enrollment
        $this->db->join(
            'enrollment_tbl',
            'enrollment_tbl.student_ID = students_tbl.entity_ID',
            'left'
        );

        // Parent
        $this->db->join(
            'parents_tbl',
            'parents_tbl.student_Entity_ID = students_tbl.entity_ID',
            'left'
        );

        // Section
        $this->db->join(
            'section_tbl',
            'section_tbl.section_ID = enrollment_tbl.section_ID',
            'left'
        );

        $this->db->where('students_tbl.entity_ID', (int) $id);

        return $this->db->get()->row_array();
    }

    function get_all_students($sy_ID, $s_ID)
    {
        $this->db->select('
            students_tbl.*,
            students_tbl.student_ID AS Student_ID,
            section_tbl.grade_level AS grade_lvl,
            section_tbl.section_ID AS section_ID,
            section_tbl.section_name AS section_Name,
            section_tbl.grade_level AS section_grade_level,
            parents_tbl.parent_ID AS parent_entity_ID,
            parents_tbl.parent_gardian_name,
            parents_tbl.parent_gardian_contact_no,
            parents_tbl.parent_gardian_contact_email
        ');

        $this->db->from('students_tbl');

        // Filter by school
        $this->db->where('students_tbl.school_ID', $s_ID);

        // Join enrollment (filter SY in JOIN condition)
        $this->db->join(
            'enrollment_tbl',
            'students_tbl.entity_ID = enrollment_tbl.student_ID 
         AND enrollment_tbl.sy_ID = ' . $this->db->escape($sy_ID),
            'left'
        );

        // ✅ Join parents_tbl directly since student_parent_tbl is missing
        $this->db->join(
            'parents_tbl',
            'parents_tbl.student_Entity_ID = students_tbl.entity_ID',
            'left'
        );

        // Join section
        $this->db->join(
            'section_tbl',
            'enrollment_tbl.section_ID = section_tbl.section_ID',
            'left'
        );

        $this->db->order_by('students_tbl.Student_ID', 'DESC');

        return $this->db->get()->result_array();
    }

    function delete_student($id)
    {
        // Delete from enrollment_tbl first (to avoid foreign key constraint issues)
        $this->db->where('student_ID', $id);
        $this->db->delete('enrollment_tbl');

        // Then delete from student_tbl
        $this->db->where('entity_ID', $id);
        return $this->db->delete('students_tbl'); // Only one return
    }

    public function delete_parent($student_entity_id)
    {
        $this->db->where('student_Entity_ID', $student_entity_id);
        return $this->db->delete('parents_tbl');
    }

    function insert_student($data)
    {
        $this->db->insert('students_tbl', $data);
        return $this->db->insert_id();
    }

    function insert_parent($data)
    {
        $this->db->insert('parents_tbl', $data);
        return $this->db->insert_id();
    }

    public function get_parent_by_name($parent_name)
    {
        $this->db->where('LOWER(parent_gardian_name)', strtolower($parent_name));
        return $this->db->get('parents_tbl')->row();
    }

    public function link_parent_student($link_parent_student)
    {
        $this->db->insert('student_parent_tbl', $link_parent_student);
        return $this->db->insert_id();
    }

    public function student_exists_by_id_for_update($studentID, $school_ID, $id)
    {
        return $this->db
            ->where('Student_ID', $studentID)
            ->where('school_ID', $school_ID)
            ->where('entity_ID !=', $id) // Exclude the student being updated
            ->get('students_tbl')
            ->num_rows() > 0;
    }

    public function student_exists_by_name_for_update($fname, $lname, $mname, $suffix, $school_ID, $id)
    {
        return $this->db
            ->where('fname', $fname)
            ->where('lname', $lname)
            ->where('mname', $mname)
            ->where('suffix', $suffix)
            ->where('school_ID', $school_ID)
            ->where('entity_ID !=', $id)  // Exclude current record
            ->get('students_tbl')
            ->num_rows() > 0;
    }

    public function update_student($student_entity_id, $data)
    {
        $this->db->where('entity_ID', $student_entity_id);
        $this->db->update('students_tbl', $data);
        return $student_entity_id; // return ID in case controller needs it
    }

    public function update_parent($student_entity_id, $data, $parent_entity_id)
    {
        $this->db->where('parent_ID', $parent_entity_id);
        $this->db->update('parents_tbl', $data);
    }

    public function update_enrolled_student($student_entity_id, $data)
    {
        $this->db->where('student_ID', $student_entity_id);
        $this->db->update('enrollment_tbl', $data);
    }

    public function search_student($clean_query)
    {
        $like     = $this->db->escape_like_str(trim($clean_query));
        $likeWild = '%' . $like . '%';

        $this->db->select('
            students_tbl.*,
            students_tbl.student_ID AS Student_ID,
            section_tbl.grade_level AS grade_lvl,
            parents_tbl.parent_gardian_contact_no,
            parents_tbl.parent_gardian_contact_email,
            section_tbl.section_ID AS section_ID,
            section_tbl.section_name AS section_Name,
            section_tbl.grade_level AS section_grade_level
        ');
        $this->db->from('students_tbl');

        // Latest enrollment per student (MySQL: ROW_NUMBER -> rn = 1)
        $latestEnrollSub = "
        (
            SELECT  e.student_ID,
                    e.section_ID,
                    e.sy_ID
            FROM (
                SELECT  e.student_ID,
                        e.section_ID,
                        e.sy_ID,
                        ROW_NUMBER() OVER (
                            PARTITION BY e.student_ID
                            ORDER BY e.sy_ID DESC
                        ) AS rn
                FROM enrollment_tbl e
            ) e
            WHERE e.rn = 1
        ) e_latest ";

        // Join latest enrollment
        $this->db->join($latestEnrollSub, 'e_latest.student_ID = students_tbl.entity_ID', 'left', false);

        // Parents
        $this->db->join('parents_tbl', 'students_tbl.entity_ID = parents_tbl.Student_entity_ID', 'left');

        // Section (from latest enrollment)
        $this->db->join('section_tbl', 'e_latest.section_ID = section_tbl.section_ID', 'left');

        // Search conditions
        $this->db->group_start();
        $this->db->like('students_tbl.Student_ID', $clean_query);
        $this->db->or_like('students_tbl.fname',   $clean_query);
        $this->db->or_like('students_tbl.lname',   $clean_query);
        $this->db->or_like('students_tbl.mname',   $clean_query);
        $this->db->or_like('students_tbl.email',   $clean_query);
        $this->db->or_like('section_tbl.grade_level',   $clean_query); // NOTE: from section_tbl

        // Name combinations (MySQL CONCAT)
        $this->db->or_where(
            "LOWER(CONCAT(TRIM(students_tbl.fname), ' ', TRIM(students_tbl.lname))) LIKE " .
                $this->db->escape(strtolower($likeWild)),
            null,
            false
        );
        $this->db->or_where(
            "LOWER(CONCAT(TRIM(students_tbl.fname), ' ', TRIM(students_tbl.mname), ' ', TRIM(students_tbl.lname))) LIKE " .
                $this->db->escape(strtolower($likeWild)),
            null,
            false
        );
        $this->db->group_end();

        $this->db->order_by('students_tbl.Student_ID', 'DESC');

        return $this->db->get()->result_array();
    }

    public function get_student_full_info($entity_ID, $school_ID)
    {
        // Get latest SY_ID
        $latestSY = $this->db
            ->select('SY_ID')
            ->where('school_ID', $school_ID)
            ->order_by('SY_ID', 'DESC')
            ->limit(1)
            ->get('sy_tbl')
            ->row();

        if (!$latestSY) {
            return null;
        }

        $SY_ID = (int) $latestSY->SY_ID;

        return $this->db
            ->select('
                students_tbl.*,
                enrollment_tbl.*,
                section_tbl.*,
                parents_tbl.*   -- ✅ ALL parent columns
            ')
            ->from('students_tbl')

            // Enrollment (latest SY only)
            ->join(
                'enrollment_tbl',
                'enrollment_tbl.student_ID = students_tbl.entity_ID
             AND enrollment_tbl.sy_ID = ' . $SY_ID,
                'left'
            )

            // Section
            ->join(
                'section_tbl',
                'section_tbl.section_ID = enrollment_tbl.section_ID',
                'left'
            )

            // Parent (Direct join as student_parent_tbl is missing)
            ->join(
                'parents_tbl',
                'parents_tbl.student_Entity_ID = students_tbl.entity_ID',
                'left'
            )

            ->where('students_tbl.entity_ID', (int) $entity_ID)
            ->get()
            ->row_array();
    }

    public function get_student_grades($student_entity_ID)
    {
        $this->db->select("
            sy.SY_ID,
            sy.SY,
            s.subject_name,

            AVG(CAST(NULLIF(g.first_grading,  '') AS SIGNED)) AS first_avg,
            AVG(CAST(NULLIF(g.second_grading, '') AS SIGNED)) AS second_avg,
            AVG(CAST(NULLIF(g.third_grading,  '') AS SIGNED)) AS third_avg,
            AVG(CAST(NULLIF(g.forth_grading,  '') AS SIGNED)) AS fourth_avg
        ", false);

        $this->db->from('grades_tbl g');

        $this->db->join('subject_tbl s', 's.subject_ID = g.subject_ID');
        $this->db->join('sy_tbl sy', 'sy.SY_ID = g.SY');

        $this->db->where('g.student_entity_ID', $student_entity_ID);

        $this->db->group_by(['sy.SY_ID', 'sy.SY', 's.subject_name']);
        $this->db->order_by('sy.SY_ID', 'ASC');
        $this->db->order_by('s.subject_name', 'ASC');

        return $this->db->get()->result();
    }
}
