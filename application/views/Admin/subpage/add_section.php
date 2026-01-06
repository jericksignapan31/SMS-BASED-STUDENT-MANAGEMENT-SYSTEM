<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>eClassroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <script src="https://kit.fontawesome.com/75d764fe7a.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Admin/add_section.css">
    <script src="<?php echo base_url(); ?>assets/javascript/admin_js/add_section.js"></script>
</head>

<body>
    <div class="main">
        <div class="group_add_section">
            <div class="group_add_section_container">
                <h2>
                    Add Section for SY: <?php echo $sy_data['SY']; ?>
                </h2>
                <form action="<?php echo base_url('Add_Section'); ?>" method="post">

                    <label for="section">Section</label>
                    <input type="text" id="section" name="section" required style="text-transform: capitalize;">

                    <label for="gLevel">Grade Level</label>
                    <select id="gLevel" name="gLevel">
                        <option value="" selected disabled>Select level</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                    </select>

                    <div class="buttons">
                        <button type="submit" class="save-btn">Save Section</button>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-error" id="error-alert">
                <?= $this->session->flashdata('error'); ?>
            </div>

            <script>
                const alertBox = document.getElementById('error-alert');
                setTimeout(() => {
                    if (alertBox) {
                        alertBox.style.transition = 'opacity 0.5s ease';
                        alertBox.style.opacity = '0';
                        setTimeout(() => alertBox.remove(), 500);
                    }
                }, 3000); // 3 seconds
            </script>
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
    </div>
</body>

</html>