<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>eClassroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <script src="https://kit.fontawesome.com/75d764fe7a.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Admin/sy_settings.css">
    <script src="<?php echo base_url(); ?>assets/javascript/admin_js/sy_settings_sy.js"></script>
</head>

<body>
    <div class="main">
        <div class="group-container">
            <h4>S.Y Settings</h4>
            <form action="<?php echo base_url('Update_Sy') ?>" method="post">
                <div class="input-group">
                    <label for="sy_from">School Year:</label>

                    <select id="sy_from" name="sy_from" required>
                        <option value="" disabled selected>From</option>
                    </select>

                    <select id="sy_to" name="sy_to" required>
                        <option value="" disabled selected>To</option>
                    </select>
                </div>

                <div class="input-group_no_student">
                    <label for="no_of_students_per_room">No. of max students per classroom:</label>
                    <select id="no_of_students_per_room" name="no_of_students_per_room" required>
                        <!-- Options will be populated by JavaScript -->
                    </select>
                </div>

                <div class="input-group_btn">
                    <button type="submit" class="save-btn">Save</button>
                </div>
            </form>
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
</body>

</html>