<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>eClassroom | Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <script src="https://kit.fontawesome.com/75d764fe7a.js" crossorigin="anonymous"></script>
    <script src="<?php echo base_url(); ?>assets/javascript/admin_js/dashboard-calendar.js"></script>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Admin/dashboard.css">
</head>

<body>
    <div class="main">
        <div class="group-name_tag">
            <div class="name-tag" style="background-image:url(<?php echo base_url('assets/resource/bng.png') ?>);">
                <div class="tag-content-1">
                    <?php foreach ($admin_data as $admin): ?>
                        <h2>Welcome back&nbsp; </h2>
                        <p><?php echo $admin['fname']; ?></p>
                    <?php endforeach; ?>
                </div>
                <div class="tag-content-2">
                    <p>This is your admin dashboard.</p>
                </div>
            </div>
        </div>

        <div class="group-main_content">
            <div class="group-main_content1">
                <div class="group-main_content1_header">
                    <h1>Dashboard</h1>
                    <h4>
                        SY: <?= $sy_data['SY']; ?>
                    </h4>
                </div>

                <div class="group-main_content1_body_section1">
                    <div class="section1_row-span">
                        <div class="icon-wrapper">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </div>

                        <div class="card-number"><?= $teacher_count ?></div>
                        <div class="card-label">Total Teachers</div>
                    </div>

                    <div class="section1_row-span">
                        <div class="icon-wrapper">
                            <i class="fa-solid fa-people-group"></i>
                        </div>

                        <div class="card-number"><?= $student_count ?></div>
                        <div class="card-label">Total Students</div>
                    </div>

                    <div class="section1_row-span grow">
                        <div class="grades_container">
                            <!-- First Grading -->
                            <div class="grades_block">
                                <div class="grades_numbers">
                                    <div class="grade_item">
                                        <div class="grade_value"><?= $grades_status->graded_first ?></div>
                                        <div class="grade_text">Graded</div>
                                    </div>
                                    <div class="grade_item">
                                        <div class="grade_value"><?= $grades_status->not_graded_first ?></div>
                                        <div class="grade_text">Not Graded</div>
                                    </div>
                                </div>
                                <div class="grading_label">First Grading</div>
                            </div>

                            <!-- Second Grading -->
                            <div class="grades_block">
                                <div class="grades_numbers">
                                    <div class="grade_item">
                                        <div class="grade_value"><?= $grades_status->graded_second ?></div>
                                        <div class="grade_text">Graded</div>
                                    </div>
                                    <div class="grade_item">
                                        <div class="grade_value"><?= $grades_status->not_graded_second ?></div>
                                        <div class="grade_text">Not Graded</div>
                                    </div>
                                </div>
                                <div class="grading_label">Second Grading</div>
                            </div>

                            <!-- Third Grading -->
                            <div class="grades_block">
                                <div class="grades_numbers">
                                    <div class="grade_item">
                                        <div class="grade_value"><?= $grades_status->graded_third ?></div>
                                        <div class="grade_text">Graded</div>
                                    </div>
                                    <div class="grade_item">
                                        <div class="grade_value"><?= $grades_status->not_graded_third ?></div>
                                        <div class="grade_text">Not Graded</div>
                                    </div>
                                </div>
                                <div class="grading_label">Third Grading</div>
                            </div>

                            <!-- Fourth Grading -->
                            <div class="grades_block">
                                <div class="grades_numbers">
                                    <div class="grade_item">
                                        <div class="grade_value"><?= $grades_status->graded_fourth ?></div>
                                        <div class="grade_text">Graded</div>
                                    </div>
                                    <div class="grade_item">
                                        <div class="grade_value"><?= $grades_status->not_graded_fourth  ?></div>
                                        <div class="grade_text">Not Graded</div>
                                    </div>
                                </div>
                                <div class="grading_label">Fourth Grading</div>
                            </div>

                        </div>

                        <div class="card-label grades_title">Grades</div>
                    </div>
                </div>
            </div>

            <div class="group-main_content2">
                <div class="calendar">
                    <div class="calendar-header">
                        <h5>School Calendar</h5>
                        <h6 id="monthYear"></h6>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Sun</th>
                                <th>Mon</th>
                                <th>Tue</th>
                                <th>Wed</th>
                                <th>Thu</th>
                                <th>Fri</th>
                                <th>Sat</th>
                            </tr>
                        </thead>
                        <tbody id="calendar-body">
                            <!-- Calendar days will be inserted here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="group-main_content">
            <div class="attendance-graph">
                <?php
                $months = [];
                $averages = [];

                foreach ($attendance_chart as $row) {
                    $months[] = date('M Y', strtotime($row->month . '-01'));
                    $averages[] = round($row->attendance_avg, 2);
                }
                ?>
                <div class="attendance-header">
                    <h4>Attendance Trend</h4>
                    <span class="attendance-sub">Monthly Average (%)</span>
                </div>

                <div class="attendance-canvas">
                    <canvas id="attendanceChart"></canvas>
                </div>
            </div>

            <div class="grades-graph">
                <h4 class="graph-title">Grade Average Distribution</h4>

                <div class="grades-canvas">
                    <canvas id="gradesPieChart"></canvas>
                </div>
            </div>
        </div>


        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const attendanceCanvas = document.getElementById('attendanceChart');
                if (!attendanceCanvas) return;

                const attendanceCtx = attendanceCanvas.getContext('2d');

                new Chart(attendanceCtx, {
                    type: 'line',
                    data: {
                        labels: <?= json_encode($months) ?>,
                        datasets: [{
                            label: 'Attendance Average (%)',
                            data: <?= json_encode($averages) ?>,
                            tension: 0.4,
                            fill: true,
                            borderWidth: 3,
                            borderColor: '#000000ff',
                            backgroundColor: 'rgba(0,0,0,0.08)',
                            pointBackgroundColor: '#000000ff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100,
                                ticks: {
                                    callback: value => value + '%',
                                    color: '#000'
                                },
                                grid: {
                                    color: 'rgba(0,0,0,0.2)'
                                }
                            },
                            x: {
                                ticks: {
                                    color: '#000'
                                },
                                grid: {
                                    display: false
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                labels: {
                                    color: '#000'
                                }
                            }
                        }
                    }
                });

            });
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const gradesCanvas = document.getElementById('gradesPieChart');
                if (!gradesCanvas) return;

                const gradesCtx = gradesCanvas.getContext('2d');

                new Chart(gradesCtx, {
                    type: 'pie',
                    data: {
                        labels: [
                            'First Grading',
                            'Second Grading',
                            'Third Grading',
                            'Fourth Grading'
                        ],
                        datasets: [{
                            data: [
                                <?= round($grading_avg->avg_first ?? 0, 2) ?>,
                                <?= round($grading_avg->avg_second ?? 0, 2) ?>,
                                <?= round($grading_avg->avg_third ?? 0, 2) ?>,
                                <?= round($grading_avg->avg_fourth ?? 0, 2) ?>
                            ],
                            backgroundColor: [
                                '#3b82f6',
                                '#22c55e',
                                '#f59e0b',
                                '#ef4444'
                            ],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false, // ✅ CRITICAL
                        plugins: {
                            legend: {
                                position: 'bottom'
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(tooltipItem) {
                                        return tooltipItem.label + ': ' +
                                            tooltipItem.parsed.toFixed(2);
                                    }
                                }
                            }
                        }
                    }
                });

            });
        </script>
    </div>
</body>

</html>