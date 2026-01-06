<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>eClassroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <script src="https://kit.fontawesome.com/75d764fe7a.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Admin/sections_list.css">
</head>

<body>
    <div class="main">
        <div class="group_header">
            <h3>Section List</h3>
            <div class="cols">
                <div class="search-container">
                    <form action="<?= base_url('Search_Section') ?>" method="get">
                        <input type="text" name="query" placeholder="Search section..." required>
                        <button type="submit"><i class="fa fa-search"></i></button>
                    </form>
                </div>
            </div>
        </div>

        <div class="group_table_list">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Section</th>
                        <th>Grade Level</th>
                        <th>Students Enrolled</th>
                        <th>Function</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $count = 1;

                    // ✅ Build the lookup array once, before the loop
                    $enrollment_counts = [];
                    foreach ($count_of_student_per_section as $row) {
                        $enrollment_counts[$row['section_ID']] = $row['enrolled_count'];
                    }
                    ?>

                    <?php foreach ($sections as $section): ?>
                        <tr>
                            <td><?php echo $count++; ?></td>
                            <td><?php echo $section['section_Name']; ?></td>
                            <td><?php echo $section['grade_level']; ?></td>
                            <td>
                                <?php
                                $sid = $section['section_ID'];
                                echo isset($enrollment_counts[$sid]) ? $enrollment_counts[$sid] : 0;
                                ?>
                            </td>
                            <td>
                                <a href="<?php echo site_url('Section_Dashboard/' . $section['grade_level'] . '/' . $section['section_ID']); ?>" class="action-icon open">
                                    <i class="fa-solid fa-folder-open"></i>
                                </a>
                                <a href="#" class="action-icon edit"
                                    data-section-id="<?= $section['section_ID']; ?>"
                                    data-section-name="<?= $section['section_Name']; ?>"
                                    data-grade-level="<?= $section['grade_level']; ?>"
                                    data-enrolled-count="<?= isset($enrollment_counts[$section['section_ID']]) ? $enrollment_counts[$section['section_ID']] : 0; ?>">
                                    <i class="fa-solid fa-wrench"></i>
                                </a>
                                <a href="<?php echo site_url('Delete_Section/' . $section['section_ID']); ?>" class="action-icon delete"
                                    onclick="return confirm('Do you really want to delete the section <?php echo $section['section_Name']; ?>?');">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="group_update_section">
            <div class="group_update_section_container">
                <h2>
                    Update Section for SY: <?php echo $sy_data['SY']; ?>
                </h2>
                <form action="<?php echo base_url('update_Section'); ?>" method="post">
                    <input type="hidden" id="sectionID" name="section_ID">

                    <label for="section">Section</label>
                    <input type="text" id="section" name="section" required style="text-transform: capitalize;">

                    <label for="gLevel">Grade Level</label>
                    <select id="gLevel" name="gLevel" required>
                        <option value="" disabled>Select level</option>
                        <?php for ($i = 1; $i <= 6; $i++): ?>
                            <option value="<?= $i ?>"><?= $i ?></option>
                        <?php endfor; ?>
                    </select>

                    <div class="buttons">
                        <button type="submit" class="save-btn">Save Changes</button>
                        <button type="button" class="cancel-btn">Cancel</button>
                    </div>
                </form>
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

    <script src="<?php echo base_url(); ?>assets/javascript/admin_js/update_section.js"></script>
</body>

</html>