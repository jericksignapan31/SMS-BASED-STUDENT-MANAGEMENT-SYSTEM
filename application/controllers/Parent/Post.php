<?php
defined('BASEPATH') or exit('No direct script access allowed');
/**
 * @property Parent\Login_Model        $Login_Model
 */
class Post extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        // Load the model from the "teacher" folder
        $this->load->model('Parent/Login_Model');
        $this->load->helper(['form', 'url']);
    }

    public function login()
    {
        $email    = $this->input->post('email');
        $password = $this->input->post('password');

        $this->load->model('Parent/Login_Model');

        $userInfo = $this->Login_Model->getUserByEmail($email);

        if ($userInfo && password_verify($password, $userInfo->password)) {

            // 🔹 STEP 1: Get student_entity_ID via parent record
            $student_entity_ID = $userInfo->student_Entity_ID;

            if (!$student_entity_ID) {
                // If not in columns, try model (safeguard)
                $student_entity_ID = $this->Login_Model->get_student_id_by_parent($userInfo->parent_ID);
            }

            if (!$student_entity_ID) {
                $this->session->set_flashdata(
                    'error-authentication',
                    'Parent account is not linked to any student.'
                );
                redirect('Parent_portal');
            }

            // 🔹 STEP 2: Get school_ID via student
            $school_ID = $this->Login_Model->get_school_id_by_student($student_entity_ID);

            if (!$school_ID) {
                $this->session->set_flashdata(
                    'error-authentication',
                    'Unable to determine school.'
                );
                redirect('Parent_portal');
            }

            // 🔹 STEP 3: Save session
            $session_data = array(
                'parent_id'          => $userInfo->parent_ID,
                'student_Entity_ID'  => $student_entity_ID,
                'school_ID'          => $school_ID,
                'parent_logged_in'   => 'logged_in'
            );

            $this->session->set_userdata($session_data);
            redirect('Parent_Dashboard');

        } else {
            $this->session->set_flashdata(
                'error-authentication',
                'Incorrect username or password'
            );
            redirect(base_url('Parent_portal'));
        }
    }
}
