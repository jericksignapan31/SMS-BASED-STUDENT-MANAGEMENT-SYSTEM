<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Department_Model extends CI_Model
{

    private $table = 'department_tbl';

    public function __construct()
    {
        parent::__construct();
    }

    public function get_departments_by_school($school_ID)
    {
        return $this->db
            ->where('s_ID', $school_ID)
            ->order_by('department_name', 'ASC')
            ->get('department_tbl')
            ->result_array();
    }

    public function department_exists($school_ID, $dep_name)
    {
        return $this->db
            ->where('s_ID', $school_ID)
            ->where('department_name', $dep_name)
            ->limit(1)
            ->count_all_results($this->table) > 0;
    }

    /**
     * Create new department
     */
    public function create($data)
    {
        return $this->db->insert($this->table, $data);
    }
}
