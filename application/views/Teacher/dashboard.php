<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>eClassroom | Teachers</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Teacher/dashboard.css">
    <script src="<?php echo base_url(); ?>assets/javascript/teacher_js/teacher_profile.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <div class="main-wrapper">
        <div class="group-1">
            <div class="t_name">
                <?php foreach ($teacher_data as $teacher): ?>
                    <p>
                        Welcome
                        <?php echo $teacher['fname']; ?>
                        <?php echo $teacher['mname']; ?>.
                        <?php echo $teacher['lname']; ?>
                        <?php echo $teacher['suffix'] ? $teacher['suffix'] . '.' : ''; ?>
                    </p>
                <?php endforeach; ?>
            </div>

        </div>

        <div class="group-2">
            <div class="group-2_cols1">
                <div class="current-class">
                    <p>Current Classes</p>
                </div>
                <div class="next-class">
                    <p>Next Classes</p>
                </div>
            </div>
            <div class="group-2_cols2">
                <div class="current-class">
                    <?php if (!empty($current_class)): ?>
                        <div class="class-card">
                            <div class="class-header">
                                <span class="badge">ONGOING</span>
                                <span class="time">
                                    <?= date('h:i A', strtotime($current_class->time_start)); ?>
                                    –
                                    <?= date('h:i A', strtotime($current_class->time_end)); ?>
                                </span>
                            </div>

                            <div class="class-body">
                                <h3><?= html_escape($current_class->subject_name); ?></h3>

                                <p>
                                    <strong>Grade:</strong> <?= html_escape($current_class->grade_level); ?>
                                </p>
                                <p>
                                    <strong>Section:</strong> <?= html_escape($current_class->section_name); ?>
                                </p>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="no-class">
                            <p>No current class right now.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="next-class">
                    <?php if (!empty($next_class)): ?>
                        <div class="class-card next">
                            <div class="class-header">
                                <span class="badge upcoming">UPCOMING</span>
                                <span class="time">
                                    <?= date('h:i A', strtotime($next_class->time_start)); ?>
                                    –
                                    <?= date('h:i A', strtotime($next_class->time_end)); ?>
                                </span>
                            </div>

                            <div class="class-body">
                                <h3><?= html_escape($next_class->subject_name); ?></h3>

                                <p>
                                    <strong>Grade:</strong> <?= html_escape($next_class->grade_level); ?>
                                </p>
                                <p>
                                    <strong>Section:</strong> <?= html_escape($next_class->section_name); ?>
                                </p>
                            </div>
                        </div>
                    <?php else: ?>
                        <p>No upcoming classes today.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="group-3">
            <div class="group-3_cols1">
                <p>Subject Load:</p>
            </div>
            <div class="group-3_cols2">
                <?php if (!empty($schedule_data)): ?>
                    <?php foreach ($schedule_data as $row): ?>

                        <div class="subject_container" onclick="window.location.href='<?= site_url('Section_Subject/' . $row['subject_ID'] . '/' . $row['section_ID']); ?>'">

                            <!-- HEADER -->
                            <div class="subject_container_header">
                                <h5><?= htmlspecialchars($row['subject_Name'], ENT_QUOTES, 'UTF-8'); ?></h5>
                            </div>

                            <!-- BODY (IMAGE) -->
                            <div class="subject_container_body">
                                <img src="<?= base_url('assets/resource/img_code.jpg'); ?>" alt="Class Image">
                            </div>

                            <!-- FOOTER -->
                            <div class="subject_container_footer">
                                <p>
                                    Schedule:<br>
                                    Day: <br>
                                    <span class="value">
                                        <?= htmlspecialchars($row['day'], ENT_QUOTES, 'UTF-8'); ?>
                                    </span><br>
                                    Time: <br>
                                    <span class="value">
                                        <?= htmlspecialchars(
                                            date('h:i A', strtotime($row['time_start'])) . ' - ' .
                                                date('h:i A', strtotime($row['time_end'])),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>
                                    </span><br>
                                </p>

                                <p>
                                    Grade and Section: <br>
                                    <span class="value">
                                        <span style="font-weight: bold; font-size: 16px;">
                                            <?= htmlspecialchars(
                                                'Grade ' . $row['grade_level'] . ' - ' . $row['section_name'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>
                                        </span>
                                    </span>
                                </p>
                            </div>
                        </div>

                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No assigned schedule found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php foreach ($teacher_data as $teacher): ?>
        <div class="profileSection" id="profileSection">
            <div class="profile_Container">
                <div class="sidebar">
                    <div class="profile-info">
                        <img src="<?= base_url('assets/resource/' . $teacher['profile']); ?>" alt="Profile Image">
                        <h3><?php echo $teacher['fname'] . ' ' . $teacher['lname'] . ' ' . $teacher['suffix']; ?></h3>
                    </div>

                    <ul class="menu">
                        <li class="active">Profile</li>
                        <li>Password</li>
                    </ul>
                </div>

                <div class="content">
                    <div class="close_btn_section">
                        <h2>Profile</h2>

                        <button class="close-btn closeProfile">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <form class="settings-form" action="<?php echo base_url('Update_Profile') ?>" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $teacher['teacher_id']; ?>">
                        <div class="form-row">
                            <div class="form-group-image">
                                <?php if (!empty($teacher['profile'])): ?>
                                    <img
                                        id="profilePreview"
                                        src="<?= base_url('assets/resource/' . $teacher['profile']); ?>"
                                        alt="Profile Image"
                                        width="100"
                                        height="100"
                                        style="border-radius: 50%; object-fit: cover;">
                                <?php else: ?>
                                    <img
                                        id="profilePreview"
                                        src="<?= base_url('assets/resource/default.png'); ?>"
                                        alt="Profile Image"
                                        width="100"
                                        height="100"
                                        style="border-radius: 50%; object-fit: cover;">
                                <?php endif; ?>

                                <input
                                    type="file"
                                    name="profile_image"
                                    id="profile_image"
                                    accept="image/*">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>First Name</label>
                                <input type="text" name="fname" value="<?php echo $teacher['fname']; ?>">
                            </div>
                            <div class="form-group">
                                <label>M.I</label>
                                <input type="text" name="mname" value="<?php echo $teacher['mname']; ?>">
                            </div>
                            <div class="form-group">
                                <label>First Name</label>
                                <input type="text" name="lname" value="<?php echo $teacher['lname']; ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Suffix</label>
                            <select name="suffix">
                                <?php
                                $suffixes = ["", "Jr", "Sr", "I", "II", "III", "IV"];
                                $currentSuffix = $teacher['suffix'];
                                foreach ($suffixes as $suf) {
                                    $selected = ($suf == $currentSuffix) ? 'selected' : '';
                                    echo "<option value='$suf' $selected>$suf</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Gender</label>
                            <select name="gender">
                                <?php
                                $genders = ["", "Male", "Female"];
                                $currentGender = $teacher['gender'];
                                foreach ($genders as $gender) {
                                    $selected = ($gender == $currentGender) ? 'selected' : '';
                                    echo "<option value='$gender' $selected>$gender</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Address</label>
                                <input type="text" name="address" value="<?php echo $teacher['address']; ?>">
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" value="<?php echo $teacher['email']; ?>">
                            </div>
                        </div>

                        <div class="form-group full-width">
                            <label>Bio</label>
                            <textarea rows="5" name="bio"><?php echo $teacher['bio']; ?></textarea>
                        </div>

                        <div class="buttons">
                            <button type="submit" class="update-btn">Update</button>
                        </div>
                    </form>
                </div>

                <div class="account" style="display:none;">
                    <div class="close_btn_section">
                        <h2>Profile</h2>

                        <button class="close-btn closeProfile">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <form class="settings-form_account" action="<?php echo base_url('Update_Password') ?>" method="post">
                        <input type="hidden" name="id" value="<?php echo $teacher['teacher_id']; ?>">

                        <div class="form-row">
                            <div class="form-group">
                                <label>Current Password</label>
                                <div class="password-wrapper">
                                    <input type="password" name="current_password" id="current_password" required>
                                    <i class="fas fa-eye toggle-password" data-target="current_password"></i>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>New Password</label>
                                <div class="password-wrapper">
                                    <input type="password" name="new_password" id="new_password" required>
                                    <i class="fas fa-eye toggle-password" data-target="new_password"></i>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Confirm Password</label>
                                <div class="password-wrapper">
                                    <input type="password" name="confirm_password" id="confirm_password" required>
                                    <i class="fas fa-eye toggle-password" data-target="confirm_password"></i>
                                </div>
                            </div>
                        </div>

                        <div class="buttons">
                            <button type="submit" class="update-btn">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        </div>
    <?php endforeach; ?>
</body>

</html>