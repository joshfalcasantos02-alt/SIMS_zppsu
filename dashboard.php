<?php
require __DIR__ . '/includes/bootstrap.php';
$user = require_login();
$pageTitle = 'Dashboard';

$cards = [];
$quickActions = [];

if ($user['role'] === 'student') {
    $student = get_student_for_user($pdo, (int) $user['id']);
    $studentId = (int) ($student['id'] ?? 0);
    $section = (string) ($student['section'] ?? '');

    $gradeCount = $pdo->prepare('SELECT COUNT(*) FROM grades g JOIN enrollments e ON e.id = g.enrollment_id WHERE e.student_id = ?');
    $gradeCount->execute([$studentId]);
    $scheduleCount = $pdo->prepare('SELECT COUNT(*) FROM schedules WHERE section = ?');
    $scheduleCount->execute([$section]);
    $requestCount = $pdo->prepare("SELECT COUNT(*) FROM document_requests WHERE student_id = ? AND status IN ('Pending', 'Processing')");
    $requestCount->execute([$studentId]);
    $enrollmentCount = $pdo->prepare('SELECT COUNT(*) FROM enrollments WHERE student_id = ?');
    $enrollmentCount->execute([$studentId]);

    $cards = [
        ['label' => 'Enrolled Subjects', 'value' => $enrollmentCount->fetchColumn(), 'icon' => 'book', 'sub' => 'Current enrollment'],
        ['label' => 'Grades Posted', 'value' => $gradeCount->fetchColumn(), 'icon' => 'grades', 'sub' => 'Available results'],
        ['label' => 'Weekly Classes', 'value' => $scheduleCount->fetchColumn(), 'icon' => 'schedule', 'sub' => 'For your section'],
        ['label' => 'Open Requests', 'value' => $requestCount->fetchColumn(), 'icon' => 'document', 'sub' => 'Pending or processing'],
    ];
    $quickActions = [
        ['href' => '/SIMS/student/grades.php', 'label' => 'View My Grades', 'class' => 'btn'],
        ['href' => '/SIMS/student/requests.php', 'label' => 'Request a Document', 'class' => 'btn btn-secondary'],
    ];
} elseif ($user['role'] === 'faculty') {
    $classCount = $pdo->prepare('SELECT COUNT(*) FROM schedules WHERE faculty_id = ?');
    $classCount->execute([(int) $user['id']]);
    $cards = [
        ['label' => 'Assigned Classes', 'value' => $classCount->fetchColumn(), 'icon' => 'book', 'sub' => 'Weekly sections'],
        ['label' => 'Students', 'value' => $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn(), 'icon' => 'users', 'sub' => 'Registered profiles'],
        ['label' => 'Subjects', 'value' => $pdo->query('SELECT COUNT(*) FROM subjects')->fetchColumn(), 'icon' => 'grades', 'sub' => 'Course catalog'],
    ];
    $quickActions = [
        ['href' => '/SIMS/faculty/classes.php', 'label' => 'My Classes', 'class' => 'btn btn-secondary'],
        ['href' => '/SIMS/faculty/grades.php', 'label' => 'Enter Grades', 'class' => 'btn'],
    ];
} elseif ($user['role'] === 'registrar') {
    $cards = [
        ['label' => 'Students', 'value' => $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn(), 'icon' => 'users', 'sub' => 'Registered profiles'],
        ['label' => 'Enrollments', 'value' => $pdo->query('SELECT COUNT(*) FROM enrollments')->fetchColumn(), 'icon' => 'book', 'sub' => 'Subject enlistments'],
        ['label' => 'Pending Requests', 'value' => $pdo->query("SELECT COUNT(*) FROM document_requests WHERE status = 'Pending'")->fetchColumn(), 'icon' => 'document', 'sub' => 'Awaiting action'],
    ];
    $quickActions = [
        ['href' => '/SIMS/registrar/enrollment.php', 'label' => 'Enroll Student', 'class' => 'btn btn-secondary'],
        ['href' => '/SIMS/registrar/requests.php', 'label' => 'Review Requests', 'class' => 'btn'],
    ];
} else {
    $cards = [
        ['label' => 'User Accounts', 'value' => $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(), 'icon' => 'users', 'sub' => 'All portal roles'],
        ['label' => 'Students', 'value' => $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn(), 'icon' => 'grades', 'sub' => 'Student records'],
        ['label' => 'Subjects', 'value' => $pdo->query('SELECT COUNT(*) FROM subjects')->fetchColumn(), 'icon' => 'book', 'sub' => 'Course catalog'],
        ['label' => 'Pending Requests', 'value' => $pdo->query("SELECT COUNT(*) FROM document_requests WHERE status = 'Pending'")->fetchColumn(), 'icon' => 'document', 'sub' => 'Awaiting action'],
    ];
    $quickActions = [
        ['href' => '/SIMS/admin/users.php', 'label' => 'Manage Users', 'class' => 'btn'],
        ['href' => '/SIMS/admin/calendar.php', 'label' => 'Edit Calendar', 'class' => 'btn btn-secondary'],
    ];
}

