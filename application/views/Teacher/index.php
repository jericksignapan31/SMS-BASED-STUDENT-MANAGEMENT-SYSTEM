<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>eClassroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Teacher/index.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <div class="wrapper">
        <div class="container">
            <img src="<?= base_url(); ?>assets/resource/eCLasslogo.png" alt="eClass Logo" class="logo">
            <h1 class="site-title">eClassroom</h1>
            <p class="tagline">Organize, track, and manage your classroom in one place.</p>
        </div>
        <hr class="vertical-line">
        <div class="form">
            <h1 class="site-title">LOGIN</h1>
            <p class="tagline">PLEASE LOGIN TO TEACHER DASHBOARD</p>

            <form action="<?php echo base_url('Teacher_Login')?>" method="post">
                <div style="position: relative; margin-bottom: 30px;">
                    <input type="email" class="input" name="email" id="email" placeholder="Email" required>
                    <label for="email">Email</label>
                </div>

                <div style="position: relative; margin-bottom: 20px;">
                    <input type="password" class="input" name="password" id="password" placeholder="Password" required>
                    <label for="password">Password</label>
                </div>
                <button type="button" id="showpass-btn" class="showpass-btn">Show Password</button>

                <?php if ($this->session->flashdata('error-authentication')): ?>
                    <p class="login-alert"><?= $this->session->flashdata('error-authentication'); ?></p>
                <?php endif; ?>

                <input type="submit" class="login-button" value="LOGIN">
                <a href="" class="forgot-password">FORGOTTEN YOUR PASSWORD?</a>
            </form>

            <script src="<?= base_url(); ?>assets/javascript/teacher_js/teacher_show_pass.js"></script>
        </div>
    </div>
</body>

</html>