<?php

class Dashboard_model extends CI_Model
{

    function get_Teacher_info($teacher_entity_ID)
    {
        $this->db->where('entity_id', $teacher_entity_ID);
        $query = $this->db->get('teacher_tbl');
        return $query->result_array();
    }

    public function get_teacher_schedule($school_ID, $teacher_ID)
    {
        $this->db->select("
            sch.sched_ID,
            sch.subject_ID,
            sch.day,
            sch.time_start,
            sch.time_end,
            sch.teacher_ID,

            sec.section_ID,
            sec.section_name,
            sec.grade_level,

            subj.subject_ID AS subj_id,
            subj.subject_Name
        ");
        $this->db->from('schedule_tbl sch');
        $this->db->join('section_tbl sec', 'sec.section_ID = sch.section_ID');
        $this->db->join('subject_tbl subj', 'subj.subject_ID = sch.subject_ID');
        $this->db->where('sch.school_ID', $school_ID);
        $this->db->where('sch.teacher_ID', $teacher_ID);
        $this->db->order_by('sch.day', 'ASC');
        $this->db->order_by('sch.time_start', 'ASC');

        return $this->db->get()->result_array();
    }

    public function get_current_class($teacher_ID)
    {
        $today = date('l');      // e.g. Tuesday
        $now   = date('H:i:s');  // e.g. 13:05:25

        $sql = "
            SELECT
                s.sched_ID,
                sec.grade_level,
                s.section_ID,
                sec.section_name,
                s.subject_ID,
                sub.subject_name,
                s.time_start,
                s.time_end
            FROM schedule_tbl s
            INNER JOIN subject_tbl sub
                ON sub.subject_ID = s.subject_ID
            INNER JOIN section_tbl sec
                ON sec.section_ID = s.section_ID
            WHERE s.teacher_ID = ?
            AND s.day LIKE ?
            AND CAST(TRIM(s.time_start) AS TIME) <= CAST(? AS TIME)
            AND CAST(TRIM(s.time_end) AS TIME)   >= CAST(? AS TIME)
            ORDER BY CAST(TRIM(s.time_start) AS TIME) ASC
            LIMIT 1
        ";

        $query = $this->db->query($sql, [
            $teacher_ID,
            "%{$today}%",
            $now,
            $now
        ]);

        return $query->row();
    }


    public function get_next_class($teacher_ID)
    {
        $today = date('l');
        $now   = date('H:i:s');

        $sql = "
            SELECT
                s.sched_ID,
                sec.grade_level,
                s.section_ID,
                sec.section_name,
                s.subject_ID,
                sub.subject_name,
                s.time_start,
                s.time_end
            FROM schedule_tbl s
            INNER JOIN subject_tbl sub
                ON sub.subject_ID = s.subject_ID
            INNER JOIN section_tbl sec
                ON sec.section_ID = s.section_ID
            WHERE s.teacher_ID = ?
            AND s.day LIKE ?
            AND CAST(TRIM(s.time_start) AS TIME) > CAST(? AS TIME)
            ORDER BY CAST(TRIM(s.time_start) AS TIME) ASC
            LIMIT 1
        ";

        $query = $this->db->query($sql, [
            $teacher_ID,
            "%{$today}%",
            $now
        ]);

        return $query->row();
    }

}
