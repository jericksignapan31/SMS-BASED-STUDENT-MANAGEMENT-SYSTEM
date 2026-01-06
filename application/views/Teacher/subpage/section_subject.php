<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>eClassroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <script src="https://kit.fontawesome.com/75d764fe7a.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Teacher/section_subject.css">
    <script src="<?= base_url(); ?>assets/javascript/teacher_js/section_subject.js"></script>
</head>

<body>
    <div class="main">
        <div class="header">
            <h1><?= htmlspecialchars($subject['subject_Name'] ?? 'Unknown Subject', ENT_QUOTES, 'UTF-8'); ?></h1>
            <p><?= htmlspecialchars($section['section_Name'] ?? 'Unknown Section', ENT_QUOTES, 'UTF-8'); ?></p>
        </div>

        <div class="body">
            <div class="body-header">
                <button type="button"
                    class="tab-btn"
                    onclick="window.location.href='<?= base_url('Teacher_dashboard'); ?>'">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>
                <button class="tab-btn">Students</button>
                <button class="tab-btn">Attendance</button>
                <button class="tab-btn">Records</button>
            </div>

            <div class="body-content_Students">
                <div class="content_Students">

                    <!-- Teachers Section -->
                    <div class="teacher-section">
                        <div class="section-header">
                            <h2>Teacher</h2>
                        </div>

                        <div class="teacher-list">
                            <?php if (!empty($teachers)): ?>
                                <?php foreach ($teachers as $teacher): ?>
                                    <div class="teacher-item">
                                        <img src="<?= base_url('assets/resource/' . (!empty($teacher['profile']) ? $teacher['profile'] : 'default-profile.png')); ?>"
                                            alt="Teacher"
                                            class="avatar">
                                        <span class="teacher-name">
                                            <?= htmlspecialchars(
                                                $teacher['fname'] . ' ' .
                                                    ($teacher['mname'] ? substr($teacher['mname'], 0, 1) . '. ' : '') .
                                                    $teacher['lname'] .
                                                    ($teacher['suffix'] ? ' ' . $teacher['suffix'] : '')
                                            ); ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="no-teacher">No teacher assigned yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <hr>

                    <div class="student-section">
                        <div class="section-header">
                            <h2>Students</h2>
                        </div>

                        <div class="student-table-header">
                            <input type="checkbox" id="selectAll">
                            <div class="dropdown-student-action">
                                <button class="action-btn">Actions ▾</button>
                                <div class="dropdown-menu-student">
                                    <a href="#" class="dropdown-item"><i class="fa-solid fa-envelope"></i> Message parents</a>
                                </div>
                            </div>
                            <button class="sort-btn"><i class="fa-solid fa-arrow-down-a-z"></i></button>
                        </div>

                        <div class="student-list">
                            <?php if (!empty($students)): ?>
                                <?php
                                // Sort by lname ascending by default
                                usort($students, function ($a, $b) {
                                    return strcasecmp($a['lname'], $b['lname']);
                                });
                                ?>
                                <?php foreach ($students as $student): ?>
                                    <div class="student-item" data-lname="<?= htmlspecialchars(strtolower($student['lname'])) ?>"
                                        data-parent-name="<?= htmlspecialchars($student['parent_gardian_name']) ?>"
                                        data-student-name="<?= htmlspecialchars(
                                                                $student['fname'] . ' ' .
                                                                    ($student['mname'] ? substr($student['mname'], 0, 1) . '. ' : '') .
                                                                    $student['lname'] .
                                                                    ($student['suffix'] ? ', ' . $student['suffix'] : '')
                                                            ); ?>"
                                        data-parent-mobile="<?= htmlspecialchars($student['parent_gardian_contact_no']) ?>">

                                        <input type="checkbox" class="student-checkbox">
                                        <img src="<?= base_url('assets/resource/' . (!empty($student['profile']) ? $student['profile'] : 'default-profile.png')); ?>"
                                            alt="Student" class="avatar">
                                        <span class="student-name">
                                            <?= htmlspecialchars(
                                                $student['fname'] . ' ' .
                                                    ($student['mname'] ? substr($student['mname'], 0, 1) . '. ' : '') .
                                                    $student['lname'] .
                                                    ($student['suffix'] ? ', ' . $student['suffix'] : '')
                                            ); ?>
                                        </span>

                                        <!-- More button and its menu -->
                                        <div class="more-container">
                                            <button class="more-btn" data-student="<?= htmlspecialchars($student['fname'] . ' ' . $student['lname']) ?>">
                                                <i class="fa-solid fa-ellipsis-vertical"></i>
                                            </button>
                                            <div class="student-menu hidden">
                                                <ul>
                                                    <li class="email-btn">
                                                        <i class="fa-solid fa-envelope"></i> Message Parent
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="no-students">No students enrolled in this section.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="text_message_container">
                        <div class="text_message_content">
                            <div class="text_message_content_header">
                                <h5><i class="fa-solid fa-message"></i> Messaging</h5>
                                <ul>
                                    <li class="email-btn-close">
                                        <i class="fa-solid fa-xmark"></i>
                                    </li>
                                </ul>
                            </div>

                            <div class="text_message_content_body">
                                <form action="" method="post">
                                    <div class="message_header">
                                        <p class="recipient-label">Recipient:</p>

                                        <div class="message_header_container">
                                            <div class="input-group">
                                                <input type="text" class="parent_name" name="parent_name" placeholder="Parent Name" readonly>
                                                <label>Parent Name</label>
                                            </div>

                                            <div class="input-group">
                                                <input type="text" class="student" name="student" placeholder="Student Name" readonly>
                                                <label>Student Name</label>
                                            </div>

                                            <div class="input-group">
                                                <input type="text" class="parent_mobile" name="parent_mobile" placeholder="Parent Mobile" readonly>
                                                <label>Parent Mobile</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="message_body">
                                        <textarea name="" id=""></textarea>
                                        <div class="button_send">
                                            <input type="submit" value="Send" class="submit">
                                        </div>
                                    </div>
                                </form>

                                <script>
                                    document.querySelector('.submit').addEventListener('click', function(e) {
                                        e.preventDefault(); // stop form submit

                                        const btn = this;

                                        btn.value = 'Sending...';
                                        btn.disabled = true;

                                        setTimeout(() => {
                                            btn.value = 'Send';
                                            btn.disabled = false;

                                            alert('✅ Message sent');
                                        }, 1000);
                                    });
                                </script>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="body-content_Attendance">
                <div class="attendance-container">
                    <!-- HEADER -->
                    <div class="attendance-header">
                        <h3>Attendance</h3>

                        <div class="attendance-actions">
                            <button id="markAllPresent">Mark All Present</button>
                            <button class="save-btn" id="saveAttendance">Save Attendance</button>
                        </div>
                    </div>

                    <!-- TABLE -->
                    <table class="attendance-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student Name</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($students)): ?>
                                <?php $i = 1;
                                foreach ($students as $row): ?>

                                    <?php
                                    $fullname = trim(
                                        ($row['fname'] ?? '') . ' ' .
                                            ($row['mname'] ?? '') . ' ' .
                                            ($row['lname'] ?? '') . ' ' .
                                            ($row['suffix'] ?? '')
                                    );
                                    ?>

                                    <tr class="attendance-row"
                                        data-student="<?= $row['entity_ID']; ?>">

                                        <td><?= $i++; ?></td>

                                        <td><?= htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8'); ?></td>

                                        <td>
                                            <select class="status">
                                                <option value="Present">Present</option>
                                                <option value="Absent">Absent</option>
                                                <option value="Late">Late</option>
                                                <option value="Excused">Excused</option>
                                            </select>
                                        </td>
                                        <!-- REQUIRED HIDDEN DATA -->
                                        <input type="hidden" class="section_ID" value="<?= htmlspecialchars($section['section_ID'] ?? 'Unknown Section', ENT_QUOTES, 'UTF-8'); ?>">
                                        <input type="hidden" class="subject_ID" value="<?= $subject_ID; ?>">
                                        <input type="hidden" class="teacher_ID" value="<?= $teacher_ID; ?>">

                                    </tr>

                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5">No students found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <script>
                        const BASE_URL = "<?= base_url(); ?>";
                        const SAVE_ATTENDANCE_URL = "<?= base_url('index.php/Teacher/Post/saveAttendance'); ?>";
                        const ATTENDANCE_DATE = "<?= date('Y-m-d'); ?>";

                        let CSRF_NAME = "<?= $this->security->get_csrf_token_name(); ?>";
                        let CSRF_HASH = "<?= $this->security->get_csrf_hash(); ?>";
                    </script>

                    <script src="<?= base_url(); ?>assets/javascript/teacher_js/attendance.js"></script>
                </div>

                <div class="attendance-container-view" data-section="<?= $section_ID; ?>" data-subject="<?= $subject_ID; ?>">
                    <h3>Attendance Summary</h3>
                    <table class="attendance-table">
                        <thead>
                            <tr>
                                <th rowspan="2">#</th>
                                <th colspan="1" rowspan="2">Name</th>
                                <th colspan="<?= count($attendance_dates); ?>">Attendance</th>
                            </tr>
                            <tr>
                                <?php foreach ($attendance_dates as $d): ?>
                                    <th><?= date('j-M', strtotime($d)); ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($students)): ?>
                                <?php $i = 1;
                                foreach ($students as $s): ?>
                                    <tr>
                                        <td><?= $i++; ?></td>
                                        <td>
                                            <?= htmlspecialchars(
                                                trim(
                                                    $s['fname'] . ' ' .
                                                        (!empty($s['mname']) ? substr($s['mname'], 0, 1) . '. ' : '') .
                                                        $s['lname']
                                                )
                                            ); ?>
                                        </td>

                                        <?php foreach ($attendance_dates as $d): ?>
                                            <?php
                                            $status = $attendance_map[$s['entity_ID']][$d] ?? null;
                                            ?>
                                            <td class="<?= strtolower($status ?? ''); ?>">
                                                <?= $status ?? '—'; ?>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="<?= 3 + count($attendance_dates); ?>">
                                        No attendance data found.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="body-content_Records">
                <div class="grades_container">
                    <?php if ($has_class_record && !empty($grades_map)): ?>
                        <table class="grade_table">
                            <thead>
                                <tr>
                                    <th rowspan="2">#</th>
                                    <th rowspan="2">Student ID</th>
                                    <th rowspan="2">Name</th>
                                    <th colspan="4" style="text-align: center;">Grades</th>
                                    <th rowspan="2"></th>
                                </tr>
                                <tr>
                                    <th style="text-align: center;">First</th>
                                    <th style="text-align: center;">Second</th>
                                    <th style="text-align: center;">Third</th>
                                    <th style="text-align: center;">Fourth</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php $i = 1; ?>
                                <?php foreach ($grades_map as $row): ?>
                                    <tr>
                                        <td><?= $i++; ?></td>
                                        <td>
                                            <?= htmlspecialchars(
                                                trim(
                                                    $row['info']['Student_ID']
                                                ),
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars(
                                                trim(
                                                    $row['info']['fname'] . ' ' .
                                                        (!empty($row['info']['mname'])
                                                            ? substr($row['info']['mname'], 0, 1) . '. '
                                                            : '') .
                                                        $row['info']['lname']
                                                ),
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>
                                        </td>
                                        <td style="text-align: center;"><?= $row['First']  ?? '—'; ?></td>
                                        <td style="text-align: center;"><?= $row['Second'] ?? '—'; ?></td>
                                        <td style="text-align: center;"><?= $row['Third']  ?? '—'; ?></td>
                                        <td style="text-align: center;"><?= $row['Fourth'] ?? '—'; ?></td>
                                        <td style="display:flex; justify-content:center;">
                                            <button
                                                type="button"
                                                class="select-student-btn"

                                                data-record-id="<?= htmlspecialchars($row['info']['grade_id'], ENT_QUOTES, 'UTF-8'); ?>"
                                                data-student-id="<?= htmlspecialchars($row['info']['Student_ID'], ENT_QUOTES, 'UTF-8'); ?>"
                                                data-student-name="<?= htmlspecialchars(
                                                                        trim(
                                                                            $row['info']['fname'] . ' ' .
                                                                                (!empty($row['info']['mname'])
                                                                                    ? substr($row['info']['mname'], 0, 1) . '. '
                                                                                    : ''
                                                                                ) .
                                                                                $row['info']['lname']
                                                                        ),
                                                                        ENT_QUOTES,
                                                                        'UTF-8'
                                                                    ); ?>"

                                                data-first="<?= htmlspecialchars($row['First']  ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                data-second="<?= htmlspecialchars($row['Second'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                data-third="<?= htmlspecialchars($row['Third']  ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                data-fourth="<?= htmlspecialchars($row['Fourth'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                Select
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                    <?php else: ?>
                        <div class="create_class_record_container">
                            <div class="create_class_record">
                                <p>
                                    You have no class record for this subject in section
                                    <?= htmlspecialchars($section['section_Name'] ?? 'Unknown Section', ENT_QUOTES, 'UTF-8'); ?>.
                                </p>
                                <p>Create?</p>

                                <div class="create">
                                    <a href="<?= site_url('create_classrecord/' . $section_ID . '/' . $subject_ID) ?>">
                                        Create
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="grades_input_container">
                    <div class="grade_input_header">
                        <h2>Student grade input</h2>
                        <br>
                        <hr>
                    </div>

                    <div class="grade_input_body">
                        <div class="grade_input_body_group">
                            <div class="grade_input_body_culomn-1">
                                <p>Student ID:</p>
                                <p>Student name:</p>
                            </div>
                            <div class="grade_input_body_culomn-2">
                                <p id="display_student_id" style="font-weight:bold;"></p>
                                <p id="display_student_name" style="font-weight:bold;"></p>
                            </div>
                        </div>
                        <br>
                        <br>
                        <div class="grade_input_body_group">
                            <form action="<?= base_url('save_grades') ?>" method="post">
                                <div class="grade_holder_container">
                                    <input type="hidden" name="record_id" id="record_id">
                                    <div class="grade_holder">
                                        <label for="first">First</label>
                                        <input type="text" name="first">
                                    </div>
                                    <div class="grade_holder">
                                        <label for="second">Second</label>
                                        <input type="text" name="second">
                                    </div>
                                    <div class="grade_holder">
                                        <label for="third">Third</label>
                                        <input type="text" name="third">
                                    </div>
                                    <div class="grade_holder">
                                        <label for="fourth">Fourth</label>
                                        <input type="text" name="fourth">
                                    </div>
                                </div>
                                <br>
                                <div class="grade_holder_container">
                                    <input type="submit" value="Submit">
                                </div>
                            </form>
                        </div>
                    </div>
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