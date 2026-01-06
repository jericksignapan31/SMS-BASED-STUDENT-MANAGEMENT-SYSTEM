<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <script src="https://kit.fontawesome.com/75d764fe7a.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Admin/header.css">
</head>

<body>
    <div class="nav">
        <div class="logo">
            <img src="<?php echo base_url(); ?>assets/resource/eCLasslogo.png" alt="" srcset="">
            <h2>eClassroom</h2>
            <p class="tagline">Organize, track, and manage your classroom in one place.</p>
        </div>
        <hr>
        <ul>
            <li class="<?= $this->uri->segment(1) == 'Admin_dashboard' ? 'active' : '' ?>">
                <a href="<?= base_url("Admin_dashboard") ?>">
                    <i class="fa-solid fa-house-laptop"></i>&nbsp; Dashboard
                </a>
            </li>

            <li class="dropdown <?= in_array($this->uri->segment(1), ['Teachers_list', 'Add_teacher', 'Edit_Teacher', 'Search_Teacher', 'Teachers_Assignment']) ? 'active open' : '' ?>">
                <a href="#" class="dropdown-toggle">
                    <i class="fa-solid fa-chalkboard-user"></i>&nbsp; Teachers
                    <i class="fa-solid fa-caret-down" style="float: right;"></i>
                </a>
                <ul class="submenu">
                    <li class="<?= $this->uri->segment(1) == 'Add_teacher' ? 'active' : '' ?>">
                        <a href="<?= base_url("Add_teacher") ?>">
                            <i class="fa-solid fa-plus"></i>&nbsp; New
                        </a>
                    </li>
                    <li class="<?= in_array($this->uri->segment(1), ['Teachers_list', 'Edit_Teacher', 'Search_Teacher']) ? 'active' : '' ?>">
                        <a href="<?= base_url("Teachers_list") ?>">
                            <i class="fa-solid fa-users-viewfinder"></i>&nbsp; List
                        </a>
                    </li>
                    <li class="<?= in_array($this->uri->segment(1), ['Teachers_Assignment']) ? 'active' : '' ?>">
                        <a href="<?= base_url("Teachers_Assignment") ?>">
                            <i class="fas fa-chalkboard-teacher"></i>&nbsp; Assignment
                        </a>
                    </li>
                </ul>
            </li>

            <li class="dropdown <?= in_array($this->uri->segment(1), ['Add_section', 'Sections_list', 'Section_Dashboard', 'Section', 'Section_Subject']) ? 'active open' : '' ?>">
                <a href="#" class="dropdown-toggle">
                    <i class="fa-solid fa-users-viewfinder"></i>&nbsp; Sections
                    <i class="fa-solid fa-caret-down" style="float: right;"></i>
                </a>
                <ul class="submenu">
                    <li class="<?= $this->uri->segment(1) == 'Add_section' ? 'active' : '' ?>">
                        <a href="<?= base_url("Add_section") ?>">
                            <i class="fa-solid fa-plus"></i>&nbsp; Add
                        </a>
                    </li>
                    <li class="<?= in_array($this->uri->segment(1), ['Sections_list', 'Section_Dashboard', 'Section']) ? 'active' : '' ?>">
                        <a href="<?= base_url("Sections_list") ?>">
                            <i class="fa-solid fa-users-viewfinder"></i>&nbsp; List
                        </a>
                    </li>
                </ul>
            </li>

            <li class="dropdown <?= in_array($this->uri->segment(1), ['Student_list', 'Student_enlistment', 'Search_Student', 'Edit_student', 'Student_Info']) ? 'active open' : '' ?>">
                <a href="#" class="dropdown-toggle">
                    <i class="fa-solid fa-user-graduate"></i>&nbsp; Students
                    <i class="fa-solid fa-caret-down" style="float: right;"></i>
                </a>
                <ul class="submenu">
                    <li class="<?= $this->uri->segment(1) == 'Student_enlistment' ? 'active' : '' ?>">
                        <a href="<?= base_url("Student_enlistment") ?>">
                            <i class="fa-solid fa-plus"></i>&nbsp; Enlistment
                        </a>
                    </li>
                    <li class="<?= in_array($this->uri->segment(1), ['Student_list', 'Search_Student', 'Edit_student', 'Student_Info']) ? 'active' : '' ?>">
                        <a href="<?= base_url("Student_list") ?>">
                            <i class="fa-solid fa-users-viewfinder"></i>&nbsp; List
                        </a>
                    </li>

                </ul>
            </li>

            <li class="dropdown <?= in_array($this->uri->segment(1), ['My_Profile', 'SY_Settings', 'Subjects', 'Department']) ? 'active open' : '' ?>">
                <a href="#" class="dropdown-toggle">
                    <i class="fa-solid fa-gear"></i>&nbsp; Settings
                    <i class="fa-solid fa-caret-down" style="float: right;"></i>
                </a>
                <ul class="submenu">
                    <li class="<?= $this->uri->segment(1) == 'My_Profile' ? 'active' : '' ?>">
                        <a href="<?= base_url("My_Profile") ?>">
                            <i class="fa-solid fa-user"></i>&nbsp; My Profile
                        </a>
                    </li>
                    <li class="<?= $this->uri->segment(1) == 'SY_Settings' ? 'active' : '' ?>">
                        <a href="<?= base_url('SY_Settings') ?>">
                            <i class="fa-solid fa-calendar-days"></i>&nbsp; S.Y. Settings
                        </a>
                    </li>
                    <li class="<?= $this->uri->segment(1) == 'Department' ? 'active' : '' ?>">
                        <a href="<?= base_url('Department') ?>">
                            <i class="fa-solid fa-list-ul"></i>&nbsp; Department
                        </a>
                    </li>
                </ul>
            </li>
        </ul>

        <!-- JS for dropdown toggles -->
        <script>
            document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();

                    const currentDropdown = this.parentElement;
                    const allDropdowns = document.querySelectorAll('.dropdown');

                    // Close all other open dropdowns
                    allDropdowns.forEach(dropdown => {
                        if (dropdown !== currentDropdown) {
                            dropdown.classList.remove('open');
                        }
                    });

                    // Toggle current dropdown
                    currentDropdown.classList.toggle('open');
                });
            });
        </script>



        <a class="logout" href="<?php echo base_url("Admin_Logout") ?>"><i class="fa-solid fa-right-from-bracket"></i>&nbsp; logout</a>
    </div>
</body>

</html>