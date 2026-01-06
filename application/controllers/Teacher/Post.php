<?php
defined('BASEPATH') or exit('No direct script access allowed');
/**
 * @property Teacher\Update_Teacher_Model   $Update_Teacher_Model
 * @property Teacher\Attendance_model       $Attendance_model
 * @property Teacher\Grades_Model           $Grades_Model
 * @property Teacher\Sy_Model               $Sy_Model
 */
class Post extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        // Load the model from the "teacher" folder
        $this->load->model('Teacher/Update_Teacher_Model');
        $this->load->model('Teacher/Attendance_model');
        $this->load->model('Teacher/Grades_Model');
        $this->load->model('Teacher/Sy_Model');
        $this->load->helper(['form', 'url']);
    }

    public function login()
    {
        $email    = $this->input->post('email');
        $password = $this->input->post('password');

        $this->load->model('Teacher/Login_model');
        $userInfo = $this->Login_model->getUserByEmail($email);

        if ($userInfo && password_verify($password, $userInfo->password)) {
            $session_data = array(
                'teacher_id'         => $userInfo->teacher_id,
                'school_ID'          => $userInfo->school_ID,
                'entity_id'          => $userInfo->entity_id,
                'teacher_logged_in'  => "logged_in"
            );

            $this->session->set_userdata($session_data);

            redirect('Teacher_dashboard');
        } else {
            $this->session->set_flashdata('error-authentication', 'Incorrect username or password');
            redirect(base_url('Teacher_portal'));
        }
    }

    public function update_profile()
    {
        $id = $this->input->post('id');

        // --- Handle image upload ---
        $profile_image = $_FILES['profile_image']['name'];
        $new_image_name = null;

        if (!empty($profile_image)) {
            $config['upload_path'] = './assets/resource/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = 2048; // 2MB
            $config['file_name'] = time() . '_' . $_FILES['profile_image']['name'];

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('profile_image')) {
                $upload_data = $this->upload->data();
                $new_image_name = $upload_data['file_name'];
            } else {
                // Optional: show upload errors
                $error = $this->upload->display_errors();
                echo "<script>alert('Image upload failed: " . $error . "'); window.history.back();</script>";
                return;
            }
        }

        // --- Prepare data to update ---
        $data = [
            'profile' => $new_image_name,
            'fname' => $this->input->post('fname'),
            'mname' => $this->input->post('mname'),
            'lname' => $this->input->post('lname'),
            'suffix' => $this->input->post('suffix'),
            'gender' => $this->input->post('gender'),
            'contact' => $this->input->post('contact'),
            'address' => $this->input->post('address'),
            'email' => $this->input->post('email'),
            'bio' => $this->input->post('bio'),
        ];

        // Only update profile image if a new one was uploaded
        if ($new_image_name) {
            $data['profile'] = $new_image_name;
        }

        // --- Send data to model ---
        $this->Update_Teacher_Model->update_teacher($id, $data);

        // Redirect back to profile
        redirect('Teacher_dashboard');
    }

    public function update_password()
    {
        // Get form inputs
        $id               = $this->input->post('id');
        $current_password = $this->input->post('current_password');
        $new_password     = $this->input->post('new_password');
        $confirm_password = $this->input->post('confirm_password');

        // ✅ Fetch teacher info (to get stored hashed password)
        $teacher = $this->Update_Teacher_Model->get_teacher_by_id($id);

        if (!$teacher) {
            $this->session->set_flashdata('error', 'Teacher record not found.');
            redirect('Teacher_dashboard');
            return;
        }

        // ✅ Verify current password
        if (!password_verify($current_password, $teacher['password'])) {
            $this->session->set_flashdata('error', 'Current password is incorrect.');
            redirect('Teacher_dashboard');
            return;
        }

        // ✅ Confirm new password match
        if ($new_password !== $confirm_password) {
            $this->session->set_flashdata('error', 'New password and confirm password do not match.');
            redirect('Teacher_dashboard');
            return;
        }

        // ✅ Hash and update new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        $data = ['password' => $hashed_password];
        $this->Update_Teacher_Model->update_teacher_password($id, $data);

        $this->session->set_flashdata('success', 'Password updated successfully!');
        redirect('Teacher_dashboard');
    }

    /**
     * Save attendance (AJAX)
     */
    public function saveAttendance()
    {
        header('Content-Type: application/json');
        ini_set('display_errors', 0);

        $input = json_decode(file_get_contents('php://input'), true);
        $school_ID = $_SESSION['school_ID'];

        if (!isset($input['attendance']) || !is_array($input['attendance'])) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid attendance payload'
            ]);
            exit;
        }

        $latest_sy = $this->Sy_Model->get_latest_sy($school_ID);

        // ✅ FIXED KEY NAME
        if (!$latest_sy || !isset($latest_sy['SY_ID'])) {
            echo json_encode([
                'status' => 'error',
                'message' => 'School year not found'
            ]);
            exit;
        }

        foreach ($input['attendance'] as $row) {
            $ok = $this->Attendance_model->save_attendance([
                'student_entity_ID' => (int)$row['student_ID'],
                'section_ID'        => (int)$row['section_ID'],
                'subject_ID'        => (int)$row['subject_ID'],
                'teacher_ID'        => (int)$row['teacher_ID'],
                'status'            => $row['status'],
                'attendance_date'   => date('Y-m-d'),
                's_ID'              => $school_ID,
                'S_Y'               => $latest_sy['SY_ID'], // ✅ MAPPED CORRECTLY
            ]);

            if (!$ok) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Database save failed'
                ]);
                exit;
            }
        }

        echo json_encode([
            'status' => 'success',
            'message' => 'Attendance saved successfully'
        ]);
        exit;
    }



    public function fetch_attendance_summary()
    {
        if (!isset($_SESSION['teacher_logged_in'])) {
            show_error('Unauthorized', 401);
            return;
        }

        $section_ID = $this->input->get('section_ID');
        $subject_ID = $this->input->get('subject_ID');

        $data['attendance_dates'] = $this->Attendance_model
            ->get_attendance_dates($section_ID, $subject_ID);

        $rows = $this->Attendance_model
            ->get_attendance_matrix($section_ID, $subject_ID);

        $attendance_map = [];
        foreach ($rows as $r) {
            $attendance_map[$r['entity_ID']][$r['attendance_date']] = $r['status'];
        }

        $data['attendance_map'] = $attendance_map;
        $data['students'] = $this->Attendance_model
            ->get_students_by_section($section_ID, $_SESSION['school_ID']);

        $this->load->view('teacher/subpage/partial_page/attendance_summary', $data);
    }

    public function create_classrecord($section_id, $subject_id)
    {
        $s_ID = $_SESSION['school_ID'];

        $latest_sy   = $this->Sy_Model->get_latest_sy($s_ID);
        $school_year = $latest_sy ? $latest_sy['SY_ID'] : null;

        $students = $this->Grades_Model->get_students_by_section($section_id);

        foreach ($students as $student) {

            if (!$this->Grades_Model->exists(
                $student->Student_entity_ID,
                $section_id,
                $subject_id,
                $s_ID
            )) {

                $insert = [
                    'student_entity_ID' => $student->Student_entity_ID,
                    'section_ID'        => $section_id,
                    'subject_ID'        => $subject_id,
                    'SY'                => $school_year,
                    's_ID'              => $s_ID
                ];

                $this->Grades_Model->insert($insert);
            }
        }

        $this->session->set_flashdata('success', 'Class record created successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function save_grades()
    {
        $record_id = $this->input->post('record_id', true);

        if (empty($record_id)) {
            $this->session->set_flashdata('error', 'No student selected.');
            redirect($_SERVER['HTTP_REFERER']);
            return;
        }

        // Collect grades (NULL allowed)
        $data = [
            'first_grading'     => $this->input->post('first'),
            'second_grading'    => $this->input->post('second'),
            'third_grading'     => $this->input->post('third'),
            'forth_grading'     => $this->input->post('fourth'),
        ];

        // Convert empty strings to NULL
        foreach ($data as $key => $value) {
            if ($value === '') {
                $data[$key] = null;
            }
        }

        $this->Grades_Model->update_grades($data, $record_id);

        $this->session->set_flashdata('success', 'Grades saved successfully.');
        redirect($_SERVER['HTTP_REFERER'] . '#Records');
    }
}
