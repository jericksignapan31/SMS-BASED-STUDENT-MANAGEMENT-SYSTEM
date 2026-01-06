<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<h3>Attendance Summary</h3>

<table class="attendance-table">
    <thead>
        <tr>
            <th rowspan="2">#</th>
            <th rowspan="2">Name</th>
            <th colspan="<?= count($attendance_dates); ?>">Attendance</th>
        </tr>
        <tr>
            <?php foreach ($attendance_dates as $d): ?>
                <th><?= date('j-M', strtotime($d['attendance_date'])); ?></th>
            <?php endforeach; ?>
        </tr>
    </thead>

    <tbody>
        <?php if (!empty($students)): ?>
            <?php $i = 1; ?>
            <?php foreach ($students as $s): ?>
                <tr>
                    <td><?= $i++; ?></td>

                    <td>
                        <?= htmlspecialchars(
                            trim(
                                $s['fname'] . ' ' .
                                (!empty($s['mname']) ? substr($s['mname'], 0, 1) . '. ' : '') .
                                $s['lname']
                            )
                        ); ?>
                    </td>

                    <?php foreach ($attendance_dates as $d): ?>
                        <?php
                            $dateKey = $d['attendance_date'];
                            $status  = $attendance_map[$s['entity_ID']][$dateKey] ?? null;
                        ?>
                        <td class="<?= strtolower($status ?? ''); ?>">
                            <?= $status ?? '—'; ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="<?= 2 + count($attendance_dates); ?>">
                    No attendance data found.
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
