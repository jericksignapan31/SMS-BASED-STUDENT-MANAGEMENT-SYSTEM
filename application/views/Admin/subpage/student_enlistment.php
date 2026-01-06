<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>eClassroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <script src="https://kit.fontawesome.com/75d764fe7a.js" crossorigin="anonymous"></script>
    <script src="<?php echo base_url(); ?>assets/javascript/admin_js/add_student.js"></script>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Admin/student_enlistment.css">
</head>

<body>
    <div class="main">
        <div class="group_header">
            <h3>Student enlistment</h3>

        </div>

        <div class="group_add_student">
            <div class="group_add_student_container">
                <h4>Student Information</h4>

                <form
                    id="student-form"
                    action="<?= base_url('Add_Student/' . $sy_data['SY_ID']) ?>" method="post"
                    data-action-add="<?= base_url('Add_Student/' . $sy_data['SY_ID']) ?>"
                    data-action-enroll-old="<?= base_url('enroll_old_Student/' . $sy_data['SY_ID']) ?>">
                    <input type="hidden" name="is_existing" id="is_existing" value="0">
                    <input type="hidden" name="student_entity_id" id="student_entity_id" value="">

                    <div class="form-group-1">
                        <div id="form-control" class="input-with-status">
                            <label for="student_id">Student ID/LRN:</label>
                            <input type="text" id="student_id" name="student_id" required>
                            <!-- Status badge (hidden by default) -->
                            <span id="student_id_status" class="input-status" aria-live="polite"></span>
                        </div>
                    </div>

                    <div class="form-group-2">
                        <div id="form-control-1">
                            <label for="fname">First Name:</label>
                            <input type="text" id="fname" name="fname" required>
                        </div>
                        <div id="form-control-2">
                            <label for="lname">Last Name:</label>
                            <input type="text" id="lname" name="lname" required>
                        </div>
                        <div id="form-control-3">
                            <label for="mname">M.I:</label>
                            <input type="text" id="mname" name="mname" maxlength="1">
                        </div>
                        <div id="form-control-4">
                            <label for="suffix">Suffix:</label>
                            <select id="suffix" name="suffix">
                                <option value="" selected disabled>Select suffix</option>
                                <option value="Jr">Jr.</option>
                                <option value="Sr">Sr.</option>
                                <option value="I">I</option>
                                <option value="II">II</option>
                                <option value="III">III</option>
                                <option value="IV">IV</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group-3">
                        <div id="form-control">
                            <label for="gender-select">Gender:</label>
                            <div id="gender-options">
                                <label><input type="radio" id="gender-select" name="gender" value="Male"> Male</label>
                                <label><input type="radio" name="gender" value="Female"> Female</label>
                            </div>
                        </div>
                        <div id="form-control-1">
                            <label for="birthdate">Birthdate:</label>
                            <input type="date" id="birthdate" name="birthdate" required>
                        </div>
                    </div>

                    <div class="form-group-4">
                        <label for="province">Student Address:</label>
                        <div class="form-group-4-address-container">
                            <div id="form-control-1">
                                <select id="province" name="province" required>
                                    <option value="">Select Province</option>
                                </select>
                            </div>
                            <div id="form-control-2">
                                <select id="city" name="city" required>
                                    <option value="">Select City/Municipality</option>
                                </select>
                            </div>
                            <div id="form-control-3">
                                <select id="barangay" name="barangay" required>
                                    <option value="">Select Barangay</option>
                                </select>
                            </div>
                        </div>
                        <div id="form-control-4">
                            <input type="text" name="street" placeholder="House No. Street Name">
                        </div>

                        <input type="hidden" id="province_name" name="province_name">
                        <input type="hidden" id="city_name" name="city_name">
                        <input type="hidden" id="barangay_name" name="barangay_name">
                    </div>

                    <div class="form-group-5">
                        <div id="form-control-1">
                            <label for="grade_lvl">Grade Level:</label>
                            <select id="grade_lvl" name="grade_lvl" required>
                                <option value="">Select Grade Level</option>
                                <?php for ($i = 1; $i <= 6; $i++): ?>
                                    <option value="<?= $i ?>">Grade <?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div id="form-control-2">
                            <label for="section">Section:</label>
                            <select id="section" name="section" required>
                                <option value="">No section available for selected grade level</option>
                                <?php if (!empty($sections)): ?>
                                    <?php foreach ($sections as $section): ?>
                                        <option value="<?= $section['section_ID']; ?>" data-grade="<?= $section['grade_level']; ?>">
                                            <?= htmlspecialchars($section['section_Name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group-6">
                        <div class="form-group-6_sub_container">
                            <div id="form-control-1">
                                <label for="parent_gardian">Parent/Guardian Name:</label>
                                <input type="text" id="parent_gardian" name="parent_gardian" required>
                            </div>
                        </div>
                        <div class="form-group-6_sub_container">
                            <div id="form-control-2">
                                <label for="parent_gardian_contact_no">Contact Number:</label>
                                <input
                                    type="tel"
                                    name="parent_gardian_contact_no"
                                    id="parent_gardian_contact_no"
                                    pattern="09[0-9]{9}"
                                    maxlength="11"
                                    placeholder="09XXXXXXXXX"
                                    required
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            </div>
                            <div id="form-control-3">
                                <label for="parent_gardian_contact_email">Parent/Guardian Email:</label>
                                <input type="email" id="parent_gardian_contact_email" name="parent_gardian_contact_email" placeholder="name@example.com" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group-7">
                        <label for="parent_province">Parent/Guardian Address:</label>
                        <div class="form-group-7-address-container">
                            <div id="form-control-1">
                                <select id="parent_province" name="parent_province" required>
                                    <option value="">Select Province</option>
                                </select>
                            </div>
                            <div id="form-control-2">
                                <select id="parent_city" name="parent_city" required>
                                    <option value="">Select City/Municipality</option>
                                </select>
                            </div>
                            <div id="form-control-3">
                                <select id="parent_barangay" name="parent_barangay" required>
                                    <option value="">Select Barangay</option>
                                </select>
                            </div>
                        </div>
                        <div id="form-control-4">
                            <input type="text" name="parent_street" placeholder="House No. Street Name">
                        </div>

                        <input type="hidden" id="parent_province_name" name="parent_province_name">
                        <input type="hidden" id="parent_city_name" name="parent_city_name">
                        <input type="hidden" id="parent_barangay_name" name="parent_barangay_name">
                    </div>

                    <button type="submit" id="submit-btn">Submit</button>
                </form>
            </div>

            <!-- Embed the PHP array as JSON for the external JS -->
            <script id="students-json" type="application/json">
                <?= json_encode($students_with_parents, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>
            </script>

            <!-- Load the external logic -->
            <script src="<?= base_url('assets/javascript/admin_js/student_enlistment.js') ?>"></script>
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

    <script src="<?php echo base_url(); ?>assets/javascript/admin_js/section_filter.js"></script>
</body>

</html>