<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>eClassroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <script src="https://kit.fontawesome.com/75d764fe7a.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Admin/teacher_assignment.css">
    <script src="<?php echo base_url(); ?>assets/javascript/admin_js/teacher_assignment.js"></script>
</head>

<body>
    <div class="main">
        <div class="teacher-assignment-container">
            <h3>Teacher Assignment</h3>

            <!-- 🔹 Grade and Section Filter -->
            <form method="post" action="<?= site_url('Teachers_Assignment') ?>" class="filter-form">
                <label>Grade Level:</label>
                <select name="grade_level" onchange="this.form.submit()" required>
                    <option value="">-- Select Grade --</option>
                    <?php for ($grade = 1; $grade <= 6; $grade++): ?>
                        <option value="<?= $grade ?>" <?= isset($selected_grade) && $selected_grade == $grade ? 'selected' : '' ?>>
                            Grade <?= $grade ?>
                        </option>
                    <?php endfor; ?>
                </select>

                <label>Section:</label>
                <select name="section_name" onchange="this.form.submit()" <?= empty($sections) ? 'disabled' : '' ?> required>
                    <option value="">-- Select Section --</option>
                    <?php foreach ($sections as $section): ?>
                        <option value="<?= htmlspecialchars($section['section_ID']) ?>"
                            <?= isset($selected_section) && $selected_section == $section['section_ID'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($section['section_Name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="button" id="toggleScheduleBtn" onclick="toggleSchedule()" style="margin-left: 10px;">
                    📅 View Schedule
                </button>
            </form>

            <!-- ✅ Schedule Display Section -->
            <?php if (!empty($selected_grade) && !empty($selected_section)): ?>
                <div class="schedule-container" id="scheduleContainer" style="margin-top: 30px; display: none;">
                    <h3>Existing Schedule</h3>

                    <?php if (!empty($schedule)): ?>
                        <table class="schedule-table">
                            <tr>
                                <th>Subject</th>
                                <th>Teacher</th>
                                <th>Time</th>
                                <th>Day</th>
                                <th></th>
                            </tr>
                            <?php foreach ($schedule as $sched): ?>
                                <?php
                                // Build the full teacher name once for reuse
                                $teacher_fullname = trim(
                                    $sched['fname'] . ' ' .
                                        (!empty($sched['mname']) ? strtoupper(substr($sched['mname'], 0, 1)) . '. ' : '') .
                                        $sched['lname'] . ' ' .
                                        $sched['suffix']
                                );
                                ?>
                                <tr
                                    data-sched-id="<?= $sched['sched_ID']; ?>"
                                    data-grade-level="<?= $sched['grade_level']; ?>"
                                    data-subject-id="<?= htmlspecialchars($sched['subject_ID'], ENT_QUOTES); ?>"
                                    data-subject-name="<?= htmlspecialchars($sched['subject_Name'], ENT_QUOTES); ?>"
                                    data-teacher-id="<?= $sched['teacher_ID']; ?>"
                                    data-teacher-name="<?= htmlspecialchars($teacher_fullname, ENT_QUOTES); ?>"
                                    data-time-start="<?= date('H:i', strtotime($sched['time_start'])); ?>"
                                    data-time-end="<?= date('H:i', strtotime($sched['time_end'])); ?>"
                                    data-department-id="<?= $sched['subject_department_id']; ?>"
                                    data-day="<?= htmlspecialchars($sched['day'], ENT_QUOTES); ?>">

                                    <td><?= htmlspecialchars($sched['subject_Name']); ?></td>
                                    <td><?= htmlspecialchars($teacher_fullname); ?></td>
                                    <td><?= date('h:i A', strtotime($sched['time_start'])) . ' - ' . date('h:i A', strtotime($sched['time_end'])); ?></td>
                                    <td><?= htmlspecialchars($sched['day']); ?></td>

                                    <td class="action-buttons">
                                        <!-- ✅ Edit Button -->
                                        <a href="javascript:void(0)"
                                            class="action-icon edit tooltip-container"
                                            onclick="openEditModal(this)">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                            <span class="tooltiptext">Edit</span>
                                        </a>

                                        <!-- ✅ Delete Button -->
                                        <a href="<?= site_url('Delete_Assignment/' . $sched['sched_ID']); ?>"
                                            class="action-icon delete tooltip-container"
                                            onclick="return confirm('Are you sure you want to delete this schedule?');">
                                            <i class="fa-solid fa-trash"></i>
                                            <span class="tooltiptext">Delete</span>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>


                        </table>
                    <?php else: ?>
                        <p style="color: #555; font-style: italic; margin-top: 10px;">
                            No schedule found for this section yet.
                        </p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- 🧾 Teacher Assignment Table (Shown by default) -->
            <?php if (!empty($selected_grade) && !empty($selected_section) && !empty($subjects)): ?>
                <div class="assignment-container">
                    <table id="assignmentTable">
                        <tr>
                            <th>Subject</th>
                            <th>Assigned Teacher</th>
                            <th>Time & Day</th>
                        </tr>

                        <?php foreach ($subjects as $subject): ?>
                            <tr class="assignment-row">
                                <form method="post" action="<?= site_url('Save_Teachers_Assignment') ?>">
                                    <input type="hidden" name="grade_level" value="<?= $selected_grade ?>">
                                    <input type="hidden" name="section_ID" value="<?= $selected_section ?>">
                                    <input type="hidden" name="subject_ID" value="<?= $subject['subject_ID'] ?>">
                                    <input type="hidden" name="department_ID" value="<?= $subject['Department_ID'] ?>">

                                    <td class="subject-cell"><?= htmlspecialchars($subject['subject_Name']) ?></td>
                                    <td class="teacher-cell">
                                        <select name="teacher_ID" required class="teacher-select">
                                            <option value="">Select Teacher</option>
                                            <?php
                                            $dept_id = $subject['Department_ID'];
                                            if (isset($teachers_by_dept[$dept_id])):
                                                foreach ($teachers_by_dept[$dept_id] as $teacher):
                                                    $fullname = htmlspecialchars(
                                                        $teacher['fname'] .
                                                            (!empty($teacher['mname']) ? ' ' . strtoupper(substr($teacher['mname'], 0, 1)) . '.' : '') .
                                                            ' ' . $teacher['lname'] .
                                                            (!empty($teacher['suffix']) ? ' ' . $teacher['suffix'] : '')
                                                    );
                                            ?>
                                                    <option value="<?= $teacher['teacher_id'] ?>"><?= $fullname ?></option>
                                            <?php
                                                endforeach;
                                            endif;
                                            ?>
                                        </select>
                                    </td>

                                    <td class="schedule-cell">
                                        <div class="schedule-inputs">
                                            <input type="time" name="time_start" required>
                                            <span>-</span>
                                            <input type="time" name="time_end" required>

                                            <select name="day[]" multiple size="6" required class="day-select">
                                                <option value="Monday">Monday</option>
                                                <option value="Tuesday">Tuesday</option>
                                                <option value="Wednesday">Wednesday</option>
                                                <option value="Thursday">Thursday</option>
                                                <option value="Friday">Friday</option>
                                            </select>

                                            <button type="submit" class="assign-btn">✓</button>
                                        </div>
                                    </td>
                                </form>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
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

        <!-- Edit Modal -->
        <!-- 🧾 Edit Schedule Modal -->
        <!-- Edit Schedule Modal -->
        <div id="editModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeEditModal()">&times;</span>
                <h3>Edit Schedule</h3>

                <form id="editForm" action="<?= site_url('Update_Assignment'); ?>" method="post" class="edit-form">
                    <!-- Hidden IDs -->
                    <input type="hidden" name="sched_ID" id="sched_ID">
                    <input type="hidden" name="grade_level" id="grade_level">

                    <!-- Subject Dropdown -->
                    <div class="form-group">
                        <label for="subject_Name">Subject:</label>
                        <select name="subject_ID" id="subject_Name" required>
                            <option value="">-- Select Subject --</option>
                            <?php foreach ($subjects_by_grade as $grade => $subjects): ?>
                                <?php foreach ($subjects as $subject): ?>
                                    <option
                                        value="<?= htmlspecialchars($subject['subject_ID']); ?>"
                                        data-grade="<?= $grade ?>"
                                        data-dept="<?= htmlspecialchars($subject['Department_ID']); ?>">
                                        <?= htmlspecialchars($subject['subject_Name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Teacher Dropdown (populated dynamically via JS) -->
                    <div class="form-group">
                        <label for="teacher_Name">Teacher:</label>
                        <select name="teacher_Name" id="teacher_Name" required>
                            <option value="">-- Select Teacher --</option>
                            <!-- Options will be populated dynamically by JS based on department -->
                        </select>
                    </div>

                    <!-- Time Start & End -->
                    <div class="form-group time-group">
                        <div>
                            <label for="time_start">Time Start:</label>
                            <input type="time" name="time_start" id="time_start" required>
                        </div>
                        <div>
                            <label for="time_end">Time End:</label>
                            <input type="time" name="time_end" id="time_end" required>
                        </div>
                    </div>

                    <!-- Day Multi-Select -->
                    <div class="form-group">
                        <label for="day">Day:</label>
                        <select name="day[]" id="day" multiple required size="7">
                            <option value="Monday">Monday</option>
                            <option value="Tuesday">Tuesday</option>
                            <option value="Wednesday">Wednesday</option>
                            <option value="Thursday">Thursday</option>
                            <option value="Friday">Friday</option>
                        </select>
                        <small style="display:block; color:#777; font-size:12px;">
                            (Hold <b>Ctrl</b> or <b>Cmd</b> to select multiple days)
                        </small>
                    </div>

                    <!-- Save Button -->
                    <div class="form-group">
                        <button type="submit" class="btn-save">💾 Save Changes</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Pass PHP array of teachers by department to JS -->
        <script>
            const teachersByDept = <?= json_encode($teachers_by_dept); ?>;
        </script>

    </div>
</body>

</html>