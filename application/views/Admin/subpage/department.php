<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>eClassroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <script src="https://kit.fontawesome.com/75d764fe7a.js" crossorigin="anonymous"></script>
    <script src="<?php echo base_url(); ?>assets/javascript/admin_js/add_department.js"></script>
    <script src="<?php echo base_url(); ?>assets/javascript/admin_js/add_subject.js"></script>
    <script src="<?php echo base_url(); ?>assets/javascript/admin_js/to_update_subject.js"></script>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Admin/department.css">
</head>

<body>
    <div class="main">
        <div class="group-header">
            <h4>Deparment</h4>
            <a href="#" class="action-icon add_department tooltip-container">
                <i class="fa-solid fa-plus"></i>
                <span class="tooltiptext">Add department</span>
            </a>
        </div>

        <div class="group-container">
            <div class="container_header">
                <div class="department_selection">
                    <form method="post" action="<?= site_url('Department') ?>">
                        <label for="department">Select Department:</label>
                        <select id="department" name="department_id" required onchange="this.form.submit()">
                            <option value="">-- Select Department --</option>
                            <?php if (!empty($departments)): ?>
                                <?php foreach ($departments as $dept): ?>
                                    <option
                                        value="<?= htmlspecialchars($dept['id'], ENT_QUOTES, 'UTF-8') ?>"
                                        <?= ($selected_department_id == $dept['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($dept['department_name'], ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="">No departments found</option>
                            <?php endif; ?>
                        </select>
                    </form>
                </div>

                <div class="department_selection" style="display: flex; justify-content: flex-end; gap:15px;">
                    <a href="#" class="action-icon add_subject tooltip-container">
                        <i class="fa-solid fa-plus"></i>
                        <span class="tooltiptext">Add Subject</span>
                    </a>
                </div>
            </div>

            <div class="container_body">
                <?php for ($grade = 1; $grade <= 6; $grade++): ?>
                    <div class="grade_container">
                        <div class="grade_group_header">
                            <h5>Grade <?php echo $grade; ?></h5>
                        </div>
                        <div class="grade_group_body">
                            <table>
                                <tbody>
                                    <?php
                                    $rows = isset($subjects_by_grade[$grade]) && is_array($subjects_by_grade[$grade])
                                        ? $subjects_by_grade[$grade]
                                        : [];

                                    $printed = false;

                                    if (!empty($rows)) {
                                        foreach ($rows as $subj) {
                                            if (empty($subj) || empty($subj['subject_Name'])) {
                                                continue;
                                            }

                                            $printed = true;
                                            $name = htmlspecialchars($subj['subject_Name'], ENT_QUOTES, 'UTF-8');
                                            $grade_lvl = htmlspecialchars($subj['grade_lvl'], ENT_QUOTES, 'UTF-8');
                                            $id   = isset($subj['subject_ID']) ? rawurlencode((string)$subj['subject_ID']) : '';

                                            echo '<tr>';
                                            echo '  <td>' . $name . '</td>';
                                            echo '  <td style="width:60px; text-align:right;">';
                                            echo '      <a class="edit" role="button" tabindex="0" data-id="' . $id . '" data-name="' . $name . '" data-grade="' . $grade_lvl . '"><i class="fa-solid fa-pen"></i></a>';
                                            echo '      <a href="' . site_url('Delete_Subject/' . $id) . '" class="delete" onclick="return confirm(\'Are you sure you want to delete this subject?\');"><i class="fa-solid fa-trash-can"></i></a>';
                                            echo '  </td>';
                                            echo '</tr>';
                                        }
                                    }

                                    if (!$printed) {
                                        echo '<tr><td colspan="2" style="opacity:.7;">No subject in record.</td></tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>


        <div class="group_add_department_container">
            <div class="add_department_container">
                <div class="add_department_container_header">
                    <h4>Department Adding</h4>

                    <a href="#" class="action-icon close_add_department_btn tooltip-container">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                </div>
                <div class="add_department_container_body">
                    <form action="<?= base_url('Add_department') ?>" method="post">
                        <div class="input_container">
                            <label for="dep_name">Department name:</label>
                            <input type="text" name="dep_name" id="dep_name" required>
                        </div>

                        <div class="button_container">
                            <button type="submit" class="save-btn">Submit</button>
                        </div>
                    </form>
                </div>
            </div>


        </div>

        <div class="group_add_subject_container">
            <div class="add_subject_container">
                <div class="add_subject_container_header">
                    <h4>Subject Adding to <span id="deptNameDisplay"></span></h4>

                    <a href="#" class="action-icon close_add_subject_btn tooltip-container">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                </div>
                <div class="add_subject_container_body">
                    <form action="<?= base_url('Add_Subject') ?>" method="post">
                        <input type="hidden" name="department_id" id="selected_department_id">

                        <div class="input_container">
                            <label for="sub_name">Subject name:</label>
                            <input type="text" name="sub_name" id="sub_name" required>
                        </div>

                        <div class="input_container">
                            <label for="grade_lvl">Grade Level:</label>
                            <select id="grade_lvl" name="grade_lvl" required>
                                <option value="">Select Grade Level</option>
                                <?php for ($i = 1; $i <= 6; $i++): ?>
                                    <option value="<?= $i ?>">Grade <?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="button_container">
                            <button type="submit" class="save-btn">Submit</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        <div class="group_update_subject_container">
            <div class="update_subject_container">
                <div class="update_subject_container_header">
                    <h4>Updating Subject: <span id="updating-subject-name"></span></h4>
                    <a href="#" class="action-icon update tooltip-container">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                </div>
                <div class="update_subject_container_body">
                    <form action="<?php echo base_url('Update_Subject'); ?>" method="post">
                        <input type="hidden" name="sub_id" id="sub_id">
                        <div class="input_container">
                            <label for="update_sub_name">Subject name:</label>
                            <input type="text" name="sub_name" id="update_sub_name" required>
                        </div>

                        <div class="input_container">
                            <label for="update_grade_lvl">Grade Level:</label>
                            <select id="update_grade_lvl" name="grade_lvl" required>
                                <option value="">Select Grade Level</option>
                                <?php for ($i = 1; $i <= 6; $i++): ?>
                                    <option value="<?= $i ?>">Grade <?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="button_container">
                            <button type="submit" class="save-btn">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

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

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-error" id="error-alert">
                <?= $this->session->flashdata('error'); ?>
            </div>

            <script>
                setTimeout(function() {
                    const alertBox = document.getElementById('error-alert');
                    if (alertBox) {
                        alertBox.style.opacity = '0';
                        alertBox.style.transition = 'opacity 0.5s ease';
                        setTimeout(() => alertBox.remove(), 500); // remove after fade out
                    }
                }, 3000); // 3 seconds
            </script>
        <?php endif; ?>
    </div>

</body>

</html>