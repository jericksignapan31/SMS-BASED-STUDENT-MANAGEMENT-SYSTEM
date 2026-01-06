<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>eClassroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <script src="https://kit.fontawesome.com/75d764fe7a.js" crossorigin="anonymous"></script>
    <script src="<?php echo base_url(); ?>assets/javascript/admin_js/add_teacher.js"></script>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Admin/add_teacher.css">
</head>

<body>
    <div class="main">
        <div class="group_header">
            <h3>Teacher enlistment</h3>
        </div>

        <div class="group_add_teacher">
            <div class="group_add_teacher_container">
                <h4>Teacher Info</h4>
                <form action="<?php echo base_url('Add_Teacher') ?>" method="post">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="teacher-ID">Teacher ID/Employee ID</label>
                            <input type="text" id="teacher-ID" name="teacher-ID" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="first-name">First Name</label>
                            <input type="text" id="first-name" name="first-name" required>
                        </div>
                        <div class="form-group">
                            <label for="last-name">Last Name</label>
                            <input type="text" id="last-name" name="last-name" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="middle-initial">Middle Initial <span class="optional">(optional)</span></label>
                            <input type="text" id="middle-initial" name="middle-initial" maxlength="1">
                        </div>
                        <div class="form-group">
                            <label for="suffix">Suffix <span class="optional">(optional)</span></label>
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

                    <div class="form-row">
                        <label>Gender</label>
                        <div class="gender-options">
                            <label><input type="radio" name="gender" value="Male"> Male</label>
                            <label><input type="radio" name="gender" value="Female"> Female</label>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number <span class="optional">(optional)</span></label>
                            <input type="tel" id="phone" name="phone">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group" style="flex: 1 1 100%;">
                            <label for="address">Address <span class="optional">(optional)</span></label>
                            <textarea id="address" name="address" rows="3"></textarea>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="department_id">Department</label>
                            <select id="department_id" name="department_id" required>
                                <option value="">-- Select Department --</option>
                                <?php if (!empty($departments)): ?>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?= htmlspecialchars($dept['id'], ENT_QUOTES, 'UTF-8') ?>">
                                            <?= htmlspecialchars($dept['department_name'], ENT_QUOTES, 'UTF-8') ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="">No departments found</option>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <div class="buttons">
                        <button type="submit" class="save-btn">Save</button>
                    </div>
                </form>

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
        </div>
    </div>
</body>

</html>