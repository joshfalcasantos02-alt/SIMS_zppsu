<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role(['student']);
$pageTitle = 'My Grades';

$stmt = $pdo->prepare('SELECT sub.code, sub.title, sub.units, g.grade, g.remarks, e.school_year, e.semester FROM students s JOIN enrollments e ON e.student_id = s.id JOIN subjects sub ON sub.id = e.subject_id JOIN grades g ON g.enrollment_id = e.id WHERE s.user_id = ? ORDER BY e.school_year DESC, e.semester, sub.code');
$stmt->execute([(int) $_SESSION['user']['id']]);
$grades = $stmt->fetchAll();

$totalUnits = 0;
$weightedSum = 0.0;
$passedCount = 0;
foreach ($grades as $g) {
    $units = (int) $g['units'];
    $totalUnits += $units;
    $weightedSum += ((float) $g['grade']) * $units;
    if ($g['remarks'] === 'Passed') {
        $passedCount++;
    }
}
$gwa = $totalUnits > 0 ? number_format($weightedSum / $totalUnits, 2) : '—';

require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading">
    <div>
        <p>Academic Record</p>
        <h1>My Grades</h1>
    </div>
</div>

<div class="cards">
    <div class="card">
        <div class="card-top"><span class="card-label">Weighted Average (GWA)</span><span class="card-icon"><?= sims_icon('grades') ?></span></div>
        <strong class="tabular"><?= h($gwa) ?></strong>
        <span class="card-sub">Across <?= h((string) $totalUnits) ?> units</span>
    </div>
    <div class="card">
        <div class="card-top"><span class="card-label">Subjects Passed</span><span class="card-icon"><?= sims_icon('check') ?></span></div>
        <strong class="tabular"><?= h((string) $passedCount) ?> / <?= h((string) count($grades)) ?></strong>
        <span class="card-sub">Completed courses</span>
    </div>
</div>

<section class="panel" data-table-filter-target>
    <div class="panel-header">
        <div>
            <h2>Grade Report</h2>
            <p class="table-count" data-table-count></p>
        </div>
        <div class="panel-controls">
            <label class="table-search">
                <span class="visually-hidden">Search grades</span>
                <?= sims_icon('search') ?>
                <input type="search" placeholder="Search subject or semester..." data-table-search>
            </label>
        </div>
    </div>

    <div tabindex="0" role="region" aria-label="Grade report table" class="table-wrapper responsive-table">
        <table>
            <thead>
                <tr>
                    <th scope="col">Code</th>
                    <th scope="col">Subject</th>
                    <th scope="col">Units</th>
                    <th scope="col">Grade</th>
                    <th scope="col">Remarks</th>
                    <th scope="col">Term</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$grades): ?>
                <tr><td colspan="6" class="empty-cell"><div class="empty-state"><strong>No grades posted yet</strong>Your grades will appear once faculty submit them.</div></td></tr>
            <?php else: ?>
                <?php foreach ($grades as $g): ?>
                    <tr data-row>
                        <td data-label="Code"><strong><?= h($g['code']) ?></strong></td>
                        <td data-label="Subject"><?= h($g['title']) ?></td>
                        <td data-label="Units" class="tabular"><?= h((string) $g['units']) ?></td>
                        <td data-label="Grade" class="tabular"><strong><?= h(number_format((float) $g['grade'], 2)) ?></strong></td>
                        <td data-label="Remarks"><span class="status <?= h($g['remarks']) ?>"><?= h($g['remarks']) ?></span></td>
                        <td data-label="Term"><?= h($g['semester'] . ' · ' . $g['school_year']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
