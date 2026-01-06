<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property Teacher\Dashboard_Model      	$Dashboard_Model
 * @property Teacher\Attendance_model       $Attendance_model
 * @property Teacher\Grades_Model      		$Grades_Model
 * @property Teacher\Sy_Model      			$Sy_Model
 */

class Auth extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		// Session check
		// Load the model from the "teacher" folder
		$this->load->model('Teacher/Update_Teacher_Model');
		$this->load->model('Teacher/Attendance_model');
		$this->load->model('Admin/Section_Model');
		$this->load->model('Teacher/Dashboard_Model');
		$this->load->model('Teacher/Grades_Model');
		$this->load->model('Teacher/Sy_Model');
		$this->load->helper(['form', 'url']);
	}

	public function logout()
	{
		// Remove specific session data
		$this->session->unset_userdata([
			'teacher_logged_in',
			'teacher_id',
			'teacher_name'
		]);

		// Destroy the entire session
		$this->session->sess_destroy();

		// Regenerate session ID for security
		session_regenerate_id(true);

		// Optional: set a flash message
		$this->session->set_flashdata('success', 'You have been logged out successfully.');

		// Redirect to login page
		redirect('Teacher_portal');
	}

	public function index()
	{
		if (isset($_SESSION['teacher_logged_in'])) {
			$status = $_SESSION['teacher_logged_in'];
			if ($status == "logged_in") {
				redirect('Teacher_dashboard');
			} else {
				$this->load->view('Teacher/index');
			}
		} else {
			$this->load->view('Teacher/index');
		}
	}

	public function dashboard()
	{
		if (
			!isset($_SESSION['teacher_logged_in']) ||
			$_SESSION['teacher_logged_in'] !== 'logged_in'
		) {
			redirect('Teacher_portal');
		}

		$s_ID = $_SESSION['school_ID'];
		$teacher_ID = $_SESSION['teacher_id'];
		$teacher_entity_ID = $_SESSION['entity_id'];

		$data['teacher_data'] = $this->Dashboard_Model->get_Teacher_info($teacher_entity_ID);
		$data['schedule_data'] = $this->Dashboard_Model->get_teacher_schedule($s_ID, $teacher_ID);

		// ✅ current and next class schedult
		$data['current_class'] = $this->Dashboard_Model->get_current_class($teacher_ID);
		$data['next_class']    = $this->Dashboard_Model->get_next_class($teacher_ID);


		$this->load->view('Teacher/header/header', $data);
		$this->load->view('Teacher/dashboard', $data);
	}

	public function teacher_profile()
	{
		if (isset($_SESSION['teacher_logged_in'])) {
			$status = $_SESSION['teacher_logged_in'];
			if ($status == "logged_in") {

				$this->load->view('Teacher/subpage/teacher_profile');
			} else {
				redirect('Teacher_portal');
			}
		} else {
			redirect('Teacher_portal');
		}
	}

	public function section_subject($subject_ID, $section_id)
	{
		if (!isset($_SESSION['teacher_logged_in']) || $_SESSION['teacher_logged_in'] !== "logged_in") {
			redirect('Teacher_portal');
			return;
		}

		$s_ID = $_SESSION['school_ID'];
		$teacher_entity_ID = $_SESSION['entity_id'];

		$latest_sy   = $this->Sy_Model->get_latest_sy($s_ID);
		$school_year = $latest_sy ? $latest_sy['SY_ID'] : null;

		// Teacher info
		$data['teacher_data'] = $this->Dashboard_Model->get_Teacher_info($teacher_entity_ID);

		// Subject & section
		$data['subject'] = $this->Section_Model->get_subject_details($subject_ID, $s_ID);
		$data['section'] = $this->Section_Model->get_section_details($section_id, $s_ID);

		// Teachers & students
		$data['teachers'] = $this->Section_Model->get_teachers_by_section($section_id, $s_ID);

		$data['teacher_ID'] = $teacher_entity_ID;
		$data['school_ID']  = $s_ID;
		$data['section_ID'] = (int)$section_id;
		$data['subject_ID'] = (int)$subject_ID;
		$data['date']       = date('Y-m-d');

		// STUDENTS (for input table & matrix)
		$data['students'] = $this->Attendance_model
			->get_students_by_section($data['section_ID'], $data['school_ID']);

		//echo '<pre>';
		//print_r($data['students']);
		//echo '</pre>';

		// TODAY'S attendance (for input defaults if needed)
		$data['attendance'] = $this->Attendance_model
			->get_attendance_today(
				$data['section_ID'],
				$data['subject_ID'],
				$data['date']
			);

		/* =========================================================
	   🔥 ADD THIS BLOCK FOR ATTENDANCE MATRIX VIEW
	   ========================================================= */

		// 1️⃣ Get distinct attendance dates (columns)
		$dates_raw = $this->Attendance_model
			->get_attendance_dates($data['section_ID'], $data['subject_ID']);

		$attendance_dates = array_column($dates_raw, 'attendance_date');

		// 2️⃣ Get students + attendance (LEFT JOIN)
		$matrix_rows = $this->Attendance_model
			->get_attendance_matrix($data['section_ID'], $data['subject_ID']);

		// 3️⃣ Build attendance map [student_entity_ID][date] = status
		$attendance_map = [];

		foreach ($matrix_rows as $row) {
			if (!empty($row['attendance_date'])) {
				$attendance_map[$row['entity_ID']][$row['attendance_date']] = $row['status'];
			}
		}

		$data['attendance_dates'] = $attendance_dates;
		$data['attendance_map']   = $attendance_map;

		/* =========================================
       👨‍🎓 STUDENTS + GRADES (🔥 THIS PART)
    	========================================= */
		$data['student_grades'] =
			$this->Grades_Model->get_students_with_grades(
				$s_ID,
				$section_id,
				$subject_ID,
				$school_year
			);

		// Detect if class record exists
		$has_class_record = false;
		$grades_map = [];

		foreach ($data['student_grades'] as $row) {

			if (!empty($row['grade_id'])) {
				$has_class_record = true;
			}

			$grades_map[] = [
				'info' => [
					'grade_id' 	=> $row['grade_id'],
					'Student_ID' 	=> $row['Student_ID'],
					'fname' 		=> $row['fname'],
					'mname' 		=> $row['mname'],
					'lname' 		=> $row['lname'],
				],
				'First'  => $row['first_grading'],
				'Second' => $row['second_grading'],
				'Third'  => $row['third_grading'],
				'Fourth' => $row['forth_grading'],
			];
		}

		$data['grades_map']       = $grades_map;
		$data['has_class_record'] = $has_class_record;

		// Load views
		$this->load->view('Teacher/header/header', $data);
		$this->load->view('teacher/subpage/section_subject', $data);
	}
}
