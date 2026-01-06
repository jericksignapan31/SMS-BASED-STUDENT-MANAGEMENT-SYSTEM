<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>eClassroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url(); ?>assets/resource/eCLasslogo.png" type="image/png">
    <script src="https://kit.fontawesome.com/75d764fe7a.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Parent/student_list.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <div class="main">
        <div class="header">
            <div class="section1">
                <div class="logo">
                    <img src="<?= base_url(); ?>assets/resource/eCLasslogo.png" alt="" srcset="">
                    <p class="label">eClassroom</p>
                </div>
            </div>

            <a href="<?= base_url('Parent_Logout') ?>" class="btn-logout">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </a>
        </div>

        <div class="body">
            <h3>STUDENT LIST</h3>

            <?php if (!empty($students)) : ?>
                <table class="student-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student ID</th>
                            <th>Student Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($students as $student) : ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= htmlspecialchars($student->Student_ID); ?></td>
                                <td>
                                    <?= htmlspecialchars(
                                        $student->fname . ' ' .
                                            (!empty($student->mname) ? substr($student->mname, 0, 1) . '. ' : '') .
                                            $student->lname .
                                            (!empty($student->suffix) ? ' ' . $student->suffix : '')
                                    ); ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('Per_Student_Record/' . $student->entity_ID); ?>"
                                        class="btn-view">
                                        <i class="fa-solid fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else : ?>
                <p class="no-data">No students found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>