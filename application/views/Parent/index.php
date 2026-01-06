<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>eClassroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Parent/index.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="auth-body">

    <div class="auth-wrapper">

        <!-- LEFT PANEL -->
        <div class="auth-info">
            <div class="brand">
                <img src="<?= base_url(); ?>assets/resource/eCLasslogo.png" alt="eClass Logo">
                <h1>eClassroom</h1>
            </div>

            <p class="subtitle">
                Organize, track, and manage your classroom in one place.
            </p>

            <ul class="features">
                <li>📅 Smart Class Scheduling</li>
                <li>✅ Attendance Monitoring</li>
                <li>✅ Grades Monitoring</li>
            </ul>
        </div>

        <!-- RIGHT PANEL -->
        <div class="auth-form">
            <h2>Parent Login</h2>
            <p class="form-subtitle">Sign in to your account</p>

            <form action="<?= base_url('Parent_Login') ?>" method="post">

                <div class="input-group">
                    <input type="email" name="email" id="email" required>
                    <label for="email">Email Address</label>
                </div>

                <div class="input-group">
                    <input type="password" name="password" id="password" required>
                    <label for="password">Password</label>
                </div>

                <button type="button" id="showpass-btn" class="showpass-btn">
                    Show Password
                </button>

                <?php if ($this->session->flashdata('error-authentication')): ?>
                    <div class="alert-error">
                        <?= $this->session->flashdata('error-authentication'); ?>
                    </div>
                <?php endif; ?>

                <button type="submit" class="btn-login">
                    Login
                </button>

                <a href="#" class="forgot-password">
                    Forgotten your password?
                </a>
            </form>
        </div>

    </div>

    <footer class="auth-footer">
        <p>&copy; <?= date('Y') ?> USTP eClass. All rights reserved.</p>
    </footer>

    <script src="<?= base_url(); ?>assets/javascript/teacher_js/teacher_show_pass.js"></script>
</body>


</html>