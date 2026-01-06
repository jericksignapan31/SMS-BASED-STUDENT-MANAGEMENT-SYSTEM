<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>eClassroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <script src="https://kit.fontawesome.com/75d764fe7a.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Parent/student_indormation.css">
    <script src="<?= base_url('assets/javascript/parent_js/student_tabs.js'); ?>"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <div class="main">
        <div class="header">
            <button type="button"
                class="tab-btn"
                onclick="window.location.href='<?= base_url('Parent_Student_list'); ?>'">
                <i class="fa-solid fa-arrow-left"></i>
            </button>
            <h2 class="page-title">Student Information</h2>
        </div>
        <div class="student_info">
            <?php if (!empty($student)) : ?>
                <div class="student-info-wrapper">
                    <!-- LEFT: PROFILE -->
                    <div class="profile-section">
                        <div class="profile-avatar">
                            <img src="<?= base_url(
                                            'assets/resource/' . (!empty($student['profile']) ? $student['profile'] : 'default-profile.png')
                                        ); ?>" alt="Student Profile">
                        </div>
                    </div>

                    <!-- RIGHT: DETAILS -->
                    <div class="details-section">

                        <!-- ROW 1 -->
                        <div class="form-row">
                            <div class="form-group small">
                                <label>Student ID/LRN</label>
                                <input type="text" value="<?= htmlspecialchars($student['Student_ID']) ?>" readonly>
                            </div>

                            <div class="form-group large">
                                <label>Student Name</label>
                                <input type="text"
                                    value="<?= htmlspecialchars(
                                                $student['fname'] . ' ' .
                                                    (!empty($student['mname']) ? substr($student['mname'], 0, 1) . '. ' : '') .
                                                    $student['lname'] .
                                                    (!empty($student['suffix']) ? ' ' . $student['suffix'] : '')
                                            ); ?>"
                                    readonly>
                            </div>

                            <div class="form-group small">
                                <label>Gender</label>
                                <input type="text" value="<?= htmlspecialchars($student['gender']) ?>" readonly>
                            </div>
                        </div>

                        <!-- ROW 2 -->
                        <div class="form-row">
                            <div class="form-group small">
                                <label>Birthdate</label>
                                <input type="text"
                                    value="<?= htmlspecialchars(
                                                !empty($student['birthdate'])
                                                    ? date('F d, Y', strtotime($student['birthdate']))
                                                    : 'N/A'
                                            ); ?>"
                                    readonly>
                            </div>

                            <div class="form-group large">
                                <label>Student Address</label>
                                <input type="text"
                                    value="<?= htmlspecialchars(
                                                trim(
                                                    ($student['address_street'] ?? '') . ', ' .
                                                        ($student['address_barangay'] ?? '') . ', ' .
                                                        ($student['address_city'] ?? '') . ', ' .
                                                        ($student['address_province'] ?? '')
                                                )
                                            ); ?>"
                                    readonly>
                            </div>

                            <div class="form-group small">
                                <label>Grade / Section</label>
                                <input type="text"
                                    value="<?= htmlspecialchars(
                                                ($student['grade_lvl'] ?? '') . ' - ' . ($student['section_Name'] ?? 'N/A')
                                            ); ?>"
                                    readonly>
                            </div>
                        </div>

                    </div>
                </div>
            <?php else : ?>
                <p>No student information found.</p>
            <?php endif; ?>
        </div>

        <div class="selection">
            <button class="active">Grades</button>
            <button>Attendance</button>
            <button>SPR</button>
        </div>

        <div class="grades_container">
            <?php if (!empty($grades)): ?>
                <h3>Grades for SY: <?= htmlspecialchars($grades[0]['school_year']); ?></h3>

                <table class="grade_table" border="1" cellpadding="8" cellspacing="0">
                    <thead>
                        <tr>
                            <th rowspan="2">#</th>
                            <th rowspan="2">Subject</th>
                            <th colspan="4" style="text-align: center;">Grades</th>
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
                        <?php foreach ($grades as $grade): ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= htmlspecialchars($grade['subject_name'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($grade['first_grading'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($grade['second_grading'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($grade['third_grading'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($grade['forth_grading'] ?? '-'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No grades available for this school year.</p>
            <?php endif; ?>
        </div>


        <div class="attendance_container">
            <div class="attendance_calculation">
                <?php if (!empty($attendance)): ?>
                    <h3>Attendance for SY: <?= htmlspecialchars($grades[0]['school_year']); ?></h3>

                    <table class="grade_table">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Present Days</th>
                                <th>Absent Days</th>
                                <th>Total Days</th>
                                <th>Attendance %</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attendance as $row):

                                $subject = is_array($row) ? $row['subject_name'] : $row->subject_name;
                                $present = is_array($row) ? $row['present_days'] : $row->present_days;
                                $absent  = is_array($row) ? $row['absent_days']  : $row->absent_days;

                                $total_days = $present + $absent;
                                $percentage = $total_days > 0
                                    ? round(($present / $total_days) * 100, 2)
                                    : 0;
                            ?>
                                <tr>
                                    <td><?= htmlspecialchars($subject) ?></td>
                                    <td><?= $present ?></td>
                                    <td><?= $absent ?></td>
                                    <td><?= $total_days ?></td>
                                    <td><?= $percentage ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No attendance records found.</p>
                <?php endif; ?>
            </div>

        </div>


        <div class="spr">
            <h3>Student Permanent Record (SPR)</h3>

            <?php if (!empty($SPR)): ?>

                <?php
                // GROUP BY SCHOOL YEAR
                $groupedSPR = [];
                foreach ($SPR as $row) {
                    $groupedSPR[$row->SY][] = $row;
                }
                ?>

                <?php foreach ($groupedSPR as $sy => $rows): ?>
                    <table class="grade_table" style="margin-bottom:30px;">
                        <thead>
                            <tr>
                                <th colspan="6">
                                    School Year: <?= htmlspecialchars($sy); ?>
                                </th>
                            </tr>
                            <tr>
                                <th rowspan="2">Subject</th>
                                <th colspan="5" style="text-align:center;">Grades</th>
                            </tr>
                            <tr>
                                <th>First</th>
                                <th>Second</th>
                                <th>Third</th>
                                <th>Fourth</th>
                                <th>General Avg.</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $row): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row->subject_name ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row->first_grading ?? '-'); ?></td>
                                    <td><?= htmlspecialchars($row->second_grading ?? '-'); ?></td>
                                    <td><?= htmlspecialchars($row->third_grading ?? '-'); ?></td>
                                    <td><?= htmlspecialchars($row->forth_grading ?? '-'); ?></td>
                                    <td>
                                        <?php
                                        $grades = array_filter([
                                            $row->first_grading,
                                            $row->second_grading,
                                            $row->third_grading,
                                            $row->forth_grading
                                        ], fn($g) => $g !== null);

                                        echo !empty($grades)
                                            ? number_format(array_sum($grades) / count($grades), 1)
                                            : '-';
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endforeach; ?>

            <?php else: ?>
                <p>No SPR records found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>