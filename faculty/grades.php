<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role(['faculty']);
$pageTitle = 'Enter Grades';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enrollmentId = (int) ($_POST['enrollment_id'] ?? 0);
    $grade = (float) ($_POST['grade'] ?? 0);
    if ($enrollmentId > 0 && $grade >= 1.0 && $grade <= 5.0) {
        $remarks = $grade <= 3.0 ? 'Passed' : 'Failed';
        $check = $pdo->prepare('SELECT id FROM grades WHERE enrollment_id = ?');
        $check->execute([$enrollmentId]);
        if ($check->fetch()) {
            $stmt = $pdo->prepare('UPDATE grades SET grade = ?, remarks = ? WHERE enrollment_id = ?');
            $stmt->execute([$grade, $remarks, $enrollmentId]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO grades(enrollment_id, grade, remarks) VALUES (?, ?, ?)');
            $stmt->execute([$enrollmentId, $grade, $remarks]);
        }
        log_activity($pdo, (int) $_SESSION['user']['id'], 'Entered or updated a grade');
        set_flash('success', sprintf('Grade saved (%.2f — %s).', $grade, $remarks));
    } else {
        set_flash('error', 'Please enter a valid grade between 1.00 and 5.00.');
    }
    header('Location: /SIMS/faculty/grades.php');
    exit;
}

$rows = $pdo->query('SELECT e.id, u.name, s.student_number, sub.code, sub.title, g.grade, g.remarks FROM enrollments e JOIN students s ON s.id = e.student_id JOIN users u ON u.id = s.user_id JOIN subjects sub ON sub.id = e.subject_id LEFT JOIN grades g ON g.enrollment_id = e.id ORDER BY u.name, sub.code')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading">
    <div>
        <p>Gradebook</p>
        <h1>Enter Grades</h1>
    </div>
</div>

<section class="panel" data-table-filter-target>
    <div class="panel-header">
        <div>
            <h2>Enrolled Students</h2>
            <p class="table-count" data-table-count></p>
        </div>
        <div class="panel-controls">
            <label class="table-search">
                <span class="visually-hidden">Search gradebook</span>
                <?= sims_icon('search') ?>
                <input type="search" placeholder="Search student or subject..." data-table-search>
            </label>
        </div>
    </div>

    <div tabindex="0" role="region" aria-label="Student gradebook table" class="table-wrapper responsive-table">
        <table>
            <thead>
                <tr>
                    <th scope="col">Student</th>
                    <th scope="col">Subject</th>
                    <th scope="col">Current Grade</th>
                    <th scope="col">Remarks</th>
                    <th scope="col">Update Grade (1.00–5.00)</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$rows): ?>
                <tr><td colspan="5" class="empty-cell"><div class="empty-state"><strong>No enrollments found</strong>Enrolled students will appear here for grading.</div></td></tr>
            <?php else: ?>
                <?php foreach ($rows as $r): ?>
                    <tr data-row>
                        <td data-label="Student">
                            <strong><?= h($r['name']) ?></strong><br>
                            <small class="tabular" style="color: var(--text-muted);"><?= h($r['student_number']) ?></small>
                        </td>
                        <td data-label="Subject"><strong><?= h($r['code']) ?></strong> &mdash; <?= h($r['title']) ?></td>
                        <td data-label="Current Grade" class="tabular">
                            <?= $r['grade'] !== null ? h(number_format((float) $r['grade'], 2)) : '<span style="color: var(--text-muted);">Not set</span>' ?>
                        </td>
                        <td data-label="Remarks">
                            <?php if (!empty($r['remarks'])): ?>
                                <span class="status <?= h($r['remarks']) ?>"><?= h($r['remarks']) ?></span>
                            <?php else: ?>
                                <span style="color: var(--text-muted);">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td data-label="Update Grade">
                            <form method="post" class="inline-form">
                                <input type="hidden" name="enrollment_id" value="<?= (int) $r['id'] ?>">
                                <label class="visually-hidden" for="grade-<?= (int) $r['id'] ?>">Grade for <?= h($r['name']) ?> in <?= h($r['code']) ?></label>
                                <input
                                    id="grade-<?= (int) $r['id'] ?>"
                                    name="grade"
                                    type="number"
                                    inputmode="decimal"
                                    min="1"
                                    max="5"
                                    step="0.01"
                                    value="<?= h($r['grade'] ?? '') ?>"
                                    placeholder="1.75"
                                    required
                                >
                                <button class="btn btn-sm" type="submit">Save</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
