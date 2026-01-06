<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property Admin\TeacherAssignment_Model  $TeacherAssignment_Model
 * @property Admin\Department_Model         $Department_Model
 * @property Admin\Subject_Model   	        $Subject_Model
 * @property Admin\Enrollment_Model         $Enrollment_Model
 * @property Admin\Student_Model            $Student_Model
 * @property Admin\Teacher_Model            $Teacher_Model
 * @property Admin\Login_model              $Login_model
 * @property Admin\Admin_Model              $Admin_Model
 * @property Admin\Section_Model            $Section_Model
 * @property CI_Input $input
 * @property CI_Session $session
 * @property CI_Upload $upload
 * @property CI_Loader $load
 */

class Post extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function login()
    {
        $email    = $this->input->post('email');
        $password = $this->input->post('password');

        $this->load->model('Admin/Login_model');
        $user = $this->Login_model->getUserByEmail($email);

        // DEBUG - log what we got
        error_log("Email: " . $email);
        error_log("Password: " . $password);
        error_log("User found: " . ($user ? 'YES' : 'NO'));
        if ($user) {
            error_log("DB Password: " . $user->password);
            error_log("MD5 of input: " . md5($password));
        }

        // Support both bcrypt and MD5 passwords
        $passwordValid = false;
        if ($user) {
            // Try bcrypt first
            if (password_verify($password, $user->password)) {
                $passwordValid = true;
                error_log("Password verified with bcrypt");
            } 
            // Fallback to MD5
            elseif ($user->password === md5($password)) {
                $passwordValid = true;
                error_log("Password verified with MD5");
            }
        }

        if ($user && $passwordValid) {
            $session_data = array(
                'admin_id'        => $user->admin_ID,
                'school_ID'       => $user->school_ID,
                'admin_logged_in' => "logged_in"
            );

            $this->session->set_userdata($session_data);
            redirect('Admin_dashboard');
        } else {
            error_log("Login failed - passwordValid: " . ($passwordValid ? 'true' : 'false'));
            $this->session->set_flashdata('error-authentication', 'Incorrect username or password');
            redirect(base_url('Admin_portal'));
        }
    }

    public function update_profile($id)
    {
        if ($this->input->post()) {
            if ($_FILES['admin-profile']['error'] === UPLOAD_ERR_NO_FILE) {
                // No file uploaded — skip image upload, keep existing profile image

                $fname      = $this->input->post('f-name');
                $lname      = $this->input->post('l-name');
                $mname      = $this->input->post('m-name');
                $suffix     = $this->input->post('suffix');
                $birthdate  = $this->input->post('birth-month') . '-' . $this->input->post('birth-day') . '-' . $this->input->post('birth-year');
                $gender     = $this->input->post('gender');
                $email      = $this->input->post('email');
                $address    = $this->input->post('address');

                $data = [
                    'fname'         => $fname,
                    'lname'         => $lname,
                    'mname'         => $mname,
                    'suffix'        => $suffix,
                    'birthdate'     => $birthdate,
                    'gender'        => $gender,
                    'email'         => $email,
                    'address'       => $address,
                ];

                // Only include profile if available
                if (!empty($adminProfile)) {
                    $data['profile'] = $adminProfile;
                }

                $this->load->model('Admin/Admin_Model');
                $this->Admin_Model->update_admin($id, $data);

                $this->session->set_flashdata('success', 'Teacher updated successfully!');
                redirect('My_Profile');
            } else {
                // A file was uploaded
                $config['upload_path']   = './assets/resource/';
                $config['allowed_types'] = 'jpg|jpeg|png';
                $config['max_size']      = 2048;
                $config['encrypt_name']  = TRUE;

                $this->load->library('upload', $config);

                if (!$this->upload->do_upload('admin-profile')) {
                    $error = $this->upload->display_errors();
                    echo $error;
                } else {
                    $uploadData   = $this->upload->data();
                    $adminProfile = $uploadData['file_name'];

                    $fname      = $this->input->post('f-name');
                    $lname      = $this->input->post('l-name');
                    $mname      = $this->input->post('m-name');
                    $suffix     = $this->input->post('suffix');
                    $birthdate  = $this->input->post('birth-month') . '-' . $this->input->post('birth-day') . '-' . $this->input->post('birth-year');
                    $gender     = $this->input->post('gender');
                    $email      = $this->input->post('email');
                    $address    = $this->input->post('address');

                    $data = [
                        'profile'       => $adminProfile,
                        'fname'         => $fname,
                        'lname'         => $lname,
                        'mname'         => $mname,
                        'suffix'        => $suffix,
                        'birthdate'     => $birthdate,
                        'gender'        => $gender,
                        'email'         => $email,
                        'address'       => $address,
                    ];

                    $this->load->model('Admin/Admin_Model');
                    $this->Admin_Model->update_admin($id, $data);

                    $this->session->set_flashdata('success', 'Teacher updated successfully!');
                    redirect('My_Profile');
                }
            }
        }
    }

    public function update_password($id)
    {
        $current = $this->input->post('currentPassword');
        $new     = $this->input->post('newPassword');

        $adminId = $id;

        $this->load->model('Admin/Admin_Model');
        $adminData = $this->Admin_Model->get_admin_by_id($adminId);

        if ($current === $adminData['password']) {
            $hashedPassword = password_hash($new, PASSWORD_DEFAULT);
            $this->Admin_Model->update_password($adminId, $hashedPassword);

            $this->session->set_flashdata('success', 'Password changed successfully!');
            redirect('Admin_Logout');
        } else {
            if (!$adminData || !password_verify($current, $adminData['password'])) {
                $this->session->set_flashdata('error', 'Current password is incorrect.');
                redirect('My_Profile');
                return;
            }

            $hashedPassword = password_hash($new, PASSWORD_DEFAULT);
            $this->Admin_Model->update_password($adminId, $hashedPassword);

            $this->session->set_flashdata('success', 'Password changed successfully!');
            redirect('Admin_Logout');
        }
    }

    public function save_sy()
    {
        $school_ID = $_SESSION['school_ID']; // or $this->session->userdata('school_ID');

        // Collect POST data
        $sy            = $this->input->post('sy_from') . '-' . $this->input->post('sy_to');
        $no_of_student = $this->input->post('no_of_students_per_room');

        // Load model
        $this->load->model('Admin/Admin_Model');

        // Check if school year already exists for this school
        $exists = $this->Admin_Model->check_sy_exists($sy, $school_ID);

        if ($exists) {
            // Already exists → show error or redirect with message
            $this->session->set_flashdata('error', 'School Year "' . $sy . '" already exists.');
            redirect('SY_Settings');
        } else {
            // Create data array
            $data = [
                'SY'                            => $sy,
                'no_max_students_per_classroom' => $no_of_student,
                'school_ID'                     => $school_ID,
            ];

            // Insert into database
            $this->Admin_Model->insert_sy($data);

            // Success message
            $this->session->set_flashdata('success', 'School Year "' . $sy . '" added successfully.');
            redirect('SY_Settings');
        }
    }

    public function add_department()
    {
        $school_ID = (int) ($_SESSION['school_ID'] ?? 0);

        // 1️⃣ Get and sanitize input
        $raw_name = (string) $this->input->post('dep_name', true);
        $dep_name = preg_replace('/\s+/', ' ', trim($raw_name));

        // 2️⃣ Smart title case conversion
        function smart_title_case_department($text)
        {
            return preg_replace_callback('/\b(\w+)\b/', function ($matches) {
                $word = $matches[1];

                // Keep acronyms (like "ICT") uppercase
                if (strtoupper($word) === $word) {
                    return $word;
                }

                // Otherwise, Title-case the word
                if (function_exists('mb_convert_case')) {
                    return mb_convert_case($word, MB_CASE_TITLE, 'UTF-8');
                } else {
                    return ucfirst(strtolower($word));
                }
            }, $text);
        }

        // Apply the title case
        $dep_name = smart_title_case_department($dep_name);

        // 3️⃣ Load model
        $this->load->model('Admin/Department_Model');

        // 4️⃣ Check for duplicate department (same school)
        if ($this->Department_Model->department_exists($school_ID, $dep_name)) {
            $this->session->set_flashdata('error', 'Department already exists.');
            return redirect('Department');
        }

        // 5️⃣ Insert into database
        $ok = $this->Department_Model->create([
            's_ID'     => $school_ID,
            'department_name' => $dep_name,
        ]);

        // 6️⃣ Flash message & redirect
        $this->session->set_flashdata(
            $ok ? 'success' : 'error',
            $ok ? 'Department added successfully.' : 'Failed to add department.'
        );

        return redirect('Department');
    }

    public function add_subject()
    {
        $school_ID = (int) ($_SESSION['school_ID'] ?? 0);
        $grade_lvl = (int) $this->input->post('grade_lvl', true);
        $department_id = (int) $this->input->post('department_id', true);
        $raw_name = (string) $this->input->post('sub_name', true);
        $sub_name = preg_replace('/\s+/', ' ', trim($raw_name));

        function smart_title_case_subject($text)
        {
            return preg_replace_callback('/\b(\w+)\b/', function ($matches) {
                $word = $matches[1];
                if (strtoupper($word) === $word) return $word;
                return function_exists('mb_convert_case')
                    ? mb_convert_case($word, MB_CASE_TITLE, 'UTF-8')
                    : ucfirst(strtolower($word));
            }, $text);
        }

        $sub_name = smart_title_case_subject($sub_name);

        if ($school_ID <= 0 || $grade_lvl <= 0 || $department_id <= 0 || $sub_name === '') {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            $this->session->set_flashdata('selected_department_id', $department_id);
            return redirect('Department');
        }

        $this->load->model('Admin/Subject_Model', 'Subject_Model');

        if ($this->Subject_Model->subject_exists($school_ID, $sub_name, $grade_lvl, $department_id)) {
            $this->session->set_flashdata('error', 'Subject already exists for this grade and department.');
            $this->session->set_flashdata('selected_department_id', $department_id);
            return redirect('Department');
        }

        $insertData = [
            's_ID'          => $school_ID,
            'Department_ID' => $department_id,
            'subject_Name'  => $sub_name,
            'grade_lvl'     => $grade_lvl
        ];

        $ok = $this->Subject_Model->create($insertData);

        $this->session->set_flashdata(
            $ok ? 'success' : 'error',
            $ok ? 'Subject successfully added.' : 'Failed to add subject.'
        );

        // ✅ Remember last selected department
        $this->session->set_flashdata('selected_department_id', $department_id);

        return redirect('Department');
    }

    public function delete_subject($subject_id)
    {
        if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] == "logged_in") {
            $this->load->model('Admin/Subject_Model');

            $this->Subject_Model->delete_subject($subject_id);
            $this->session->set_flashdata('success', 'Subject deleted successfully!');
            redirect('Subjects'); // or wherever your list is
        } else {
            redirect('Admin_portal');
        }
    }

    public function update_subject()
    {
        $sub_ID    = $this->input->post('sub_id');
        $school_ID = (int) ($_SESSION['school_ID'] ?? 0);

        $grade_lvl = (int) $this->input->post('grade_lvl', true);

        // 1) Get raw input (XSS-filtered), trim & collapse spaces
        $raw_name = (string) $this->input->post('sub_name', true);
        $sub_name = preg_replace('/\s+/', ' ', trim($raw_name));

        // 2) Title-case per word (use mb_* when available; fallback otherwise)
        if (function_exists('mb_convert_case')) {
            $sub_name = mb_convert_case($sub_name, MB_CASE_TITLE, 'UTF-8');  // e.g., "math science" -> "Math Science"
        } else {
            $sub_name = ucwords(strtolower($sub_name));
        }

        // Basic guard
        if ($school_ID <= 0 || $grade_lvl <= 0 || $sub_name === '') {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            return redirect('Subjects');
        }

        // Load model with alias so $this->Subject_Model exists
        $this->load->model('Admin/Subject_Model');

        // 3) Check duplicate (per school + grade + subject)
        if ($this->Subject_Model->subject_exists_for_update($school_ID, $sub_name, $grade_lvl, $sub_ID)) {
            $this->session->set_flashdata('error', 'Subject already exists for this grade.');
            return redirect('Subjects');
        }

        // 4) add
        $ok = $this->Subject_Model->update_subject(
            $sub_ID,
            [
                'subject_Name' => $sub_name,   // already Title-Cased
                'grade_lvl'    => $grade_lvl,
            ]
        );

        $this->session->set_flashdata($ok ? 'success' : 'error', $ok ? 'Subject updated.' : 'Failed to update subject.');
        return redirect('Subjects');
    }

    public function save_teacher()
    {
        $school_ID = $_SESSION['school_ID']; // or $this->session->userdata('school_ID');

        // Collect POST data
        $teacherID      = $this->input->post('teacher-ID');
        $fname          = $this->input->post('first-name');
        $lname          = $this->input->post('last-name');
        $mname          = $this->input->post('middle-initial');
        $email          = $this->input->post('email');
        $suffix         = $this->input->post('suffix');
        $gender         = $this->input->post('gender');
        $contact        = $this->input->post('phone');
        $address        = $this->input->post('address');
        $department_ID  = $this->input->post('department_id');
        $pass           = $teacherID; // Default password = teacher-ID

        // Load model
        $this->load->model('Admin/Teacher_Model');

        // ✅ Check if teacher already exists
        if ($this->Teacher_Model->teacher_exists($teacherID, $school_ID)) {
            // Teacher exists - redirect with error or flash message
            $this->session->set_flashdata('error', 'Teacher ID already exists.');
            redirect('Add_teacher'); // return to form
        } else {
            // Create data array
            $data = [
                'teacher_id'    => $teacherID,
                'fname'         => $fname,
                'lname'         => $lname,
                'mname'         => $mname,
                'email'         => $email,
                'suffix'        => $suffix,
                'gender'        => $gender,
                'contact'       => $contact,
                'address'       => $address,
                'Department'    => $department_ID,
                'school_ID'     => $school_ID,
                'password'      => password_hash($pass, PASSWORD_DEFAULT),
                'profile'       => "default-profile.png"
            ];

            // Save to model
            $this->Teacher_Model->insert_teacher($data);

            // Redirect to list with success
            $this->session->set_flashdata('success', 'Teacher added successfully.');
            redirect('Teachers_list');
        }
    }

    public function delete_teacher($id)
    {
        if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] == "logged_in") {
            $this->load->model('Admin/Teacher_Model');
            $this->Teacher_Model->delete_teacher($id);
            $this->session->set_flashdata('success', 'Teacher deleted successfully!');
            redirect('Teachers_list'); // or wherever your list is
        } else {
            redirect('Admin_portal');
        }
    }

    public function update_teacher($id)
    {
        if ($this->input->post()) {
            if ($_FILES['teacher-profile']['error'] === UPLOAD_ERR_NO_FILE) {
                // No file uploaded — skip image upload, keep existing profile image
                $teacherID      = $this->input->post('teacher-ID');
                $fname          = $this->input->post('first-name');
                $lname          = $this->input->post('last-name');
                $mname          = $this->input->post('middle-initial');
                $email          = $this->input->post('email');
                $suffix         = $this->input->post('suffix');
                $gender         = $this->input->post('gender');
                $contact        = $this->input->post('phone');
                $address        = $this->input->post('address');
                $department_ID  = $this->input->post('department');
                $pass           = $this->input->post('teacher-ID'); // using teacher-ID as password

                $data = [
                    'teacher_id'    => $teacherID,
                    'fname'         => $fname,
                    'lname'         => $lname,
                    'mname'         => $mname,
                    'email'         => $email,
                    'suffix'        => $suffix,
                    'gender'        => $gender,
                    'contact'       => $contact,
                    'address'       => $address,
                    'Department'       => $department_ID,
                    'password'      => password_hash($pass, PASSWORD_DEFAULT)
                ];

                $this->load->model('Admin/Teacher_Model');
                $this->Teacher_Model->update_teacher($id, $data);

                $this->session->set_flashdata('success', 'Teacher updated successfully!');
                redirect('Teachers_list');
            } else {
                // A file was uploaded
                $config['upload_path']   = './assets/resource/';
                $config['allowed_types'] = 'jpg|jpeg|png';
                $config['max_size']      = 2048;
                $config['encrypt_name']  = TRUE;

                $this->load->library('upload', $config);

                if (!$this->upload->do_upload('teacher-profile')) {
                    // Upload failed
                    $error = $this->upload->display_errors();
                    echo $error;
                } else {
                    // ✅ Get uploaded file data
                    $uploadData = $this->upload->data();
                    $teacherProfile = $uploadData['file_name']; // ✔ correct way to get uploaded file name

                    // ✅ Other form fields
                    $teacherID  = $this->input->post('teacher-ID');
                    $fname      = $this->input->post('first-name');
                    $lname      = $this->input->post('last-name');
                    $mname      = $this->input->post('middle-initial');
                    $email      = $this->input->post('email');
                    $suffix     = $this->input->post('suffix');
                    $gender     = $this->input->post('gender');
                    $contact    = $this->input->post('phone');
                    $address    = $this->input->post('address');
                    $pass       = $this->input->post('teacher-ID'); // using teacher-ID as password

                    $data = [
                        'profile'       => $teacherProfile,
                        'teacher_id'    => $teacherID,
                        'fname'         => $fname,
                        'lname'         => $lname,
                        'mname'         => $mname,
                        'email'         => $email,
                        'suffix'        => $suffix,
                        'gender'        => $gender,
                        'contact'       => $contact,
                        'address'       => $address,
                        'password'      => password_hash($pass, PASSWORD_DEFAULT)
                    ];

                    $this->load->model('Admin/Teacher_Model');
                    $this->Teacher_Model->update_teacher($id, $data);

                    $this->session->set_flashdata('success', 'Teacher updated successfully!');
                    redirect('Teachers_list');
                }
            }
        }
    }

    public function search_teacher()
    {
        $query = $this->input->get('query');

        // Remove special characters (anything not a letter, number, or space)
        $clean_query = preg_replace('/[^a-zA-Z0-9\s]/', '', $query);

        $this->load->model('Admin/Teacher_Model');
        $data['teachers'] = $this->Teacher_Model->search_teachers($clean_query);

        $this->load->view('Admin/header/header');
        $this->load->view('Admin/subpage/teachers', $data);
    }

    public function save_section()
    {
        $school_ID = $_SESSION['school_ID']; // or $this->session->userdata('school_ID');

        // Collect POST data
        $section = $this->input->post('section');
        $gLevel  = $this->input->post('gLevel');

        // Load model
        $this->load->model('Admin/Section_Model');

        // Check if section already exists
        $existing = $this->Section_Model->check_existing_section($section, $gLevel, $school_ID);

        if ($existing) {
            $this->session->set_flashdata('error', 'Section already exists for this grade level and school year.');
            redirect('Add_section'); // or back to form
        } else {
            // Create data array
            $data = [
                'section_Name' => $section,
                'grade_level'  => $gLevel,
                'school_ID'    => $school_ID,
            ];

            // Insert into DB
            $this->Section_Model->insert_section($data);

            // Optionally set success message
            $this->session->set_flashdata('success', 'Section successfully added.');
            redirect('Add_section');
        }
    }

    public function update_section()
    {
        $school_ID = $_SESSION['school_ID'];

        $section_ID     = $this->input->post('section_ID');
        $section_name   = $this->input->post('section');
        $section_gLevel = $this->input->post('gLevel');

        $this->load->model('Admin/Section_Model');

        // Check for duplicates
        if ($this->Section_Model->check_duplicate_section($school_ID, $section_name, $section_gLevel, $section_ID)) {
            $this->session->set_flashdata('error', 'Section with the same name and grade level already exists.');
            redirect('Sections_list'); // or back to form
        }

        $data = [
            'section_Name' => $section_name,
            'grade_level'  => $section_gLevel,
        ];

        // Insert into DB
        $this->Section_Model->update_section($data, $section_ID);

        // Optionally set success message
        $this->session->set_flashdata('success', 'Section successfully updated.');
        redirect('Sections_list');
    }

    public function delete_section($id)
    {
        if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] == "logged_in") {
            $this->load->model('Admin/Section_Model');
            $this->Section_Model->delete_section($id);
            $this->session->set_flashdata('success', 'Section deleted successfully!');
            redirect('Sections_list'); // or wherever your list is
        } else {
            redirect('Admin_portal');
        }
    }

    public function search_Section()
    {
        $query = $this->input->get('query');
        $this->load->model('Admin/Section_Model');
        $data['sections'] = $this->Section_Model->search_section($query);

        $this->load->view('Admin/header/header');
        $this->load->view('Admin/subpage/sections', $data);
    }

    public function check_student_lrn_ajax()
    {
        $student_id = $this->input->post('student_id');
        $sy_id = $this->input->post('sy_id');

        $this->load->model('Student_Model');
        $this->load->model('Enrollment_Model');

        $student = $this->Student_Model->get_by_lrn($student_id);

        if ($student) {
            // Check if enrolled in current SY
            $is_enrolled = $this->Enrollment_Model->is_enrolled($student['entity_ID'], $sy_id);

            if ($is_enrolled) {
                echo json_encode(['status' => 'enrolled']);
            } else {
                echo json_encode([
                    'status' => 'exists',
                    'data' => $student // Return student info to autofill
                ]);
            }
        } else {
            echo json_encode(['status' => 'new']); // Not found in database
        }
    }

    public function save_student($SY_ID)
    {
        $school_ID = $_SESSION['school_ID'];

        // Collect POST data
        $studentID                          = $this->input->post('student_id');
        $fname                              = $this->input->post('fname');
        $lname                              = $this->input->post('lname');
        $mname                              = $this->input->post('mname');
        $suffix                             = $this->input->post('suffix');
        $gender                             = $this->input->post('gender');
        $address_street                     = $this->input->post('street');
        $address_baragay                    = $this->input->post('barangay_name');
        $address_city                       = $this->input->post('city_name');
        $address_province                   = $this->input->post('province_name');
        $birthdate                          = $this->input->post('birthdate');
        $gLevel                             = $this->input->post('grade_lvl');
        $section                            = $this->input->post('section');

        $parent_gardian_name                = $this->input->post('parent_gardian');
        $parent_gardian_contact             = $this->input->post('parent_gardian_contact_no');
        $parent_gardian_email               = $this->input->post('parent_gardian_contact_email');
        $parent_gardian_address_street      = $this->input->post('parent_street');
        $parent_gardian_address_barangay    = $this->input->post('parent_barangay_name');
        $parent_gardian_address_city        = $this->input->post('parent_city_name');
        $parent_gardian_address_province    = $this->input->post('parent_province_name');

        $fname_clean  = strtolower(preg_replace("/[^a-z0-9]/i", "", $fname));
        $lname_clean  = strtolower(preg_replace("/[^a-z0-9]/i", "", $lname));
        $gLevel_clean = preg_replace("/[^0-9]/", "", $gLevel);

        $email = "{$fname_clean}{$lname_clean}_grade{$gLevel_clean}@eClass.com";

        $this->load->model('Admin/Student_Model');

        // Check if student ID exists
        if ($this->Student_Model->student_exists_by_id($studentID, $school_ID)) {
            $this->session->set_flashdata('error', 'Student ID already exists.');
            redirect('Student_enlistment');
        }

        // Check if student name exists
        if ($this->Student_Model->student_exists_by_name($fname, $lname, $mname, $suffix, $school_ID)) {
            $this->session->set_flashdata('error', 'Student with the same name already exists.');
            redirect('Student_enlistment');
        }

        // Add student
        $data = [
            'student_ID'        => $studentID, // The LRN
            'entity_ID'         => $studentID, // Use LRN as entity_ID for joins
            'student_number'    => $studentID, // LRN
            'fname'             => $fname,
            'lname'             => $lname,
            'firstname'         => $fname,
            'lastname'          => $lname,
            'mname'             => $mname,
            'suffix'            => $suffix,
            'gender'            => $gender,
            'address_street'    => $address_street,
            'address_barangay'  => $address_baragay,
            'address_city'      => $address_city,
            'address_province'  => $address_province,
            'birthdate'         => $birthdate,
            'email'             => $email,
            'school_ID'         => $school_ID,
        ];

        $student_db_id = $this->Student_Model->insert_student($data);
        
        // Use the LRN (studentID) as the entity identifier for the rest of the function
        $student_entity_ID = $studentID; 

            /*
        |--------------------------------------------------------------------------
        | CHECK PARENT (CASE-INSENSITIVE)
        |--------------------------------------------------------------------------
        */
        $existing_parent = $this->Student_Model->get_parent_by_name($parent_gardian_name);

        if ($existing_parent) {
            // Use existing parent
            $parent_ID = $existing_parent->parent_ID;
        } else {
            // Add new parent
            $parent_data = [
                'parent_gardian_name'                       => $parent_gardian_name,
                'parent_gardian_contact_no'                 => $parent_gardian_contact,
                'parent_gardian_contact_email'              => $parent_gardian_email,
                'parent_gardian_contact_address_street'     => $parent_gardian_address_street,
                'parent_gardian_contact_address_barangay'   => $parent_gardian_address_barangay,
                'parent_gardian_contact_address_city'       => $parent_gardian_address_city,
                'parent_gardian_contact_address_province'   => $parent_gardian_address_province,
                'password'                                  => password_hash($parent_gardian_contact, PASSWORD_DEFAULT),
                'student_Entity_ID'                         => $student_entity_ID
            ];

            $parent_ID = $this->Student_Model->insert_parent($parent_data);
        }


        // Enroll student
        $enrollment_data = [
            'student_ID'        => $student_entity_ID,
            'sy_ID'             => $SY_ID,
            'section_ID'        => $section,
        ];
        $this->Student_Model->enroll_student($enrollment_data);

        // link_parent_student is omitted because parent_tbl already has student_Entity_ID
        // and student_parent_tbl is missing in the database.

        $this->session->set_flashdata('success', 'Student added successfully.');
        redirect('Student_enlistment');
    }

    public function delete_student($id)
    {
        if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] == "logged_in") {
            $this->load->model('Admin/Student_Model');
            $this->Student_Model->delete_student($id);
            $this->Student_Model->delete_parent($id);
            $this->Student_Model->delete_student($id);
            $this->session->set_flashdata('success', 'Student deleted successfully!');
            redirect('Student_list'); // or wherever your list is
        } else {
            redirect('Admin_portal');
        }
    }

    public function update_student($student_entity_id, $parent_entity_id)
    {
        $school_ID = $_SESSION['school_ID'];

        $studentID                          = $this->input->post('student_id');
        $fname                              = $this->input->post('fname');
        $lname                              = $this->input->post('lname');
        $mname                              = $this->input->post('mname');
        $suffix                             = $this->input->post('suffix');
        $gender                             = $this->input->post('gender');
        $address_street                     = $this->input->post('street');
        $address_baragay                    = $this->input->post('barangay_name');
        $address_city                       = $this->input->post('city_name');
        $address_province                   = $this->input->post('province_name');
        $birthdate                          = $this->input->post('birthdate');
        $gLevel                             = $this->input->post('grade_lvl');
        $section                            = $this->input->post('section');
        $parent_gardian_name                = $this->input->post('parent_gardian');
        $parent_gardian_contact             = $this->input->post('parent_gardian_contact_no');
        $parent_gardian_email               = $this->input->post('parent_gardian_contact_email');
        $parent_gardian_address_street      = $this->input->post('parent_street');
        $parent_gardian_address_barangay    = $this->input->post('parent_barangay_name');
        $parent_gardian_address_city        = $this->input->post('parent_city_name');
        $parent_gardian_address_province    = $this->input->post('parent_province_name');

        $fname_clean = strtolower(preg_replace("/[^a-z0-9]/i", "", $fname));
        $lname_clean = strtolower(preg_replace("/[^a-z0-9]/i", "", $lname));
        $gLevel_clean = preg_replace("/[^0-9]/", "", $gLevel);

        $email = "{$fname_clean}.{$lname_clean}_grade{$gLevel_clean}@eClass.com";

        $this->load->model('Admin/Student_Model');

        // Check if student ID exists
        if ($this->Student_Model->student_exists_by_id_for_update($studentID, $school_ID, $student_entity_id)) {
            $this->session->set_flashdata('error', 'Student ID already exists.');
            redirect('Student_list');
        }

        // Check if name exists
        if ($this->Student_Model->student_exists_by_name_for_update($fname, $lname, $mname, $suffix, $school_ID, $student_entity_id)) {
            $this->session->set_flashdata('error', 'Student with the same name already exists.');
            redirect('Student_list');
        }

        // update student
        $data = [
            'student_ID'            => $studentID,
            'student_number'        => $studentID,
            'fname'                 => $fname,
            'lname'                 => $lname,
            'firstname'             => $fname,
            'lastname'              => $lname,
            'mname'                 => $mname,
            'suffix'                => $suffix,
            'gender'                => $gender,
            'address_street'        => $address_street,
            'address_barangay'      => $address_baragay,
            'address_city'          => $address_city,
            'address_province'      => $address_province,
            'birthdate'             => $birthdate,
            'email'                 => $email
        ];

        // Save and get the insert ID
        $this->Student_Model->update_student($student_entity_id, $data);

        // update parent
        $parent_data = [
            'parent_gardian_name'                       => $parent_gardian_name,
            'parent_gardian_contact_no'                 => $parent_gardian_contact,
            'parent_gardian_contact_email'              => $parent_gardian_email,
            'parent_gardian_contact_address_street'     => $parent_gardian_address_street,
            'parent_gardian_contact_address_barangay'   => $parent_gardian_address_barangay,
            'parent_gardian_contact_address_city'       => $parent_gardian_address_city,
            'parent_gardian_contact_address_province'   => $parent_gardian_address_province
        ];

        $this->Student_Model->update_parent($student_entity_id, $parent_data, $parent_entity_id);

        // Update enrolled student
        $enrollment_data = [
            'section_ID'            => $section,
        ];
        $this->Student_Model->update_enrolled_student($student_entity_id, $enrollment_data);

        $this->session->set_flashdata('success', 'Student updated successfully.');
        redirect('Student_list');
    }

    public function search_student()
    {
        if (!isset($_SESSION['admin_logged_in'])) {
            return redirect('Admin_portal');
        }
        if ($_SESSION['admin_logged_in'] !== "logged_in") {
            return redirect('Admin_portal');
        }

        $s_ID  = $_SESSION['school_ID'];
        $query = $this->input->get('query', TRUE);

        // allow email chars too so email searches work
        $clean_query = trim(preg_replace('/[^a-zA-Z0-9@\.\_\-\s]/', '', (string)$query));

        $this->load->model('Admin/Student_Model');

        // school year + sections for the view (unchanged)
        $sy_data = $this->Student_Model->get_SY($s_ID);
        if (!isset($sy_data['SY_ID'])) {
            show_error('School Year data is missing or invalid.');
            return;
        }
        $sy_room_limit   = $sy_data['no_max_students_per_classroom'];
        $data['sy_data'] = $sy_data;
        $data['sections'] = $this->Student_Model->get_all_sections($s_ID, $sy_room_limit);

        // FIX: model now expects only the query
        $data['students'] = $clean_query === '' ? [] : $this->Student_Model->search_student($clean_query);

        $this->load->view('Admin/header/header');
        $this->load->view('Admin/subpage/students', $data);
    }

    public function enroll_old_student($SY_ID)
    {
        $school_ID = $_SESSION['school_ID'];


        $studentEntityID                    = $this->input->post('student_entity_id');
        $studentID                          = $this->input->post('student_id');
        $fname                              = $this->input->post('fname');
        $lname                              = $this->input->post('lname');
        $mname                              = $this->input->post('mname');
        $suffix                             = $this->input->post('suffix');
        $gender                             = $this->input->post('gender');
        $address_street                     = $this->input->post('street');
        $address_baragay                    = $this->input->post('barangay_name');
        $address_city                       = $this->input->post('city_name');
        $address_province                   = $this->input->post('province_name');
        $birthdate                          = $this->input->post('birthdate');
        $gLevel                             = $this->input->post('grade_lvl');
        $section                            = $this->input->post('section');
        $parent_gardian_name                = $this->input->post('parent_gardian');
        $parent_gardian_contact             = $this->input->post('parent_gardian_contact_no');
        $parent_gardian_email               = $this->input->post('parent_gardian_contact_email');
        $parent_gardian_address_street      = $this->input->post('parent_street');
        $parent_gardian_address_barangay    = $this->input->post('parent_barangay_name');
        $parent_gardian_address_city        = $this->input->post('parent_city_name');
        $parent_gardian_address_province    = $this->input->post('parent_province_name');

        $fname_clean = strtolower(preg_replace("/[^a-z0-9]/i", "", $fname));
        $lname_clean = strtolower(preg_replace("/[^a-z0-9]/i", "", $lname));
        $gLevel_clean = preg_replace("/[^0-9]/", "", $gLevel);

        $email = "{$fname_clean}.{$lname_clean}_grade{$gLevel_clean}@eClass.com";

        $this->load->model('Admin/Student_Model');

        // Check if student ID exists
        if ($this->Student_Model->student_exists_by_id_for_update($studentID, $school_ID, $studentEntityID)) {
            $this->session->set_flashdata('error', 'Student ID already exists.');
            redirect('Student_enlistment');
        }

        // Check if name exists
        if ($this->Student_Model->student_exists_by_name_for_update($fname, $lname, $mname, $suffix, $school_ID, $studentEntityID)) {
            $this->session->set_flashdata('error', 'Student with the same name already exists.');
            redirect('Student_enlistment');
        }

        // update student
        $data = [
            'student_ID'            => $studentID,
            'student_number'        => $studentID,
            'fname'                 => $fname,
            'lname'                 => $lname,
            'firstname'             => $fname,
            'lastname'              => $lname,
            'mname'                 => $mname,
            'suffix'                => $suffix,
            'gender'                => $gender,
            'address_street'        => $address_street,
            'address_barangay'      => $address_baragay,
            'address_city'          => $address_city,
            'address_province'      => $address_province,
            'birthdate'             => $birthdate,
            'email'                 => $email,
        ];

        // Save and get the insert ID
        $student_entity_ID = $this->Student_Model->update_student($studentEntityID, $data);

        // update parent
        $parent_data = [
            'parent_gardian_name'                       => $parent_gardian_name,
            'parent_gardian_contact_no'                 => $parent_gardian_contact,
            'parent_gardian_contact_email'              => $parent_gardian_email,
            'parent_gardian_contact_address_street'     => $parent_gardian_address_street,
            'parent_gardian_contact_address_barangay'   => $parent_gardian_address_barangay,
            'parent_gardian_contact_address_city'       => $parent_gardian_address_city,
            'parent_gardian_contact_address_province'   => $parent_gardian_address_province
        ];

        $this->Student_Model->update_parent($studentEntityID, $parent_data);

        // Update enrolled student
        $enrollment_data = [
            'student_ID'            => $student_entity_ID,
            'sy_ID'                 => $SY_ID,
            'section_ID'            => $section,
        ];
        $this->Student_Model->enroll_student($enrollment_data);


        $this->session->set_flashdata('success', 'Student enrolled successfully.');
        redirect('Student_enlistment');
    }

    public function save_assignment()
    {
        $s_ID        = $_SESSION['school_ID'];
        $grade_level = $this->input->post('grade_level');
        $section_ID  = $this->input->post('section_ID');
        $subject_ID  = $this->input->post('subject_ID');
        $teacher_ID  = $this->input->post('teacher_ID');
        $time_start  = $this->input->post('time_start');
        $time_end    = $this->input->post('time_end');
        $days        = $this->input->post('day'); // multiple days array

        $day_str = is_array($days) ? implode('/', $days) : '';

        $this->load->model('Admin/Student_Model');
        // ✅ Get latest school year
        $sy = $this->Student_Model->get_SY($s_ID);

        if ($sy && !empty($grade_level) && !empty($section_ID) && !empty($subject_ID) && !empty($teacher_ID)) {

            $this->load->model('Admin/TeacherAssignment_Model');

            // ✅ Check if schedule already exists using model
            $existing_schedule = $this->TeacherAssignment_Model->check_existing_schedule_tbl(
                $section_ID,
                $subject_ID,
                $s_ID,
                $sy['SY_ID']
            );

            if ($existing_schedule) {
                $this->session->set_flashdata('error', 'Schedule already exists for this section and subject in the current school year.');
            } else {
                // ✅ Check if schedule already exists (same subject, section, teacher, time, and days)
                $existing = $this->TeacherAssignment_Model->check_existing_schedule(
                    $grade_level,
                    $section_ID,
                    $subject_ID,
                    $day_str,
                    $time_start,
                    $time_end
                );

                if ($existing) {
                    $this->session->set_flashdata('error', 'This schedule already exists for this subject and section.');
                } else {
                    // ✅ Insert new assignment
                    $data = [
                        'grade_level' => $grade_level,
                        'section_ID'  => $section_ID,
                        'subject_ID'  => $subject_ID,
                        'teacher_ID'  => $teacher_ID,
                        'school_ID'   => $s_ID,
                        'SY_ID'       => $sy['SY_ID'],
                        'day'         => $day_str,
                        'time_start'  => $time_start,
                        'time_end'    => $time_end
                    ];

                    $saved = $this->TeacherAssignment_Model->save_assignment($data);

                    if ($saved) {
                        $this->session->set_flashdata('success', 'Teacher assigned successfully!');
                    } else {
                        $this->session->set_flashdata('error', 'Failed to save assignment.');
                    }
                }
            }
        } else {
            $this->session->set_flashdata('error', 'Please select all fields before saving.');
        }

        redirect('Teachers_Assignment');
    }


    public function delete_assignment($sched_ID)
    {
        if (empty($sched_ID)) {
            $this->session->set_flashdata('error', 'Invalid schedule ID.');
            redirect('Teachers_Assignment');
        }

        $this->load->model('Admin/TeacherAssignment_Model');

        $deleted = $this->TeacherAssignment_Model->delete_schedule($sched_ID);

        if ($deleted) {
            $this->session->set_flashdata('success', 'Schedule deleted successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete schedule.');
        }

        redirect('Teachers_Assignment');
    }

    public function update_assignment()
    {
        // ✅ Load model
        $this->load->model('Admin/TeacherAssignment_Model');

        // ✅ Get POST data
        $sched_ID    = $this->input->post('sched_ID');
        $subject_ID  = $this->input->post('subject_ID');
        $teacher_ID  = $this->input->post('teacher_Name'); // make sure the select name="teacher_ID"
        $time_start  = $this->input->post('time_start');
        $time_end    = $this->input->post('time_end');
        $days        = $this->input->post('day'); // array of selected days

        // Convert days array to string for DB storage
        $day_str = !empty($days) ? implode('/', $days) : '';

        // ✅ Prepare data array
        $update_data = [
            'subject_ID'  => $subject_ID,
            'teacher_ID'  => $teacher_ID,
            'time_start'  => $time_start,
            'time_end'    => $time_end,
            'day'         => $day_str
        ];

        // ✅ Call model function to update
        $updated = $this->TeacherAssignment_Model->update_schedule($sched_ID, $update_data);

        if ($updated) {
            $this->session->set_flashdata('success', 'Schedule updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to update schedule. Please try again.');
        }

        redirect('Teachers_Assignment');
    }
}
