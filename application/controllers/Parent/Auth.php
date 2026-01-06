<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property Teacher\Sy_Model           $Sy_Model
 * @property Parent\Student_model   	$Student_model
 * @property CI_Input $input
 * @property CI_Session $session
 * @property CI_Upload $upload
 * @property CI_Loader $load
 */

class Auth extends CI_Controller
{

	public function index()
	{
		if (isset($_SESSION['parent_logged_in'])) {
			$status = $_SESSION['parent_logged_in'];
			if ($status == "logged_in") {
				redirect('Parent_Dashboard');
			} else {
				$this->load->view('Parent/index');
			}
		} else {
			$this->load->view('Parent/index');
		}
	}

	public function logout()
	{
		$this->session->unset_userdata('parent_logged_in'); // Remove session data
		redirect('Parent_portal'); // Redirect to the login page
	}

	public function Parent_Dashboard()
	{
		if (isset($_SESSION['parent_logged_in'])) {
			$status = $_SESSION['parent_logged_in'];
			if ($status == "logged_in") {
				$this->load->view('Parent/dashboard');
			} else {
				$this->load->view('Parent/index');
			}
		} else {
			$this->load->view('Parent/index');
		}
	}

	public function check_student()
	{
		if (isset($_SESSION['parent_logged_in']) && $_SESSION['parent_logged_in'] === 'logged_in') {

			$this->load->model('Parent/Student_model');
			$parent_id = $_SESSION['parent_id'];

			$student_count = $this->Student_model->count_by_parent($parent_id);

			if ($student_count > 1) {
				redirect('Parent_Student_list');
			} elseif ($student_count == 1) {
				redirect('Student_Information');
			} else {
				$this->session->set_flashdata('error', 'No student record found.');
				redirect('check_student');
			}
		} else {
			redirect('Parent_portal');
		}
	}

	public function student_list()
	{
		if (isset($_SESSION['parent_logged_in']) && $_SESSION['parent_logged_in'] === 'logged_in') {
			$this->load->model('Parent/Student_model');
			$parent_id = $_SESSION['parent_id'];

			// Get students linked to this parent
			$data['students'] = $this->Student_model->get_student_by_parent($parent_id);


			$this->load->view('Parent/Student_list', $data);
		} else {
			redirect('Parent_portal');
		}
	}

	public function student_information()
	{
		if (isset($_SESSION['parent_logged_in']) && $_SESSION['parent_logged_in'] === 'logged_in') {
			$this->load->model('Parent/Student_model');
			$parent_id = $_SESSION['parent_id'];

			// Get students linked to this parent
			$data['students'] = $this->Student_model->get_student_by_parent($parent_id);


			$this->load->view('Parent/student_information', $data);
		} else {
			redirect('Parent_portal');
		}
	}

	public function perstudent_view($student_entity_ID)
	{
		if (!isset($_SESSION['parent_logged_in']) || $_SESSION['parent_logged_in'] !== 'logged_in') {
			redirect('Parent_portal');
		}

		$this->load->model('Parent/Student_model');

		$student = $this->Student_model->get_student_info_by_id($student_entity_ID);

		if (!$student) {
			show_error('Student not found.');
		}

		$data['student']     = $student;
		$data['grades']      = $this->Student_model->get_student_grades_by_sy(
			$student_entity_ID,
			$this->Student_model->get_latest_sy_id()
		);
		$data['attendance']  = $this->Student_model->get_student_attendance_by_sy(
			$student_entity_ID,
			$this->Student_model->get_latest_sy_id()
		);
		$data['SPR']         = $this->Student_model->get_student_SPR(
			$student_entity_ID,
			$this->Student_model->get_latest_sy_id()
		);

		$this->load->view('Parent/student_information', $data);
	}

	public function phpinfo() {
		$this->load->view('phpinfo');
	}
}
