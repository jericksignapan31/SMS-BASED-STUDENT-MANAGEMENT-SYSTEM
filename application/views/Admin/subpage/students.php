<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>eClassroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <script src="https://kit.fontawesome.com/75d764fe7a.js" crossorigin="anonymous"></script>
    <script src="<?php echo base_url(); ?>assets/javascript/admin_js/update_student.js"></script>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Admin/student.css">
</head>

<body>
    <div class="main">
        <div class="group_header">
            <h3>Student List</h3>
            <div class="cols">
                <div class="search-container">
                    <form action="<?= base_url('Search_Student') ?>" method="get">
                        <input type="text" name="query" placeholder="Search student..." required>
                        <button type="submit"><i class="fa fa-search"></i></button>
                    </form>
                </div>
            </div>
        </div>

        <div class="group_table_list">
            <div class="count">
                <div class="count_devider">
                    <span class="count0">School Year: <span id="sy"><?= $sy_data['SY'] ?></span></span>
                </div>
                <div class="count_devider">
                    <span class="count1">Number of recorded students: <span id="studentCount"></span></span>
                    <span class="count2">Enrolled: <span id="enrolledCount"></span></span>
                    <span class="count3">Not Enrolled: <span id="notEnrolledCount"></span></span>
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th></th>
                        <th>Student ID/LRN</th>
                        <th>Name</th>
                        <th>Section</th>
                        <th>Grade Level</th>
                        <th>Gender</th>
                        <th>Email</th>
                        <th>Contact #</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td>
                                <a href="<?php echo base_url('Student_Info/' . $student['entity_ID']) ?>" class="action-icon open tooltip-container">
                                    <i class="fa-regular fa-clipboard"></i>
                                    <span class="tooltiptext">Record</span>
                                </a>
                                <a href="<?php echo isset($student['grade_lvl']) && $student['grade_lvl'] !== null ? site_url('Edit_student/' . $student['entity_ID']) : 'javascript:void(0);'; ?>"
                                    class="action-icon edit tooltip-container <?php echo (isset($student['grade_lvl']) && $student['grade_lvl'] !== null) ? '' : 'disabled'; ?>"
                                    <?php echo (isset($student['grade_lvl']) && $student['grade_lvl'] !== null) ? '' : 'style="pointer-events: none; opacity: 0.5;"'; ?>>
                                    <i class="fa-solid fa-pen-to-square"></i>
                                    <span class="tooltiptext">Edit</span>
                                </a>
                            </td>
                            <td><?php echo $student['Student_ID']; ?></td>
                            <td>
                                <?php echo $student['fname']; ?>
                                <?php if (!empty($student['mname'])): ?>
                                    <?php echo ' ' . $student['mname'] . '.'; ?>
                                <?php endif; ?>
                                <?php echo ' ' . $student['lname']; ?>
                                <?php if (!empty($student['suffix'])): ?>
                                    <?php echo ' ' . $student['suffix'] . '.'; ?>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $student['section_Name']; ?></td>
                            <td style="<?php echo (isset($student['grade_lvl']) && $student['grade_lvl'] !== null) ? '' : 'color: red;'; ?>">
                                <?php echo isset($student['grade_lvl']) && $student['grade_lvl'] !== null ? $student['grade_lvl'] : 'Not enrolled for this school year'; ?>
                            </td>
                            <td><?php echo $student['gender']; ?></td>
                            <td><?php echo $student['email']; ?></td>
                            <td><?php echo $student['parent_gardian_contact_no']; ?></td>

                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const rows = document.querySelectorAll(".group_table_list table tbody tr");
                    let total = 0;
                    let enrolled = 0;
                    let notEnrolled = 0;

                    rows.forEach(row => {
                        total++;
                        const gradeCell = row.cells[4]; // Grade Level is the 4th column (index 3)
                        if (gradeCell.textContent.trim() === "Not enrolled for this school year") {
                            notEnrolled++;
                        } else {
                            enrolled++;
                        }
                    });

                    document.getElementById("studentCount").textContent = total;
                    document.getElementById("enrolledCount").textContent = enrolled;
                    document.getElementById("notEnrolledCount").textContent = notEnrolled;
                });
            </script>
        </div>


        <?php if (!empty($toEditStudent)): ?>
            <div class="group_update_student_container">
                <div class="contain">
                    <div class="group_update_container">
                        <h4>Student Information</h4>
                        <form action="<?= base_url('Update_Student/' . $toEditStudent['student_entity_ID'] . '/' . $toEditStudent['parent_entity_ID']) ?>" method="post">
                            <div class="form-group-1">
                                <div id="form-control">
                                    <label for="student_id">Student ID/LRN:</label>
                                    <input type="text" id="student_id" name="student_id" required value="<?= $toEditStudent['Student_ID'] ?>">
                                </div>
                            </div>

                            <div class="form-group-2">
                                <div id="form-control-1">
                                    <label for="fname">First Name:</label>
                                    <input type="text" id="fname" name="fname" required value="<?= $toEditStudent['fname'] ?>">
                                </div>
                                <div id="form-control-2">
                                    <label for="lname">Last Name:</label>
                                    <input type="text" id="lname" name="lname" required value="<?= $toEditStudent['lname'] ?>">
                                </div>
                                <div id="form-control-3">
                                    <label for="mname">M.I:</label>
                                    <input type="text" id="mname" name="mname" maxlength="1" value="<?= $toEditStudent['mname'] ?>">
                                </div>
                                <div id="form-control-4">
                                    <label for="suffix">Suffix:</label>
                                    <select id="suffix" name="suffix">
                                        <option value="" disabled <?= empty($toEditStudent['suffix']) ? 'selected' : '' ?>>Select suffix</option>
                                        <option value="Jr" <?= ($toEditStudent['suffix'] == 'Jr') ? 'selected' : '' ?>>Jr.</option>
                                        <option value="Sr" <?= ($toEditStudent['suffix'] == 'Sr') ? 'selected' : '' ?>>Sr.</option>
                                        <option value="I" <?= ($toEditStudent['suffix'] == 'I') ? 'selected' : '' ?>>I</option>
                                        <option value="II" <?= ($toEditStudent['suffix'] == 'II') ? 'selected' : '' ?>>II</option>
                                        <option value="III" <?= ($toEditStudent['suffix'] == 'III') ? 'selected' : '' ?>>III</option>
                                        <option value="IV" <?= ($toEditStudent['suffix'] == 'IV') ? 'selected' : '' ?>>IV</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group-3">
                                <div id="form-control">
                                    <label for="gender">Gender:</label>
                                    <div id="gender-options">
                                        <label><input type="radio" id="gender" name="gender" value="Male" <?= $toEditStudent['gender'] == 'Male' ? 'checked' : '' ?>> Male</label>
                                        <label><input type="radio" name="gender" value="Famale" <?= $toEditStudent['gender'] == 'Female' ? 'checked' : '' ?>> Female</label>
                                    </div>
                                </div>
                                <div id="form-control-1">
                                    <label for="birthdate">Birthdate:</label>
                                    <input type="date" id="birthdate" name="birthdate" required value="<?= date('Y-m-d', strtotime($toEditStudent['birthdate'])) ?>">
                                </div>
                            </div>

                            <div class="form-group-4">
                                <label>Student Address:</label>
                                <div class="form-group-4-address-container">
                                    <div id="form-control-1">
                                        <select id="province" name="province" required>
                                            <option value="">Select Province</option>
                                        </select>
                                        <input type="hidden" id="province_name" name="province_name">
                                    </div>

                                    <div id="form-control-2">
                                        <select id="city" name="city" required>
                                            <option value="">Select City/Municipality</option>
                                        </select>
                                        <input type="hidden" id="city_name" name="city_name">
                                    </div>

                                    <div id="form-control-3">
                                        <select id="barangay" name="barangay" required>
                                            <option value="">Select Barangay</option>
                                        </select>
                                        <input type="hidden" id="barangay_name" name="barangay_name">
                                    </div>
                                </div>

                                <div id="form-control-4">
                                    <input type="text" name="street" placeholder="House No. Street Name" value="<?= htmlspecialchars($toEditStudent['address_street']) ?>">
                                </div>

                                <!-- Hidden inputs to store selected values for JavaScript -->
                                <input type="hidden" id="selectedProvince" value="<?= htmlspecialchars($toEditStudent['address_province']) ?>">
                                <input type="hidden" id="selectedCity" value="<?= htmlspecialchars($toEditStudent['address_city']) ?>">
                                <input type="hidden" id="selectedBarangay" value="<?= htmlspecialchars($toEditStudent['address_barangay']) ?>">
                            </div>

                            <div class="form-group-5">
                                <div id="form-control-1">
                                    <label for="grade_lvl">Grade Level:</label>
                                    <select id="grade_lvl" name="grade_lvl" required>
                                        <option value="">Select Grade Level</option>
                                        <?php for ($i = 1; $i <= 6; $i++): ?>
                                            <option value="<?= $i ?>" <?= ($toEditStudent['grade_lvl'] == $i) ? 'selected' : '' ?>>
                                                Grade <?= $i ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div id="form-control-2">
                                    <label for="section">Section:</label>
                                    <select id="section" name="section" required>
                                        <option value="<?= $toEditStudent['section_ID']; ?>" data-grade="<?= $toEditStudent['grade_lvl']; ?>" selected>
                                            <?= htmlspecialchars($toEditStudent['section_Name']); ?> (Enrolled Section)
                                        </option>

                                        <?php if (!empty($sections)): ?>
                                            <?php foreach ($sections as $section): ?>
                                                <?php if ($section['section_ID'] != $toEditStudent['section_ID']): ?>
                                                    <option value="<?= $section['section_ID']; ?>" data-grade="<?= $section['grade_level']; ?>">
                                                        <?= htmlspecialchars($section['section_Name']); ?>
                                                    </option>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group-6">
                                <div class="form-group-6_sub_container">
                                    <div id="form-control-1">
                                        <label for="parent_gardian">Parent/Guardian Name:</label>
                                        <input type="text" id="parent_gardian" name="parent_gardian" required value="<?= $toEditStudent['parent_gardian_name'] ?>">
                                    </div>
                                </div>
                                <div class="form-group-6_sub_container">
                                    <div id="form-control-2">
                                        <label for="parent_gardian_contact_no">Contact Number:</label>
                                        <input type="tel" name="parent_gardian_contact_no" id="parent_gardian_contact_no"
                                            pattern="09[0-9]{9}" maxlength="11"
                                            placeholder="09XXXXXXXXX" required
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '')" value="<?= $toEditStudent['parent_gardian_contact_no'] ?>">
                                    </div>
                                    <div id="form-control-3">
                                        <label for="parent_gardian_contact_email">Parent/Guardian Email:</label>
                                        <input type="email" id="parent_gardian_contact_email" name="parent_gardian_contact_email" placeholder="name@example.com" required value="<?= $toEditStudent['parent_gardian_contact_email'] ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group-7">
                                <label>Parent/Guardian Address:</label>
                                <div class="form-group-7-address-container">
                                    <div id="form-control-1">
                                        <select id="parent_province" name="parent_province" required>
                                            <option value="">Select Province</option>
                                        </select>
                                        <input type="hidden" id="parent_province_name" name="parent_province_name">
                                    </div>

                                    <div id="form-control-2">
                                        <select id="parent_city" name="parent_city" required>
                                            <option value="">Select City/Municipality</option>
                                        </select>
                                        <input type="hidden" id="parent_city_name" name="parent_city_name">
                                    </div>

                                    <div id="form-control-3">
                                        <select id="parent_barangay" name="parent_barangay" required>
                                            <option value="">Select Barangay</option>
                                        </select>
                                        <input type="hidden" id="parent_barangay_name" name="parent_barangay_name">
                                    </div>
                                </div>

                                <div id="form-control-4">
                                    <input type="text" name="parent_street" placeholder="House No. Street Name" value="<?= htmlspecialchars($toEditStudent['parent_gardian_contact_address_street']) ?>">
                                </div>

                                <input type="hidden" id="selectedParentProvince" value="<?= $toEditStudent['parent_gardian_contact_address_province'] ?>">
                                <input type="hidden" id="selectedParentCity" value="<?= $toEditStudent['parent_gardian_contact_address_city'] ?>">
                                <input type="hidden" id="selectedParentBarangay" value="<?= $toEditStudent['parent_gardian_contact_address_barangay'] ?>">

                            </div>

                            <div class="function_btn">
                                <button type="submit" class="save">Save Changes</button>
                                <button type="button" class="cancel" onclick="window.location.href='<?= base_url('Student_list') ?>'">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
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

    <script src="<?php echo base_url(); ?>assets/javascript/admin_js/section_filter_for_student_update.js"></script>
</body>

</html>