<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role(['registrar', 'admin']);
$pageTitle = 'Students';

$students = $pdo->query('SELECT s.*, u.name, u.email FROM students s JOIN users u ON u.id = s.user_id ORDER BY s.student_number')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading">
    <div>
        <p>Student Records</p>
        <h1>Students</h1>
    </div>
</div>

<section class="panel" data-table-filter-target>
    <div class="panel-header">
        <div>
            <h2>Student Directory</h2>
            <p class="table-count" data-table-count></p>
        </div>
        <div class="panel-controls">
            <label class="table-search">
                <span class="visually-hidden">Search students</span>
                <?= sims_icon('search') ?>
                <input type="search" placeholder="Search ID, name, course, or section..." data-table-search>
            </label>
        </div>
    </div>

    <div tabindex="0" role="region" aria-label="Student directory table" class="table-wrapper responsive-table">
        <table>
            <thead>
                <tr>
                    <th scope="col">Student No.</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Course</th>
                    <th scope="col">Year Level</th>
                    <th scope="col">Section</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$students): ?>
                <tr><td colspan="6" class="empty-cell"><div class="empty-state"><strong>No students registered</strong>Registered student profiles will appear here.</div></td></tr>
            <?php else: ?>
                <?php foreach ($students as $s): ?>
                    <tr data-row>
                        <td data-label="Student No." class="tabular"><strong><?= h($s['student_number']) ?></strong></td>
                        <td data-label="Name"><?= h($s['name']) ?></td>
                        <td data-label="Email"><?= h($s['email']) ?></td>
                        <td data-label="Course"><?= h($s['course']) ?></td>
                        <td data-label="Year Level"><?= h($s['year_level']) ?></td>
                        <td data-label="Section"><?= h($s['section'] ?: '—') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
