<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>eClassroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <script src="https://kit.fontawesome.com/75d764fe7a.js" crossorigin="anonymous"></script>
    <script src="<?php echo base_url(); ?>assets/javascript/admin_js/add_teacher.js"></script>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Admin/teachers.css">
</head>

<body>
    <div class="main">
        <div class="group_header">
            <h3>Teachers List</h3>
            <div class="cols">
                <div class="search-container">
                    <form action="<?= base_url('Search_Teacher') ?>" method="get">
                        <input type="text" name="query" placeholder="Search teacher..." required>
                        <button type="submit"><i class="fa fa-search"></i></button>
                    </form>
                </div>
            </div>
        </div>

        <div class="group_table_list">
            <table>
                <thead>
                    <tr>
                        <th>Function</th>
                        <th>Profile</th>
                        <th>Teacher ID/Emp. Id</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($teachers as $teacher): ?>
                        <tr>
                            <td>
                                <a href="<?php echo site_url('Edit_Teacher/' . $teacher['entity_id']); ?>" class="action-icon edit tooltip-container">
                                    <i class="fas fa-user"></i>
                                    <span class="tooltiptext">View</span>
                                </a>
                                <a href="<?php echo site_url('Delete_Teacher/' . $teacher['entity_id']); ?>"
                                    class="action-icon delete tooltip-container"
                                    onclick="return confirm('Are you sure you want to delete this teacher?');">
                                    <i class="fa-solid fa-trash"></i>
                                    <span class="tooltiptext">Remove</span>
                                </a>
                            </td>
                            <td><img src="<?= base_url('assets/resource/' . (!empty($teacher['profile']) ? $teacher['profile'] : 'default-profile.png')); ?>" alt="" srcset=""></td>
                            <td><?php echo $teacher['teacher_id']; ?></td>
                            <td>
                                <?= $teacher['fname'] ?>
                                <?= !empty($teacher['mname']) ? $teacher['mname'] . '.' : '' ?>
                                <?= $teacher['lname'] ?>
                                <?= !empty($teacher['suffix']) ? ' ' . $teacher['suffix'] . '.' : '' ?>
                            </td>
                            <td><?php echo $teacher['email']; ?></td>
                            <td><?php echo $teacher['department_name']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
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

        <?php if (!empty($ToEditTeacher)): ?>
            <div class="group_update_teacher_container">
                <div class="update_teacher_container_header">
                    <h3>Teacher Information</h3>
                </div>
                <div class="group_update_teacher_container_body">
                    <div class="group_update_teacher_container_body_img">
                        <img id="preview-image" src="<?= base_url('assets/resource/' . (!empty($ToEditTeacher['profile']) ? $ToEditTeacher['profile'] : 'default-profile.png')); ?>" alt="" srcset="">
                    </div>

                    <form action="<?= base_url('Update_Teacher/' . $ToEditTeacher['entity_id']) ?>" method="post" enctype="multipart/form-data">
                        <div class="update_teacher_container_group-0">
                            <div class="input_container-0">
                                <label for="teacher-ID">Teacher profile:</label>
                                <input type="file" id="teacher-profile" name="teacher-profile" accept=".jpeg,.jpg,.JPEG,.JPG,.png,.PNG">
                            </div>
                        </div>

                        <div class="update_teacher_container_group-1">
                            <div class="input_container-1">
                                <label for="teacher-ID">Teacher ID/Employee ID:</label>
                                <input type="text" id="teacher-ID" name="teacher-ID" required value="<?= $ToEditTeacher['teacher_id'] ?>">
                            </div>
                        </div>

                        <div class="update_teacher_container_group-2">
                            <div class="input_container-2">
                                <label for="first-name">First Name: </label>
                                <input type="text" id="first-name" name="first-name" required value="<?= $ToEditTeacher['fname'] ?>">
                            </div>

                            <div class="input_container-2">
                                <label for="last-name">Last Name: </label>
                                <input type="text" id="last-name" name="last-name" required value="<?= $ToEditTeacher['lname'] ?>">
                            </div>

                            <div class="input_container-2">
                                <label for="middle-initial">M.I: </span></label>
                                <input type="text" id="middle-initial" name="middle-initial" maxlength="1" value="<?= $ToEditTeacher['mname'] ?>">
                            </div>
                        </div>

                        <div class="update_teacher_container_group-3">
                            <div class="input_container-3">
                                <label for="suffix">Suffix:</label>
                                <select id="suffix" name="suffix">
                                    <option value="" <?= $ToEditTeacher['suffix'] == 'Jr' ? 'selected' : '' ?>></option>
                                    <option value="Jr" <?= $ToEditTeacher['suffix'] == 'Jr' ? 'selected' : '' ?>>Jr.</option>
                                    <option value="Sr" <?= $ToEditTeacher['suffix'] == 'Sr' ? 'selected' : '' ?>>Sr.</option>
                                    <option value="I" <?= $ToEditTeacher['suffix'] == 'I' ? 'selected' : '' ?>>I</option>
                                    <option value="II" <?= $ToEditTeacher['suffix'] == 'II' ? 'selected' : '' ?>>II</option>
                                    <option value="III" <?= $ToEditTeacher['suffix'] == 'III' ? 'selected' : '' ?>>III</option>
                                    <option value="IV" <?= $ToEditTeacher['suffix'] == 'IV' ? 'selected' : '' ?>>IV</option>
                                </select>
                            </div>

                            <div class="input_container-3">
                                <label>Gender:</label>
                                <div class="update_teacher_container_group-3_gender-options">
                                    <label><input type="radio" name="gender" value="Male" <?= $ToEditTeacher['gender'] == 'Male' ? 'checked' : '' ?>> Male</label>
                                    <label><input type="radio" name="gender" value="Female" <?= $ToEditTeacher['gender'] == 'Female' ? 'checked' : '' ?>> Female</label>
                                </div>
                            </div>
                        </div>

                        <div class="update_teacher_container_group-4">
                            <div class="input_container-4">
                                <label for="email">Email:</label>
                                <input type="email" id="email" name="email" required value="<?= $ToEditTeacher['email'] ?>">
                            </div>
                            <div class="input_container-4">
                                <label for="phone">Phone Number:</label>
                                <input type="tel" id="phone" name="phone" value="<?= $ToEditTeacher['contact'] ?>">
                            </div>
                        </div>

                        <div class="update_teacher_container_group-5">
                            <label for="address">Address:</label>
                            <div class="phone-field">
                                <textarea id="address" name="address" rows="4" cols="50"><?= $ToEditTeacher['address'] ?></textarea>
                            </div>
                        </div>

                        <div class="update_teacher_container_group-6">
                            <div class="input_container-6">
                                <label for="department">Department:</label>
                                <select id="department" name="department" required>
                                    <option value="">-- Select Department --</option>
                                    <?php if (!empty($departments)): ?>
                                        <?php foreach ($departments as $dept): ?>
                                            <option value="<?= htmlspecialchars($dept['id'], ENT_QUOTES, 'UTF-8') ?>"
                                                <?= ($dept['department_name'] === $ToEditTeacher['department_name']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($dept['department_name'], ENT_QUOTES, 'UTF-8') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="">No departments available</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>

                        <div class="update_teacher_container_buttons">
                            <button type="submit" class="save-btn">Save Changes</button>
                            <button type="button" onclick="window.location.href='<?= base_url('Teachers_list') ?>'" class="update-cancel-btn">Cancel</button>
                        </div>
                    </form>

                    <script>
                        document.getElementById('teacher-profile').addEventListener('change', function(event) {
                            const file = event.target.files[0];
                            const preview = document.getElementById('preview-image');

                            if (file) {
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    preview.src = e.target.result;
                                }
                                reader.readAsDataURL(file);
                            }
                        });
                    </script>
                </div>

            </div>
        <?php endif; ?>

    </div>
</body>

</html>