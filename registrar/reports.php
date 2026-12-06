<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role(['registrar', 'admin']);
$pageTitle = 'Reports';

$cards = [
    ['label' => 'Students',         'value' => $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn(),                                   'icon' => 'users',    'sub' => 'Registered profiles'],
    ['label' => 'Subjects',         'value' => $pdo->query('SELECT COUNT(*) FROM subjects')->fetchColumn(),                                   'icon' => 'book',     'sub' => 'Available courses'],
    ['label' => 'Enrollments',      'value' => $pdo->query('SELECT COUNT(*) FROM enrollments')->fetchColumn(),                                'icon' => 'grades',   'sub' => 'Total enlistments'],
    ['label' => 'Pending Requests', 'value' => $pdo->query("SELECT COUNT(*) FROM document_requests WHERE status = 'Pending'")->fetchColumn(), 'icon' => 'document', 'sub' => 'Awaiting action'],
];

$byStatus = $pdo->query('SELECT status, COUNT(*) AS total FROM document_requests GROUP BY status ORDER BY total DESC')->fetchAll();
$bySubject = $pdo->query('SELECT sub.code, sub.title, COUNT(e.id) AS enrolled FROM subjects sub LEFT JOIN enrollments e ON e.subject_id = sub.id GROUP BY sub.id, sub.code, sub.title ORDER BY enrolled DESC, sub.code')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading">
    <div>
        <p>Data Summary</p>
        <h1>Reports</h1>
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
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2>Enrollments by Subject</h2>
                <p>Course load distribution</p>
            </div>
        </div>
        <div tabindex="0" role="region" aria-label="Enrollments by subject" class="table-wrapper responsive-table">
            <table>
                <thead><tr><th scope="col">Code</th><th scope="col">Subject</th><th scope="col">Enrolled</th></tr></thead>
                <tbody>
                <?php if (!$bySubject): ?>
                    <tr><td colspan="3" class="empty-cell"><div class="empty-state"><strong>No subjects found</strong></div></td></tr>
                <?php else: ?>
                    <?php foreach ($bySubject as $row): ?>
                        <tr>
                            <td data-label="Code"><strong><?= h($row['code']) ?></strong></td>
                            <td data-label="Subject"><?= h($row['title']) ?></td>
                            <td data-label="Enrolled" class="tabular"><strong><?= h((string) $row['enrolled']) ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2>Document Requests by Status</h2>
                <p>Service turnaround breakdown</p>
            </div>
        </div>
        <div tabindex="0" role="region" aria-label="Document requests by status" class="table-wrapper responsive-table">
            <table>
                <thead><tr><th scope="col">Status</th><th scope="col">Count</th></tr></thead>
                <tbody>
                <?php if (!$byStatus): ?>
                    <tr><td colspan="2" class="empty-cell"><div class="empty-state"><strong>No requests recorded</strong>Document request stats will appear here.</div></td></tr>
                <?php else: ?>
                    <?php foreach ($byStatus as $row): ?>
                        <tr>
                            <td data-label="Status"><span class="status <?= h($row['status']) ?>"><?= h($row['status']) ?></span></td>
                            <td data-label="Count" class="tabular"><strong><?= h((string) $row['total']) ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
