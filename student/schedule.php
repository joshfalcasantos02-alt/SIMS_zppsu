<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role(['student']);
$pageTitle = 'My Schedule';

$stmt = $pdo->prepare('SELECT sub.code, sub.title, sc.day, sc.time_start, sc.time_end, sc.room, u.name AS faculty FROM students s JOIN schedules sc ON sc.section = s.section JOIN subjects sub ON sub.id = sc.subject_id LEFT JOIN users u ON u.id = sc.faculty_id WHERE s.user_id = ? ORDER BY FIELD(sc.day, "Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"), sc.time_start');
$stmt->execute([(int) $_SESSION['user']['id']]);
$schedules = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading">
    <div>
        <p>Class Timetable</p>
        <h1>My Schedule</h1>
    </div>
</div>

<section class="panel" data-table-filter-target>
    <div class="panel-header">
        <div>
            <h2>Weekly Classes</h2>
            <p class="table-count" data-table-count></p>
        </div>
        <div class="panel-controls">
            <label class="table-search">
                <span class="visually-hidden">Search schedule</span>
                <?= sims_icon('search') ?>
                <input type="search" placeholder="Search subject, day, or room..." data-table-search>
            </label>
        </div>
    </div>

    <div tabindex="0" role="region" aria-label="Class schedule table" class="table-wrapper responsive-table">
        <table>
            <thead>
                <tr>
                    <th scope="col">Code</th>
                    <th scope="col">Subject</th>
                    <th scope="col">Day</th>
                    <th scope="col">Time</th>
                    <th scope="col">Room</th>
                    <th scope="col">Instructor</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$schedules): ?>
                <tr><td colspan="6" class="empty-cell"><div class="empty-state"><strong>No classes scheduled</strong>No timetable entries match your current section.</div></td></tr>
            <?php else: ?>
                <?php foreach ($schedules as $s): ?>
                    <tr data-row>
                        <td data-label="Code"><strong><?= h($s['code']) ?></strong></td>
                        <td data-label="Subject"><?= h($s['title']) ?></td>
                        <td data-label="Day"><?= h($s['day']) ?></td>
                        <td data-label="Time" class="tabular"><?= h($s['time_start'] . ' – ' . $s['time_end']) ?></td>
                        <td data-label="Room"><?= h($s['room']) ?></td>
                        <td data-label="Instructor"><?= h($s['faculty'] ?: 'TBA') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
