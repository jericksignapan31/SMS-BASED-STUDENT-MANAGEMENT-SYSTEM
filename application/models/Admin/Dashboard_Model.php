<?php

class Dashboard_model extends CI_Model
{
    /* =========================
       ADMIN & SCHOOL YEAR
    ========================== */

    public function get_Admin($admin_ID)
    {
        return $this->db
            ->where('admin_ID', $admin_ID)
            ->get('admin_tbl')
            ->result_array();
    }

    public function get_SY($s_ID)
    {
        return $this->db
            ->select('sy_ID AS SY_ID, school_ID, s_ID, SY, status, no_max_students_per_classroom')
            ->where('school_ID', $s_ID)
            ->order_by('sy_ID', 'DESC')
            ->limit(1)
            ->get('sy_tbl')
            ->row_array();
    }

    /* =========================
       COUNTS
    ========================== */

    public function count_teachers()
    {
        return $this->db->count_all('teacher_tbl');
    }

    public function count_students()
    {
        return $this->db->count_all('students_tbl');
    }

    /* =========================
       GRADES STATUS
    ========================== */

    public function get_grades_status_count()
    {
        $sql = "
            SELECT
                SUM(first_grading  IS NOT NULL) AS graded_first,
                SUM(first_grading  IS NULL)     AS not_graded_first,

                SUM(second_grading IS NOT NULL) AS graded_second,
                SUM(second_grading IS NULL)     AS not_graded_second,

                SUM(third_grading  IS NOT NULL) AS graded_third,
                SUM(third_grading  IS NULL)     AS not_graded_third,

                SUM(forth_grading  IS NOT NULL) AS graded_fourth,
                SUM(forth_grading  IS NULL)     AS not_graded_fourth
            FROM grades_tbl
        ";

        return $this->db->query($sql)->row();
    }

    /* =========================
       MONTHLY ATTENDANCE AVG
       (FIXED – MYSQL)
    ========================== */

    public function get_monthly_attendance_avg($s_ID)
    {
        $sql = "
            SELECT
                DATE_FORMAT(attendance_date, '%Y-%m') AS month,
                AVG(
                    CASE status
                        WHEN 'Present' THEN 1
                        WHEN 'Late'    THEN 0.5
                        ELSE 0
                    END
                ) * 100 AS attendance_avg
            FROM attendance_tbl
            WHERE s_ID = ?
            GROUP BY DATE_FORMAT(attendance_date, '%Y-%m')
            ORDER BY DATE_FORMAT(attendance_date, '%Y-%m')
        ";

        return $this->db->query($sql, [$s_ID])->result();
    }

    /* =========================
       GRADING AVERAGES
       (FIXED – MYSQL)
    ========================== */

    public function get_grading_averages($s_ID)
    {
        $sql = "
            SELECT
                AVG(first_grading)  AS avg_first,
                AVG(second_grading) AS avg_second,
                AVG(third_grading)  AS avg_third,
                AVG(forth_grading)  AS avg_fourth
            FROM grades_tbl
            WHERE s_ID = ?
        ";

        return $this->db->query($sql, [$s_ID])->row();
    }
}
