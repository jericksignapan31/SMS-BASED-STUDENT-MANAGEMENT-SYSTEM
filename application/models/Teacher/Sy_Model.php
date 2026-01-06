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
            ->where('school_ID', $school_ID)
            ->order_by('SY', 'DESC') // or created_at / sy_ID
            ->limit(1)
            ->get('sy_tbl')
            ->row_array();
    }
}