$events = $pdo->query('SELECT * FROM academic_calendar ORDER BY event_date LIMIT 5')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading">
    <div>
        <p>Student Information Management System</p>
        <h1>Welcome, <?= h($user['name']) ?></h1>
    </div>
    <div class="page-heading-actions">
        <?php foreach ($quickActions as $action): ?>
            <a class="<?= h($action['class']) ?>" href="<?= h($action['href']) ?>"><?= h($action['label']) ?></a>
        <?php endforeach; ?>
    </div>
</div>

<div class="cards">
    <?php foreach ($cards as $card): ?>
        <div class="card">
            <div class="card-top">
                <span class="card-label"><?= h($card['label']) ?></span>
                <span class="card-icon"><?= sims_icon($card['icon']) ?></span>
            </div>
            <strong class="tabular"><?= h((string) $card['value']) ?></strong>
            <span class="card-sub"><?= h($card['sub']) ?></span>
        </div>
    <?php endforeach; ?>
</div>

<div class="dashboard-grid">
    <?php if ($user['role'] === 'student'): ?>
        <?php
        $student = get_student_for_user($pdo, (int) $user['id']);
        $studentId = (int) ($student['id'] ?? 0);
        $gradeStmt = $pdo->prepare('
            SELECT sub.code, sub.title, g.grade, g.remarks
            FROM grades g
            JOIN enrollments e ON e.id = g.enrollment_id
            JOIN subjects sub ON sub.id = e.subject_id
            WHERE e.student_id = ?
            ORDER BY e.id DESC
            LIMIT 5
        ');
        $gradeStmt->execute([$studentId]);
        $recentGrades = $gradeStmt->fetchAll();
        ?>
        <section class="panel">
            <div class="panel-header">
                <div><h2>Recent Grades</h2><p>Your latest posted results</p></div>
                <a class="btn btn-secondary btn-sm" href="/SIMS/student/grades.php">View all</a>
            </div>
            <div class="table-wrapper responsive-table">
                <table>
                    <thead><tr><th scope="col">Subject</th><th scope="col">Grade</th><th scope="col">Remarks</th></tr></thead>
                    <tbody>
                    <?php if (!$recentGrades): ?>
                        <tr><td colspan="3" class="empty-cell"><div class="empty-state"><strong>No grades posted</strong>Your grades will appear here.</div></td></tr>
                    <?php else: ?>
                        <?php foreach ($recentGrades as $grade): ?>
                            <tr>
                                <td data-label="Subject"><strong><?= h($grade['code']) ?></strong> — <?= h($grade['title']) ?></td>
                                <td data-label="Grade" class="tabular"><?= h($grade['grade']) ?></td>
                                <td data-label="Remarks"><?= h($grade['remarks']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php elseif ($user['role'] === 'faculty'): ?>
        <?php
        $classStmt = $pdo->prepare('
            SELECT sc.*, sub.code, sub.title
            FROM schedules sc
            JOIN subjects sub ON sub.id = sc.subject_id
            WHERE sc.faculty_id = ?
            ORDER BY sc.day, sc.time_start
            LIMIT 5
        ');
        $classStmt->execute([(int) $user['id']]);
        $classes = $classStmt->fetchAll();
        ?>
        <section class="panel">
            <div class="panel-header">
                <div><h2>Teaching Schedule</h2><p>Your assigned classes</p></div>
                <a class="btn btn-secondary btn-sm" href="/SIMS/faculty/classes.php">View all</a>
            </div>
            <div class="table-wrapper responsive-table">
                <table>
                    <thead><tr><th scope="col">Subject</th><th scope="col">Section</th><th scope="col">Schedule</th><th scope="col">Room</th></tr></thead>
                    <tbody>
                    <?php if (!$classes): ?>
                        <tr><td colspan="4" class="empty-cell"><div class="empty-state"><strong>No classes assigned</strong></div></td></tr>
                    <?php else: ?>
                        <?php foreach ($classes as $class): ?>
                            <tr>
                                <td data-label="Subject"><strong><?= h($class['code']) ?></strong> — <?= h($class['title']) ?></td>
                                <td data-label="Section"><?= h($class['section']) ?></td>
                                <td data-label="Schedule"><?= h($class['day'] . ' ' . $class['time_start'] . '–' . $class['time_end']) ?></td>
                                <td data-label="Room"><?= h($class['room']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php elseif ($user['role'] === 'registrar'): ?>
        <section class="panel">
            <div class="panel-header">
                <div><h2>Registrar Tools</h2><p>Manage student records and enrollment</p></div>
            </div>
            <div class="page-heading-actions">
                <a class="btn" href="/SIMS/registrar/students.php">Student Directory</a>
                <a class="btn btn-secondary" href="/SIMS/registrar/reports.php">Reports</a>
            </div>
        </section>
    <?php else: ?>
        <?php
        $logs = $pdo->query('
            SELECT l.action, l.created_at, u.name
            FROM activity_logs l
            LEFT JOIN users u ON u.id = l.user_id
            ORDER BY l.created_at DESC
            LIMIT 5
        ')->fetchAll();
        ?>
        <section class="panel">
            <div class="panel-header">
                <div><h2>Recent Activity</h2><p>Latest system audit events</p></div>
                <a class="btn btn-secondary btn-sm" href="/SIMS/admin/activity.php">Full log</a>
            </div>
            <div class="table-wrapper responsive-table">
                <table>
                    <thead><tr><th scope="col">User</th><th scope="col">Action</th><th scope="col">When</th></tr></thead>
                    <tbody>
                    <?php if (!$logs): ?>
                        <tr><td colspan="3" class="empty-cell"><div class="empty-state"><strong>No activity recorded</strong></div></td></tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td data-label="User"><?= h($log['name'] ?? 'System') ?></td>
                                <td data-label="Action"><?= h($log['action']) ?></td>
                                <td data-label="When"><?= h(date('M j, g:i A', strtotime($log['created_at']))) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endif; ?>

    <section class="panel">
        <div class="panel-header">
            <div><h2>Academic Calendar</h2><p>Upcoming academic events</p></div>
            <?php if ($user['role'] === 'admin'): ?>
                <a class="btn btn-secondary btn-sm" href="/SIMS/admin/calendar.php">Edit calendar</a>
            <?php else: ?>
                <a class="btn btn-secondary btn-sm" href="/SIMS/student/calendar.php">Full calendar</a>
            <?php endif; ?>
        </div>
        <div class="table-wrapper responsive-table">
            <table>
                <thead><tr><th scope="col">Date</th><th scope="col">Event</th><th scope="col">Description</th></tr></thead>
                <tbody>
                <?php if (!$events): ?>
                    <tr><td colspan="3" class="empty-cell"><div class="empty-state"><strong>No events scheduled</strong></div></td></tr>
                <?php else: ?>
                    <?php foreach ($events as $event): ?>
                        <tr>
                            <td data-label="Date" class="tabular"><?= h(date('M j, Y', strtotime($event['event_date']))) ?></td>
                            <td data-label="Event"><strong><?= h($event['title']) ?></strong></td>
                            <td data-label="Description"><?= h($event['description']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
