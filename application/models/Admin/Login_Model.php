<?php 

class Login_model extends CI_Model {

    public function getUserByEmail($email)
    {
        $this->db->where('email', $email);
        $query = $this->db->get('admin_tbl');

        if ($query->num_rows() == 1) {
            return $query->row(); // Return the user record (includes hashed password)
        }

        return false;
    }

    function getUserInfo($email, $password)
    {
        $this->db->select('admin_ID, school_ID'); // select both fields
        $this->db->from('admin_tbl');
        $this->db->where('email', $email);
        $this->db->where('password', $password); // consider hashing in production

        $query = $this->db->get();
        if ($query->num_rows() == 1) {
            return $query->row(); // return the entire row as object
        }
        return false;
    }
}