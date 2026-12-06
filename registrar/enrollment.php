<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role(['registrar', 'admin']);
$pageTitle = 'Enrollment';

$students = $pdo->query('SELECT s.id, s.student_number, u.name FROM students s JOIN users u ON u.id = s.user_id ORDER BY u.name')->fetchAll();
$subjects = $pdo->query('SELECT * FROM subjects ORDER BY code')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = (int) ($_POST['student_id'] ?? 0);
    $subjectId = (int) ($_POST['subject_id'] ?? 0);
    $schoolYear = trim((string) ($_POST['school_year'] ?? ''));
    $semester = trim((string) ($_POST['semester'] ?? ''));

    if ($studentId > 0 && $subjectId > 0 && $schoolYear !== '' && $semester !== '') {
        $dup = $pdo->prepare('SELECT id FROM enrollments WHERE student_id = ? AND subject_id = ? AND school_year = ? AND semester = ?');
        $dup->execute([$studentId, $subjectId, $schoolYear, $semester]);
        if ($dup->fetch()) {
            set_flash('error', 'That student is already enrolled in the selected subject for this term.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO enrollments(student_id, subject_id, school_year, semester) VALUES (?, ?, ?, ?)');
            $stmt->execute([$studentId, $subjectId, $schoolYear, $semester]);
            log_activity($pdo, (int) $_SESSION['user']['id'], 'Updated student enrollment');
            set_flash('success', 'Student enrolled in subject successfully.');
        }
    } else {
        set_flash('error', 'Please complete all enrollment fields.');
    }
    header('Location: /SIMS/registrar/enrollment.php');
    exit;
}

$rows = $pdo->query('SELECT u.name, s.student_number, sub.code, sub.title, e.school_year, e.semester FROM enrollments e JOIN students s ON s.id = e.student_id JOIN users u ON u.id = s.user_id JOIN subjects sub ON sub.id = e.subject_id ORDER BY e.school_year DESC, e.semester, u.name, sub.code')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading">
    <div>
        <p>Academic Enlistment</p>
        <h1>Enrollment</h1>
    </div>
</div>

<section class="panel">
    <div class="panel-header">
        <div>
            <h2>Enroll Student</h2>
            <p>Assign a student to a subject for the academic term</p>
        </div>
    </div>
    <form method="post" class="form-grid">
        <div class="field">
            <label for="student_id">Student</label>
            <select id="student_id" name="student_id" required>
                <?php foreach ($students as $s): ?>
                    <option value="<?= (int) $s['id'] ?>"><?= h($s['student_number'] . ' — ' . $s['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="subject_id">Subject</label>
            <select id="subject_id" name="subject_id" required>
                <?php foreach ($subjects as $s): ?>
                    <option value="<?= (int) $s['id'] ?>"><?= h($s['code'] . ' — ' . $s['title']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="school_year">School Year</label>
            <input id="school_year" name="school_year" value="2025-2026" placeholder="2025-2026" required>
        </div>
        <div class="field">
            <label for="semester">Semester</label>
            <select id="semester" name="semester">
                <option>1st Semester</option>
                <option>2nd Semester</option>
                <option>Summer</option>
            </select>
        </div>
        <div>
            <button class="btn" type="submit">Enroll Student</button>
        </div>
    </form>
</section>

<section class="panel" data-table-filter-target>
    <div class="panel-header">
        <div>
            <h2>Enrollment Records</h2>
            <p class="table-count" data-table-count></p>
        </div>
        <div class="panel-controls">
            <label class="table-search">
                <span class="visually-hidden">Search enrollments</span>
                <?= sims_icon('search') ?>
                <input type="search" placeholder="Search student, code, or term..." data-table-search>
            </label>
        </div>
    </div>

    <div tabindex="0" role="region" aria-label="Enrollment records table" class="table-wrapper responsive-table">
        <table>
            <thead>
                <tr>
                    <th scope="col">Student</th>
                    <th scope="col">Code</th>
                    <th scope="col">Subject</th>
                    <th scope="col">School Year</th>
                    <th scope="col">Semester</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$rows): ?>
                <tr><td colspan="5" class="empty-cell"><div class="empty-state"><strong>No enrollments yet</strong>Use the form above to enroll a student.</div></td></tr>
            <?php else: ?>
                <?php foreach ($rows as $r): ?>
                    <tr data-row>
                        <td data-label="Student">
                            <strong><?= h($r['name']) ?></strong><br>
                            <small class="tabular" style="color: var(--text-muted);"><?= h($r['student_number']) ?></small>
                        </td>
                        <td data-label="Code"><strong><?= h($r['code']) ?></strong></td>
                        <td data-label="Subject"><?= h($r['title']) ?></td>
                        <td data-label="School Year" class="tabular"><?= h($r['school_year']) ?></td>
                        <td data-label="Semester"><?= h($r['semester']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
