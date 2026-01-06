<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sy_model extends CI_Model
{
    /**
     * Get latest School Year
     */
    public function get_latest_sy($school_ID)
    {
        return $this->db
            ->select('sy_ID AS SY_ID, school_ID, s_ID, SY, status, no_max_students_per_classroom')
            ->where('school_ID', $school_ID)
            ->order_by('sy_ID', 'DESC') // or created_at / SY
            ->limit(1)
            ->get('sy_tbl')
            ->row_array();
    }
}
