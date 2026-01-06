<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>eClassroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <script src="https://kit.fontawesome.com/75d764fe7a.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Parent/dashboard.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <div class="main">
        <div class="header">
            <div class="header_content">
                <img src="<?= base_url(); ?>assets/resource/eCLasslogo.png" alt="eClass Logo">
                <div class="header_label">
                    <h1>eClassroom</h1>
                    <p class="subtitle">
                        Monitor student attendance and grades anytime, anywhere.
                    </p>
                </div>
            </div>
        </div>
        <div class="body">
            <div class="welcome-card">
                <div class="welcome-content">
                    <span class="welcome-badge">Parent Dashboard</span>

                    <h2 class="welcome-title">Welcome back, Parent!</h2>

                    <p class="welcome-text">
                        This portal is your reliable resource for staying connected to your child’s education.
                        Monitor attendance, review grades, and stay informed with the latest school updates
                        — all in one secure place.
                    </p>
                </div>

                <div class="btn-action">
                    <a href="<?= base_url('Parent_Student_list') ?>">
                        <i class="fa-solid fa-users"></i>
                        View Students
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>