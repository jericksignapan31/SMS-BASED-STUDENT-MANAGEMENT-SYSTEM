<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property Admin\TeacherAssignment_Model   	$TeacherAssignment_Model
 * @property Admin\Department_Model   			$Department_Model
 * @property Admin\Subject_Model   				$Subject_Model
 * @property Admin\Teacher_Model   				$Teacher_Model
 * @property Admin\Section_Model   				$Section_Model
 * @property Admin\Dashboard_model  			$Dashboard_model
 * @property Admin\Student_Model 				$Student_Model
 * @property CI_Input $input
 * @property CI_Session $session
 * @property CI_Upload $upload
 * @property CI_Loader $load
 */

class Auth extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database(); // ✅ Enables $this->db
	}

	public function logout()
	{
		$this->session->unset_userdata('admin_logged_in'); // Remove session data
		redirect('Admin_portal'); // Redirect to the login page
	}

	public function index()
	{
		if (isset($_SESSION['admin_logged_in'])) {
			$status = $_SESSION['admin_logged_in'];
			if ($status == "logged_in") {
				redirect('Admin_dashboard');
			} else {
				$this->load->view('Admin/index');
			}
		} else {
			$this->load->view('Admin/index');
		}
	}

	public function my_profile()
	{
		if (isset($_SESSION['admin_logged_in'])) {
			$status = $_SESSION['admin_logged_in'];
			if ($status == "logged_in") {
				$admin_ID = $_SESSION['admin_id'];
				$this->load->model('Admin/Dashboard_model');
				$result['admin_data'] = $this->Dashboard_model->get_Admin($admin_ID);
				$this->load->view('Admin/header/header');
				$this->load->view('Admin/subpage/my_profile', $result);
			} else {
				redirect('Admin_portal');
			}
		} else {
			redirect('Admin_portal');
		}
	}

	public function sy_settings()
	{
		if (isset($_SESSION['admin_logged_in'])) {
			$status = $_SESSION['admin_logged_in'];
			if ($status == "logged_in") {
				$this->load->view('Admin/header/header');
				$this->load->view('Admin/subpage/SY_Settings');
			} else {
				redirect('Admin_portal');
			}
		} else {
			redirect('Admin_portal');
		}
	}

	public function department()
	{
		if (isset($_SESSION['admin_logged_in'])) {
			$status = $_SESSION['admin_logged_in'];
			$s_ID = $_SESSION['school_ID'];

			if ($status == "logged_in") {
				$this->load->model('Admin/Department_Model');
				$this->load->model('Admin/Subject_Model');
				$data['departments'] = $this->Department_Model->get_departments_by_school($s_ID);

				// ✅ Priority: POST > Flashdata > default
				$department_id = $this->input->post('department_id');
				if (empty($department_id)) {
					$department_id = $this->session->flashdata('selected_department_id');
				}

				$data['selected_department_id'] = $department_id;
				$data['subjects_by_grade'] = $this->Subject_Model->get_by_school_grouped($s_ID, $department_id);

				$this->load->view('Admin/header/header');
				$this->load->view('Admin/subpage/department', $data);
			} else {
				redirect('Admin_portal');
			}
		} else {
			redirect('Admin_portal');
		}
	}

	public function dashboard()
	{
		if (isset($_SESSION['admin_logged_in'])) {
			$status = $_SESSION['admin_logged_in'];
			if ($status == "logged_in") {
				$admin_ID = $_SESSION['admin_id'];
				$s_ID = $_SESSION['school_ID'];
				$this->load->model('Admin/Dashboard_model');
				$data['admin_data'] = $this->Dashboard_model->get_Admin($admin_ID);

				$data['sy_data'] = $this->Dashboard_model->get_SY($s_ID);

				$data['teacher_count'] = $this->Dashboard_model->count_teachers();
				$data['student_count'] = $this->Dashboard_model->count_students();
				$data['grades_status'] = $this->Dashboard_model->get_grades_status_count();
				$data['attendance_chart'] = $this->Dashboard_model->get_monthly_attendance_avg($s_ID);
				$data['grading_avg'] = $this->Dashboard_model->get_grading_averages($s_ID);

				$this->load->view('Admin/header/header');
				$this->load->view('Admin/dashboard', $data);
			} else {
				redirect('Admin_portal');
			}
		} else {
			redirect('Admin_portal');
		}
	}

	public function add_teacher()
	{
		$s_ID = $_SESSION['school_ID'] ?? 0;

		if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === "logged_in") {
			// Load Department model
			$this->load->model('Admin/Department_Model');

			// Fetch departments belonging to the school
			$data['departments'] = $this->Department_Model->get_departments_by_school($s_ID);

			// Load views and pass department data
			$this->load->view('Admin/header/header');
			$this->load->view('Admin/subpage/add_teacher', $data);
		} else {
			redirect('Admin_portal');
		}
	}

	public function teacher()
	{
		if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === "logged_in") {
			$s_ID = $_SESSION['school_ID'];
			$this->load->model('Admin/Teacher_Model');

			// Fetch all teachers with department names
			$data['teachers'] = $this->Teacher_Model->get_all_teachers_with_department($s_ID);

			$this->load->view('Admin/header/header');
			$this->load->view('Admin/subpage/teachers', $data);
		} else {
			redirect('Admin_portal');
		}
	}

	public function edit_teacher($id)
	{
		if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === "logged_in") {
			$this->load->model('Admin/Teacher_Model');
			$this->load->model('Admin/Department_Model');

			$data['departments'] = $this->Department_Model->get_departments_by_school($_SESSION['school_ID']);
			$data['ToEditTeacher'] = $this->Teacher_Model->get_teacher_by_id($id);

			$this->load->view('Admin/header/header');
			$this->load->view('Admin/subpage/teachers', $data);
		} else {
			redirect('Admin');
		}
	}

	public function add_section()
	{
		if (isset($_SESSION['admin_logged_in'])) {
			$status = $_SESSION['admin_logged_in'];
			$s_ID = $_SESSION['school_ID'];

			if ($status == "logged_in") {
				$this->load->model('Admin/Section_Model');
				$data['sections'] = $this->Section_Model->get_all_sections($s_ID);

				$this->load->model('Admin/Dashboard_model');
				$s_ID = $_SESSION['school_ID'];
				$data['sy_data'] = $this->Dashboard_model->get_SY($s_ID);
				$this->load->view('Admin/header/header');
				$this->load->view('Admin/subpage/add_section', $data);
			} else {
				redirect('Admin_portal');
			}
		} else {
			redirect('Admin_portal');
		}
	}

	public function section_lists()
	{
		if (isset($_SESSION['admin_logged_in'])) {
			$status = $_SESSION['admin_logged_in'];
			$s_ID = $_SESSION['school_ID'];

			if ($status == "logged_in") {
				$this->load->model('Admin/Section_Model');
				$data['sections'] = $this->Section_Model->get_all_sections($s_ID);
				$data['count_of_student_per_section'] = $this->Section_Model->get_sections_with_enrollment_count($s_ID);

				$this->load->model('Admin/Dashboard_model');
				$data['sy_data'] = $this->Dashboard_model->get_SY($s_ID);
				$this->load->view('Admin/header/header');
				$this->load->view('Admin/subpage/sections_list', $data);
			} else {
				redirect('Admin_portal');
			}
		} else {
			redirect('Admin_portal');
		}
	}

	public function section_dashboard($grade_lvl, $section_id)
	{
		// ✅ Check if admin is logged in
		if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== "logged_in") {
			redirect('Admin_portal');
			return;
		}

		$s_ID = $_SESSION['school_ID'];
		$this->load->model('Admin/Section_Model');

		// ✅ Get all subjects for this section
		$data['subject'] = $this->Section_Model->get_all_subject_in_section($s_ID, $grade_lvl, $section_id);

		// ✅ Get full section details from section_tbl
		$section = $this->Section_Model->get_section_details($section_id, $s_ID);

		if ($section) {
			$data['section'] = $section;
		} else {
			$data['section'] = null;
		}

		// ✅ Pass also the section ID
		$data['section_ID'] = $section_id;

		// ✅ Load views
		$this->load->view('Admin/header/header');
		$this->load->view('Admin/subpage/section_dashboard', $data);
	}

	public function Student_enlistment()
	{
		if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === "logged_in") {
			$s_ID = $_SESSION['school_ID'];

			$this->load->model('Admin/Student_Model');

			$sy_data = $this->Student_Model->get_SY($s_ID);
			
			// DEBUG
			error_log("Student_enlistment - school_ID: " . $s_ID);
			error_log("SY Data: " . json_encode($sy_data));
			
			if (!isset($sy_data['SY_ID'])) {
				// Try to get ANY sy_tbl data to debug
				$all_sy = $this->db->get('sy_tbl')->result_array();
				error_log("All SY records: " . json_encode($all_sy));
				show_error('School Year data is missing or invalid. Debug: school_ID=' . $s_ID);
				return;
			}

			$sy_room_limit      = $sy_data['no_max_students_per_classroom'];
			$data['sy_data']    = $sy_data;
			$data['sections']   = $this->Student_Model->get_all_sections($s_ID, $sy_room_limit);

			// Pass $sy_data['SY_ID'] so the flag can be computed
			$data['students_with_parents'] = $this->Student_Model->get_students_with_parents($s_ID, $sy_data['SY_ID']);

			$this->load->view('Admin/header/header');
			$this->load->view('Admin/subpage/student_enlistment', $data);
		} else {
			redirect('Admin_portal');
		}
	}

	public function students()
	{
		if (isset($_SESSION['admin_logged_in'])) {
			$status = $_SESSION['admin_logged_in'];
			$s_ID = $_SESSION['school_ID'];

			if ($status == "logged_in") {
				$this->load->model('Admin/Student_Model');
				$result['sy_data'] = $this->Student_Model->get_SY($s_ID);

				if (!empty($result['sy_data']) && isset($result['sy_data']['SY_ID'])) {
					$sy_ID = $result['sy_data']['SY_ID'];
					$data['students'] = $this->Student_Model->get_all_students($sy_ID, $s_ID);
				} else {
					$data['students'] = []; // Optional: handle no SY_ID found
				}

				$sy_data = $this->Student_Model->get_SY($s_ID);
				if (!isset($sy_data['SY_ID'])) {
					show_error('School Year data is missing or invalid.');
					return;
				}

				$sy_room_limit = $sy_data['no_max_students_per_classroom'];

				// Prepare data for the view
				$data['sy_data'] = $sy_data;
				$data['sections'] = $this->Student_Model->get_all_sections($s_ID, $sy_room_limit);

				$this->load->view('Admin/header/header');
				$this->load->view('Admin/subpage/students', $data);
			} else {
				redirect('Admin_portal');
			}
		} else {
			redirect('Admin_portal');
		}
	}

	public function student_info($id)
	{
		if (
			!isset($_SESSION['admin_logged_in']) ||
			$_SESSION['admin_logged_in'] !== 'logged_in'
		) {
			redirect('Admin_portal');
			return;
		}

		$school_ID = $_SESSION['school_ID'];

		$this->load->model('Admin/Student_Model');

		$student = $this->Student_Model->get_student_full_info($id, $school_ID);
		$data['grades'] = $this->Student_Model->get_student_grades($id);

		if (empty($student)) {
			show_404();
		}

		$data['student'] = $student;

		$this->load->view('Admin/header/header');
		$this->load->view('Admin/subpage/students_info_page', $data);
	}

	public function edit_student($id)
	{
		if (isset($_SESSION['admin_logged_in'])) {
			$status = $_SESSION['admin_logged_in'];
			$s_ID = $_SESSION['school_ID'];

			if ($status == "logged_in") {
				$this->load->model('Admin/Student_Model');
				$result['sy_data'] = $this->Student_Model->get_SY($s_ID);

				if (!empty($result['sy_data']) && isset($result['sy_data']['SY_ID'])) {
					$sy_ID = $result['sy_data']['SY_ID'];
					$data['students'] = $this->Student_Model->get_all_students($sy_ID, $s_ID);
				} else {
					$data['students'] = []; // Optional: handle no SY_ID found
				}

				$data['toEditStudent'] = $this->Student_Model->get_student_by_id($id);

				$sy_data = $this->Student_Model->get_SY($s_ID);
				if (!isset($sy_data['SY_ID'])) {
					show_error('School Year data is missing or invalid.');
					return;
				}

				$sy_room_limit = $sy_data['no_max_students_per_classroom'];

				// Prepare data for the view
				$data['sy_data'] = $sy_data;
				$data['sections'] = $this->Student_Model->get_all_sections($s_ID, $sy_room_limit);


				$this->load->view('Admin/header/header');
				$this->load->view('Admin/subpage/students', $data);
			} else {
				redirect('Admin_portal');
			}
		} else {
			redirect('Admin_portal');
		}
	}

	public function Teachers_Assignment()
	{
		$s_ID = $_SESSION['school_ID'];

		if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] == "logged_in") {
			// ✅ Load models
			$this->load->model('Admin/Section_Model');
			$this->load->model('Admin/Subject_Model');
			$this->load->model('Admin/TeacherAssignment_Model');

			// ✅ Get POST data
			$selected_grade = $this->input->post('grade_level');
			$selected_section = $this->input->post('section_name');

			$data['selected_grade'] = $selected_grade;
			$data['selected_section'] = $selected_section;

			// ✅ Fetch sections by grade
			$data['sections'] = !empty($selected_grade)
				? $this->TeacherAssignment_Model->get_sections_by_grade($s_ID, $selected_grade)
				: [];

			// ✅ Fetch all subjects and group by grade
			$subjects = $this->TeacherAssignment_Model->get_all_subjects_by_school($s_ID);
			$subjects_by_grade = [];
			foreach ($subjects as $subject) {
				$subjects_by_grade[$subject['grade_lvl']][] = $subject;
			}
			$data['subjects_by_grade'] = $subjects_by_grade;

			// ✅ FIX: Add subjects for the selected grade
			if (!empty($selected_grade)) {
				$data['subjects'] = isset($subjects_by_grade[$selected_grade])
					? $subjects_by_grade[$selected_grade]
					: [];
			} else {
				$data['subjects'] = [];
			}

			// ✅ Get all teachers grouped by department
			$teachers_by_dept = [];
			$teachers = $this->TeacherAssignment_Model->get_all_teachers($s_ID);
			foreach ($teachers as $teacher) {
				$dept_id = $teacher['Department'];
				if (!isset($teachers_by_dept[$dept_id])) {
					$teachers_by_dept[$dept_id] = [];
				}
				$teachers_by_dept[$dept_id][] = $teacher;
			}
			$data['teachers_by_dept'] = $teachers_by_dept;

			// ✅ Get schedule for selected grade & section
			if (!empty($selected_grade) && !empty($selected_section)) {
				$this->load->model('Admin/Student_Model');
				// ✅ Get latest school year
				$sy = $this->Student_Model->get_SY($s_ID);
				$sy_ID = $sy['SY_ID'];

				$data['schedule'] = $this->TeacherAssignment_Model->get_schedule_by_grade_section(
					$s_ID,
					$selected_grade,
					$selected_section,
					$sy_ID
				);
			} else {
				$data['schedule'] = [];
			}
			// Get sched_ID from request (for example, via GET or POST)
			$sched_ID = $this->input->get('sched_ID'); // or from route/URI segment

			// Step 1: Fetch the schedule record
			$sched = $this->TeacherAssignment_Model->get_schedule_by_id($sched_ID);

			// Step 2: Pass the sched data to the view
			$data['sched'] = $sched;

			// Step 3: Use the sched’s subject_ID to load the teachers
			if (!empty($sched['subject_ID'])) {
				$data['teachers'] = $this->TeacherAssignment_Model->get_teachers_by_subject($sched['subject_ID']);
			} else {
				$data['teachers'] = [];
			}


			// ✅ Load view
			$this->load->view('Admin/header/header');
			$this->load->view('Admin/subpage/teacher_assignment', $data);
		} else {
			redirect('Admin_portal');
		}
	}
}
