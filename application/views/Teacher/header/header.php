<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <script src="https://kit.fontawesome.com/75d764fe7a.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Teacher/header.css">
</head>
<body>
    <div class="header-wrapper">
        <div class="section-container">
            <div class="section1">
                <div class="logo">
                    <img src="<?= base_url(); ?>assets/resource/eCLasslogo.png" alt="" srcset="">
                    <p class="label">eClassroom</p>
                </div>
            </div>
            <div class="section2">
                <?php foreach($teacher_data as $teacher): ?>
                    <div class="notification_section">
                        <ul>
                            <li><a href="#"><i class="fa-solid fa-bullhorn"></i></a></li>
                            <li><a href="#"><i class="fa-solid fa-bell"></i></a></li>
                        </ul>
                    </div>

                    <div class="dropdown-container">
                        <div class="img" onclick="toggleDropdown(this)">
                            <img src="<?= base_url('assets/resource/' . $teacher['profile']); ?>" alt="Profile Image">
                        </div>
                        
                        <div class="dropdown-menu">
                            <ul>
                                <li><a href="#" id="viewProfile">View Profile</a></li>
                                <li><a href="<?php echo base_url("Teacher_Logout")?>">Logout</a></li>
                            </ul>
                        </div>
                    </div>

                    <script>
                        function toggleDropdown(element) {
                            const dropdown = element.nextElementSibling;
                            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
                        }

                        // Optional: hide dropdown when clicking outside
                        document.addEventListener('click', function(event) {
                            const dropdowns = document.querySelectorAll('.dropdown-menu');
                            dropdowns.forEach(menu => {
                                if (!menu.previousElementSibling.contains(event.target)) {
                                    menu.style.display = 'none';
                                }
                            });
                        });
                    </script>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>