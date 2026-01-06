<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>eClassroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <script src="https://kit.fontawesome.com/75d764fe7a.js" crossorigin="anonymous"></script>
    <script src="<?php echo base_url(); ?>assets/javascript/admin_js/update_student.js"></script>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Admin/student_info.css">
</head>

<body>
    <div class="main">
        <div class="group_header">
            <h3>Student Information</h3>
        </div>
        <div class="group_body">
            <div class="info_content">
                <!-- LEFT: Profile -->
                <div class="group1">
                    <img src="<?= base_url('assets/resource/' . (!empty($student['profile']) ? $student['profile'] : 'default-profile.png')); ?>"
                        alt="Student Profile"
                        class="student-profile">
                </div>

                <!-- RIGHT: Info Form -->
                <div class="group2">
                    <form class="student-info-form">
                        <div class="form-row-group-1">
                            <div class="form-row">
                                <label>Student ID/LRN</label>
                                <input type="text" value="<?= htmlspecialchars($student['Student_ID']); ?>" readonly>
                            </div>

                            <div class="form-row">
                                <label>Student Name</label>
                                <input type="text" value=" <?= htmlspecialchars(
                                                                $student['fname'] . ' ' .
                                                                    ($student['mname'] ? substr($student['mname'], 0, 1) . '. ' : '') .
                                                                    $student['lname'] .
                                                                    ($student['suffix'] ? ' ' . $student['suffix'] : '')
                                                            ); ?>" readonly>
                            </div>

                            <div class="form-row">
                                <label>Gender</label>
                                <input type="text" value="<?= htmlspecialchars($student['gender']); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-row-group-2">
                            <div class="form-row">
                                <label>Birthdate</label>
                                <input type="text" value="<?= htmlspecialchars($student['birthdate']); ?>" readonly>
                            </div>

                            <div class="form-row">
                                <label>Student Address</label>
                                <input type="text"
                                    value="<?= htmlspecialchars(
                                                trim(
                                                    $student['address_barangay'] . ', ' .
                                                        $student['address_city'] . ', ' .
                                                        $student['address_province'],
                                                    ', '
                                                )
                                            ); ?>"
                                    readonly>
                            </div>

                            <div class="form-row">
                                <label>Grade / Section</label>
                                <input type="text"
                                    value="<?= !empty($student['grade_level']) && !empty($student['section_Name'])
                                                ? htmlspecialchars($student['grade_level'] . ' - ' . $student['section_Name'])
                                                : 'Not enrolled for this school year'; ?>"
                                    style="<?= empty($student['grade_level'])
                                                ? 'color:#dc2626; font-weight:600;'
                                                : ''; ?>"
                                    readonly>
                            </div>
                        </div>

                        <div class="form-row-group-3">

                            <div class="form-row">
                                <label>Parent / Guardian</label>
                                <input type="text" value="<?= htmlspecialchars($student['parent_gardian_name']); ?>" readonly>
                            </div>

                            <div class="form-row">
                                <label>Parent Contact</label>
                                <input type="text" value="<?= htmlspecialchars($student['parent_gardian_contact_no']); ?>" readonly>
                            </div>

                            <div class="form-row">
                                <label>Parent / Guardian address</label>
                                <input type="text"
                                    value="<?= htmlspecialchars(
                                                trim(
                                                    $student['parent_gardian_contact_address_street'] . ', ' .
                                                        $student['parent_gardian_contact_address_barangay'] . ', ' .
                                                        $student['parent_gardian_contact_address_city'] . ', ' .
                                                        $student['parent_gardian_contact_address_province'],
                                                    ', '
                                                )
                                            ); ?>"
                                    readonly>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="grade_section">
                <h3>Student Grades</h3>

                <?php
                $current_sy = null;

                if (!empty($grades)):
                    foreach ($grades as $row):

                        // START new School Year
                        if ($current_sy !== $row->SY_ID):

                            // Close previous table
                            if ($current_sy !== null):
                                echo "</tbody></table>";
                            endif;

                            $current_sy = $row->SY_ID;
                ?>

                            <h4 class="sy-title"></h4>

                            <table class="grades-table">
                                <thead>
                                    <tr>
                                        <th colspan="6" style>School Year: <?= htmlspecialchars($row->SY) ?></th>
                                    </tr>
                                    <tr>
                                        <th rowspan="2">Subject</th>
                                        <th colspan="5">Grades</th>
                                    </tr>
                                    <tr>
                                        <th style="text-align: center;">First</th>
                                        <th style="text-align: center;">Second</th>
                                        <th style="text-align: center;">Third</th>
                                        <th style="text-align: center;">Fourth</th>
                                        <th style="text-align: center;">General Avg.</th>
                                    </tr>
                                </thead>
                                <tbody>

                                <?php endif; ?>

                                <!-- SUBJECT ROW -->
                                <tr>
                                    <td><?= htmlspecialchars($row->subject_name) ?></td>
                                    <td><?= number_format($row->first_avg  ?? 0, 1) ?></td>
                                    <td><?= number_format($row->second_avg ?? 0, 1) ?></td>
                                    <td><?= number_format($row->third_avg  ?? 0, 1) ?></td>
                                    <td><?= number_format($row->fourth_avg ?? 0, 1) ?></td>
                                    <td>
                                        <?php
                                        $vals = array_filter([
                                            $row->first_avg,
                                            $row->second_avg,
                                            $row->third_avg,
                                            $row->fourth_avg
                                        ], fn($v) => $v !== null);

                                        echo !empty($vals)
                                            ? number_format(array_sum($vals) / count($vals), 1)
                                            : '-';
                                        ?>
                                    </td>
                                </tr>
                    <?php
                    endforeach;

                    // CLOSE last table
                    echo "<br></tbody></table><br>";
                else:
                    echo "<p>No grades found.</p>";
                endif;
                    ?>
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
                <?= $this->session->flashdata('success'); ?>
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