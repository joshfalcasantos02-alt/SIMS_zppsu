<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role(['student']);
$pageTitle = 'My Profile';

$stmt = $pdo->prepare('SELECT s.*, u.name, u.email FROM students s JOIN users u ON u.id = s.user_id WHERE s.user_id = ?');
$stmt->execute([(int) $_SESSION['user']['id']]);
$student = $stmt->fetch();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading">
    <div>
        <p>Student Record</p>
        <h1>My Profile</h1>
    </div>
</div>

<section class="panel">
    <?php if (!$student): ?>
        <div class="empty-state">
            <strong>Student profile not linked</strong>
            Please contact the Registrar's office to link your student record.
        </div>
    <?php else: ?>
        <?php $initials = strtoupper(substr(trim((string) $student['name']), 0, 1) ?: 'S'); ?>
        <div class="profile-banner">
            <div class="profile-avatar-lg" aria-hidden="true"><?= h($initials) ?></div>
            <div>
                <h2><?= h($student['name']) ?></h2>
                <p>Student No. <strong class="tabular"><?= h($student['student_number']) ?></strong> &middot; <?= h($student['section'] ?: 'Unassigned Section') ?></p>
            </div>
        </div>

        <dl class="detail-grid">
            <div class="detail-item">
                <dt>Full Name</dt>
                <dd><?= h($student['name']) ?></dd>
            </div>
            <div class="detail-item">
                <dt>Student Number</dt>
                <dd class="tabular"><?= h($student['student_number']) ?></dd>
            </div>
            <div class="detail-item">
                <dt>Email Address</dt>
                <dd><?= h($student['email']) ?></dd>
            </div>
            <div class="detail-item">
                <dt>Program / Course</dt>
                <dd><?= h($student['course']) ?></dd>
            </div>
            <div class="detail-item">
                <dt>Year Level</dt>
                <dd><?= h($student['year_level']) ?></dd>
            </div>
            <div class="detail-item">
                <dt>Section</dt>
                <dd><?= h($student['section'] ?: '—') ?></dd>
            </div>
        </dl>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
