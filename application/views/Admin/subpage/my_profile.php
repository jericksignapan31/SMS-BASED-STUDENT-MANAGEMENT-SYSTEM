<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>eClassroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <script src="https://kit.fontawesome.com/75d764fe7a.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Admin/my_profile.css">
    <script src="<?php echo base_url(); ?>assets/javascript/admin_js/my_profile.js"></script>
</head>
<body>
    <div class="main">
        <div class="group-container">
            <div class="group-1">
                <button class="tab-button active" id="btn1">Profile Overview</button>
                <button class="tab-button" id="btn2">Edit Profile</button>
                <button class="tab-button" id="btn3">Change Password</button>
            </div>

            <div class="group-2">
                <h2>My Profile</h2>
                <?php foreach($admin_data as $admin): ?>
                    <img id="preview-image" src="<?= base_url('assets/resource/' . (!empty($admin['profile']) ? $admin['profile'] : 'default-profile.png')); ?>" alt="" srcset="">

                    <h5>Profile Details</h5>
                    <div class="group-2_content_group">
                        <dl>
                            <div>
                                <dt>Full Name</dt>
                                <dd>
                                    <?= $admin['fname'] ?>
                                    <?= !empty($admin['mname']) ? $admin['mname'] . '.' : '' ?>
                                    <?= $admin['lname'] ?>
                                    <?= !empty($admin['suffix']) ? ' ' . $admin['suffix'] . '.' : '' ?>
                                </dd>
                            </div>
                            <div>
                                <dt>Birthdate</dt>
                                <dd><?php echo $admin['birthdate'];?></dd>
                            </div>
                            <div>
                                <dt>Gender</dt>
                                <dd><?php echo $admin['gender'];?></dd>
                            </div>
                            <div>
                                <dt>Address</dt>
                                <dd><?php echo $admin['address'];?></dd>
                            </div>
                        </dl>
                    </div>

                    <h5>Account Details</h5>
                    <div class="group-2_content_group">
                        <dl>
                            <div>
                                <dt>Account Type</dt>
                                <dd><?php echo $admin['account_type'];?></dd>
                            </div>
                            <div>
                                <dt>Email</dt>
                                <dd><?php echo $admin['email'];?></dd>
                            </div>
                        </dl>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="group-3">
                <h2>Edit Profile</h2>
                <?php foreach($admin_data as $admin): ?>
                    <form action="<?= base_url('Update_profile/' . $admin['admin_ID']) ?>" method="post" enctype="multipart/form-data">
                        <div class="edit_profile-group-1">
                            <img id="update-preview-image" src="<?= base_url('assets/resource/' . (!empty($admin['profile']) ? $admin['profile'] : 'default-profile.png')); ?>" alt="" srcset="">

                            <input type="file" id="admin-profile" name="admin-profile" accept=".jpeg,.jpg,.JPEG,.JPG,.png,.PNG">
                        </div>

                        <div class="edit_profile-group-2">
                            <dt>Fullname: </dt>
                            <div>
                                <div class="input-group">
                                    <input type="text" id="f-name" name="f-name" required value="<?= $admin['fname'] ?>">
                                    <label for="f-name">Firstname</label>
                                </div>
                                <div class="input-group">
                                    <input type="text" id="m-name" name="m-name" value="<?= $admin['mname'] ?>" maxlength="1">
                                    <label for="m-name">M.I</label>
                                </div>
                                <div class="input-group">
                                    <input type="text" id="l-name" name="l-name" required value="<?= $admin['lname'] ?>">
                                    <label for="l-name">Lastname</label>
                                </div>
                                <div class="input-group">
                                    <input type="text" id="suffix" name="suffix" value="<?= $admin['suffix'] ?>">
                                    <label for="suffix">Suffix</label>
                                </div>
                            </div>
                        </div>

                        <div class="edit_profile-group-3">
                            <dt>Birthdate: </dt>
                            <div>
                                <?php
                                    // Safely extract parts from the stored date string: "July-5-1995"
                                    $birthParts = explode('-', $admin['birthdate']); // ['July', '5', '1995']
                                    $birthMonth = isset($birthParts[0]) ? $birthParts[0] : '';
                                    $birthDay   = isset($birthParts[1]) ? (int)$birthParts[1] : '';
                                    $birthYear  = isset($birthParts[2]) ? (int)$birthParts[2] : '';
                                ?>

                                <!-- Month Dropdown -->
                                <div class="input-group">
                                    <select id="birth-month" name="birth-month" required>
                                        <?php
                                            for ($m = 1; $m <= 12; $m++) {
                                                $monthName = date('F', mktime(0, 0, 0, $m, 10));
                                                $selected = ($birthMonth == $monthName) ? 'selected' : '';
                                                echo "<option value='$monthName' $selected>$monthName</option>";
                                            }
                                        ?>
                                    </select>
                                    <label for="birth-month">Month</label>
                                </div>

                                <!-- Day Dropdown -->
                                <div class="input-group">
                                    <select id="birth-day" name="birth-day" required>
                                        <?php
                                            for ($d = 1; $d <= 31; $d++) {
                                                $selected = ($birthDay == $d) ? 'selected' : '';
                                                echo "<option value='$d' $selected>$d</option>";
                                            }
                                        ?>
                                    </select>
                                    <label for="birth-day">Day</label>
                                </div>

                                <!-- Year Dropdown -->
                                <div class="input-group">
                                    <select id="birth-year" name="birth-year" required>
                                        <?php
                                            $currentYear = date('Y');
                                            for ($y = $currentYear; $y >= 1900; $y--) {
                                                $selected = ($birthYear == $y) ? 'selected' : '';
                                                echo "<option value='$y' $selected>$y</option>";
                                            }
                                        ?>
                                    </select>
                                    <label for="birth-year">Year</label>
                                </div>
                            </div>
                        </div>

                        <div class="edit_profile-group-4">
                            <dt>Gender: </dt>
                            <div class="gender-options">
                                <label><input type="radio" name="gender" value="Male" <?= $admin['gender'] == 'Male' ? 'checked' : '' ?>> Male</label>
                                <label><input type="radio" name="gender" value="Female" <?= $admin['gender'] == 'Female' ? 'checked' : '' ?>> Female</label>
                            </div>
                        </div>

                        <div class="edit_profile-group-5">
                            <dt>Email: </dt>
                            <input type="email" id="email" name="email" required value="<?= $admin['email'] ?>">
                        </div>

                        <div class="edit_profile-group-6">
                            <dt>Address: </dt>
                            <textarea id="address" name="address" rows="4" class="form-control"><?= $admin['address'] ?></textarea>
                        </div>

                        <div class="edit_profile_buttons">
                            <button type="submit" class="save-btn">Save Changes</button>
                        </div>
                    </form>
                <?php endforeach; ?>

                <script>
                            document.getElementById('admin-profile').addEventListener('change', function (event) {
                                const file = event.target.files[0];
                                const preview = document.getElementById('update-preview-image');

                                if (file) {
                                    const reader = new FileReader();
                                    reader.onload = function (e) {
                                        preview.src = e.target.result;
                                    }
                                    reader.readAsDataURL(file);
                                }
                            });
                        </script>
            </div>

            <div class="group-4">
                <h2>Change password</h2>
                <?php foreach($admin_data as $admin): ?>
                    <div class="change-password-container">
                        <form id="changePasswordForm" method="post" action="<?= base_url('Update_password/' . $admin['admin_ID']) ?>">
                            <div class="change-password-input-group">
                                <label for="currentPassword">Current Password</label>
                                <input type="password" id="currentPassword" name="currentPassword" required>
                            </div>

                            <div class="change-password-input-group">
                                <label for="newPassword">New Password</label>
                                <input type="password" id="newPassword" name="newPassword" required>
                            </div>

                            <div class="change-password-input-group">
                                <label for="rePassword">Re-enter New Password</label>
                                <div class="newPass">
                                    <input type="password" id="rePassword" name="rePassword" required onpaste="return false" onkeydown="return disableCtrlV(event)">
                                    <div id="passwordError" class="error"></div>
                                </div>
                            </div>

                            <button type="submit" class="btn-submit">Change Password</button>
                        </form>
                    </div>

                    <script>
                        document.getElementById("changePasswordForm").addEventListener("submit", function(e) {
                            const newPassword = document.getElementById("newPassword").value;
                            const rePassword = document.getElementById("rePassword").value;
                            const errorDiv = document.getElementById("passwordError");

                            errorDiv.textContent = "";

                            if (newPassword !== rePassword) {
                                errorDiv.textContent = "New passwords do not match.";
                                e.preventDefault();
                            } else if (newPassword.length < 6) {
                                errorDiv.textContent = "Password must be at least 6 characters.";
                                e.preventDefault();
                            }
                        });
                    </script>
                <?php endforeach; ?>
            </div>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-error" id="error-alert">
                    <?= $this->session->flashdata('error'); ?>
                </div>

                <script>
                    document.addEventListener("DOMContentLoaded", function () {
                        // Show group-4 and hide others
                        document.querySelector(".group-2").style.display = "none";
                        document.querySelector(".group-3").style.display = "none";
                        document.querySelector(".group-4").style.display = "block";
                        
                        // Toggle tab buttons
                        document.querySelector("#btn1")?.classList.remove("active");
                        document.querySelector("#btn2")?.classList.remove("active");
                        document.querySelector("#btn3")?.classList.add("active");

                        // Auto-hide alert
                        const alertBox = document.getElementById('error-alert');
                        setTimeout(() => {
                            if (alertBox) {
                                alertBox.style.transition = 'opacity 0.5s ease';
                                alertBox.style.opacity = '0';
                                setTimeout(() => alertBox.remove(), 500);
                            }
                        }, 3000); // 3 seconds
                    });
                </script>
            <?php endif; ?>

            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success" id="success-alert">
                    <?= $this->session->flashdata('success'); ?>
                </div>

                <script>
                    setTimeout(function() {
                        const alertBox = document.getElementById('success-alert');
                        if (alertBox) {
                            alertBox.style.opacity = '0';
                            alertBox.style.transition = 'opacity 0.5s ease';
                            setTimeout(() => alertBox.remove(), 500); // remove after fade out
                        }
                    }, 3000); // 3 seconds
                </script>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>