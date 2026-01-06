<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>eClassroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <script src="https://kit.fontawesome.com/75d764fe7a.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Admin/section_dashboard.css">
</head>

<body>
    <div class="main">
        <div class="group_header">
            <h3>
                Section Dashboard -
                <span style="font-size: 0.8em; color: #888;">
                    <?= isset($section['section_Name'])
                        ? htmlspecialchars($section['section_Name'], ENT_QUOTES, 'UTF-8')
                        : 'Unknown Section'; ?>
                </span>
            </h3>
        </div>

        <div class="group_body">
            <?php if (!empty($subject)): ?>
                <?php foreach ($subject as $sub): ?>
                    <div class="subject_container">


                        <div class="subject_container_header">
                            <h5><?= htmlspecialchars($sub['subject_Name'], ENT_QUOTES, 'UTF-8'); ?></h5>
                        </div>

                        <div class="subject_container_body">
                           <img src="<?php echo base_url(); ?>assets/resource/img_code.jpg" alt="" srcset="">
                        </div>

                        <div class="subject_container_footer">
                            <h5>
                                Teacher:
                                <?php
                                $teacher_name = trim(
                                    ($sub['fname'] ?? '') . ' ' .
                                        ($sub['mname'] ?? '') . ' ' .
                                        ($sub['lname'] ?? '')
                                );

                                // Append suffix only if not empty
                                if (!empty($sub['suffix'])) {
                                    $teacher_name .= ' ' . $sub['suffix'];
                                }

                                echo htmlspecialchars($teacher_name !== '' ? $teacher_name : 'To Be Assigned', ENT_QUOTES, 'UTF-8');
                                ?>
                            </h5>
                            <p>
                                Schedule:<br>
                                <?php
                                if (!empty($sub['schedule_details'])) {
                                    echo nl2br(htmlspecialchars($sub['schedule_details'], ENT_QUOTES, 'UTF-8'));
                                } else {
                                    echo 'To Be Announced';
                                }
                                ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No subjects found for this grade.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>