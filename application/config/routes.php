<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/


/*Default*/
$route['default_controller'] = 'welcome';
$route['404_override']  = '';
$route['translate_uri_dashes'] = FALSE;

/*Admin*/
    /*auth*/
    $route['Admin_portal']                      = 'Admin/Auth/index';
    $route['admin_portal']                      = 'Admin/Auth/index';
    $route['Admin_Logout']                      = 'Admin/Auth/logout';
    $route['Admin_dashboard']                   = 'Admin/Auth/dashboard';
    $route['Teachers_list']                     = 'Admin/Auth/teacher';
    $route['Teachers_Assignment']               = 'Admin/Auth/Teachers_Assignment';
    $route['Add_teacher']                       = 'Admin/Auth/add_teacher';
    $route['Student_Info/(:num)']               = 'Admin/Auth/student_info/$1';
    $route['Edit_Teacher/(:num)']               = 'Admin/Auth/edit_teacher/$1';
    $route['Sections_list']                     = 'Admin/Auth/section_lists';
    $route['Section_Dashboard/(:num)/(:num)']   = 'Admin/Auth/section_dashboard/$1/$2';
    $route['Add_section']                       = 'Admin/Auth/add_section';
    $route['Student_list']                      = 'Admin/Auth/students';
    $route['Student_enlistment']                = 'Admin/Auth/student_enlistment';
    $route['Edit_student/(:num)']               = 'Admin/Auth/edit_student/$1';
    $route['My_Profile']                        = 'Admin/Auth/my_profile';
    $route['SY_Settings']                       = 'Admin/Auth/sy_settings';
    $route['Department']                        = 'Admin/Auth/department';

    /*post*/
    $route['Admin_Login']                       = 'Admin/Post/login';
    $route['Update_profile/(:num)']             = 'Admin/Post/update_profile/$1';
    $route['Update_password/(:num)']            = 'Admin/Post/update_password/$1';
    $route['Update_Sy']                         = 'Admin/Post/save_sy';
    $route['Add_Teacher']                       = 'Admin/Post/save_teacher';
    $route['Delete_Teacher/(:num)']             = 'Admin/Post/delete_teacher/$1';
    $route['Update_Teacher/(:num)']             = 'Admin/Post/update_teacher/$1';
    $route['Search_Teacher']                    = 'Admin/Post/search_teacher';
    $route['Search_Section']                    = 'Admin/Post/search_Section';
    $route['Add_Section']                       = 'Admin/Post/save_section';
    $route['update_Section']                    = 'Admin/Post/update_section';
    $route['Delete_Section/(:num)']             = 'Admin/Post/delete_section/$1';
    $route['Add_Student/(:num)']                = 'Admin/Post/save_student/$1';
    $route['enroll_old_Student/(:num)']         = 'Admin/Post/enroll_old_student/$1';
    $route['Delete_Student/(:num)']             = 'Admin/Post/delete_student/$1';
    $route['Update_Student/(:num)/(:num)']      = 'Admin/Post/update_student/$1/$2';
    $route['Search_Student']                    = 'Admin/Post/search_student';
    $route['Add_department']                    = 'Admin/Post/add_department';
    $route['Add_Subject']                       = 'Admin/Post/add_subject';
    $route['Delete_Subject/(:num)']             = 'Admin/Post/delete_subject/$1';
    $route['Update_Subject']                    = 'Admin/Post/update_subject';
    $route['Save_Teachers_Assignment']          = 'Admin/Post/save_assignment';
    $route['Delete_Assignment/(:num)']          = 'Admin/Post/delete_assignment/$1';
    $route['Update_Assignment']                 = 'Admin/Post/update_assignment';
/*-------------------------------------------------------------------------------------------------------*/


/*Teacher*/
    /*auth*/
    $route['Teacher_portal']                    = 'Teacher/Auth/index';
    $route['teacher_portal']                    = 'Teacher/Auth/index';
    $route['Teacher_Logout']                    = 'Teacher/Auth/logout';
    $route['Teacher_dashboard']                 = 'Teacher/Auth/dashboard';
    $route['Teacher_Profile']                   = 'Teacher/Auth/teacher_profile';
    $route['Section_Subject/(:num)/(:num)']     = 'Teacher/Auth/section_subject/$1/$2';

    /*post*/
    $route['Teacher_Login']                     = 'Teacher/Post/login';
    $route['Update_Profile']                    = 'Teacher/Post/update_profile';
    $route['Update_Password']                   = 'Teacher/Post/update_password';
    $route['create_classrecord/(:num)/(:num)']  = 'Teacher/Post/create_classrecord/$1/$2';
    $route['save_grades']                       = 'Teacher/Post/save_grades';
/*-------------------------------------------------------------------------------------------------------*/


/*Parent*/
    /*auth*/
    $route['Parent_portal']                     = 'Parent/Auth/index';
    $route['parent_portal']                     = 'Parent/Auth/index';
    $route['Parent_Logout']                     = 'Parent/Auth/logout';
    $route['Parent_Dashboard']                  = 'Parent/Auth/Parent_Dashboard';
    $route['check_student']                     = 'Parent/Auth/check_student';
    $route['Parent_Student_list']               = 'Parent/Auth/student_list';
    $route['Student_Information']               = 'Parent/Auth/student_information';
    $route['Per_Student_Record/(:num)']         = 'Parent/Auth/perstudent_view/$1';

    /*post*/
    $route['Parent_Login']                      = 'Parent/Post/login';
/*-------------------------------------------------------------------------------------------------------*/



    $route['phpinfo']                           = 'Parent/Auth/phpinfo';