<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role(['faculty']);
$pageTitle = 'My Classes';

$stmt = $pdo->prepare('SELECT sc.*, sub.code, sub.title, sub.units FROM schedules sc JOIN subjects sub ON sub.id = sc.subject_id WHERE sc.faculty_id = ? ORDER BY FIELD(sc.day, "Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"), sc.time_start');
$stmt->execute([(int) $_SESSION['user']['id']]);
$classes = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading">
    <div>
        <p>Teaching Schedule</p>
        <h1>My Classes</h1>
    </div>
    <div class="page-heading-actions">
        <a class="btn" href="/SIMS/faculty/grades.php">Enter Grades</a>
    </div>
</div>

<section class="panel" data-table-filter-target>
    <div class="panel-header">
        <div>
            <h2>Assigned Classes</h2>
            <p class="table-count" data-table-count></p>
        </div>
        <div class="panel-controls">
            <label class="table-search">
                <span class="visually-hidden">Search classes</span>
                <?= sims_icon('search') ?>
                <input type="search" placeholder="Search subject, section, or room..." data-table-search>
            </label>
        </div>
    </div>

    <div tabindex="0" role="region" aria-label="Assigned classes table" class="table-wrapper responsive-table">
        <table>
            <thead>
                <tr>
                    <th scope="col">Code</th>
                    <th scope="col">Subject</th>
                    <th scope="col">Units</th>
                    <th scope="col">Section</th>
                    <th scope="col">Day</th>
                    <th scope="col">Time</th>
                    <th scope="col">Room</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$classes): ?>
                <tr><td colspan="7" class="empty-cell"><div class="empty-state"><strong>No classes assigned</strong>Your teaching schedule will appear here once assigned by the Registrar.</div></td></tr>
            <?php else: ?>
                <?php foreach ($classes as $c): ?>
                    <tr data-row>
                        <td data-label="Code"><strong><?= h($c['code']) ?></strong></td>
                        <td data-label="Subject"><?= h($c['title']) ?></td>
                        <td data-label="Units" class="tabular"><?= h((string) $c['units']) ?></td>
                        <td data-label="Section"><?= h($c['section']) ?></td>
                        <td data-label="Day"><?= h($c['day']) ?></td>
                        <td data-label="Time" class="tabular"><?= h($c['time_start'] . ' – ' . $c['time_end']) ?></td>
                        <td data-label="Room"><?= h($c['room']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
