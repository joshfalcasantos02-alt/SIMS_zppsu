<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role(['registrar', 'admin']);
$pageTitle = 'Schedules';

$rows = $pdo->query('SELECT sc.*, sub.code, sub.title, u.name AS faculty FROM schedules sc JOIN subjects sub ON sub.id = sc.subject_id LEFT JOIN users u ON u.id = sc.faculty_id ORDER BY FIELD(sc.day, "Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"), sc.time_start')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading">
    <div>
        <p>Class Timetables</p>
        <h1>Schedules</h1>
    </div>
</div>

<section class="panel" data-table-filter-target>
    <div class="panel-header">
        <div>
            <h2>Master Timetable</h2>
            <p class="table-count" data-table-count></p>
        </div>
        <div class="panel-controls">
            <label class="table-search">
                <span class="visually-hidden">Search schedules</span>
                <?= sims_icon('search') ?>
                <input type="search" placeholder="Search code, section, room, or faculty..." data-table-search>
            </label>
        </div>
    </div>

    <div tabindex="0" role="region" aria-label="Class timetables" class="table-wrapper responsive-table">
        <table>
            <thead>
                <tr>
                    <th scope="col">Code</th>
                    <th scope="col">Subject</th>
                    <th scope="col">Section</th>
                    <th scope="col">Day</th>
                    <th scope="col">Time</th>
                    <th scope="col">Room</th>
                    <th scope="col">Faculty</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$rows): ?>
                <tr><td colspan="7" class="empty-cell"><div class="empty-state"><strong>No schedules found</strong>Class timetable records will appear here.</div></td></tr>
            <?php else: ?>
                <?php foreach ($rows as $r): ?>
                    <tr data-row>
                        <td data-label="Code"><strong><?= h($r['code']) ?></strong></td>
                        <td data-label="Subject"><?= h($r['title']) ?></td>
                        <td data-label="Section"><?= h($r['section']) ?></td>
                        <td data-label="Day"><?= h($r['day']) ?></td>
                        <td data-label="Time" class="tabular"><?= h($r['time_start'] . ' – ' . $r['time_end']) ?></td>
                        <td data-label="Room"><?= h($r['room']) ?></td>
                        <td data-label="Faculty"><?= h($r['faculty'] ?: 'TBA') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
