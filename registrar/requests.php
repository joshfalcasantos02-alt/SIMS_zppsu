<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role(['registrar', 'admin']);
$pageTitle = 'Document Requests';

$allowedStatuses = ['Pending', 'Processing', 'Ready', 'Released', 'Rejected'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $status = (string) ($_POST['status'] ?? '');
    if ($id > 0 && in_array($status, $allowedStatuses, true)) {
        $stmt = $pdo->prepare('UPDATE document_requests SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
        log_activity($pdo, (int) $_SESSION['user']['id'], 'Updated document request status');
        set_flash('success', "Document request updated to \"{$status}\".");
    } else {
        set_flash('error', 'Invalid request or status.');
    }
    header('Location: /SIMS/registrar/requests.php');
    exit;
}

$rows = $pdo->query('SELECT r.*, u.name, s.student_number FROM document_requests r JOIN students s ON s.id = r.student_id JOIN users u ON u.id = s.user_id ORDER BY r.requested_at DESC')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading">
    <div>
        <p>Registrar Services</p>
        <h1>Document Requests</h1>
    </div>
</div>

<section class="panel" data-table-filter-target>
    <div class="panel-header">
        <div>
            <h2>Request Queue</h2>
            <p class="table-count" data-table-count></p>
        </div>
        <div class="panel-controls">
            <div class="filter-pills" role="group" aria-label="Filter by status">
                <button class="filter-pill" type="button" data-filter-status="all" aria-pressed="true">All</button>
                <?php foreach ($allowedStatuses as $st): ?>
                    <button class="filter-pill" type="button" data-filter-status="<?= h($st) ?>" aria-pressed="false"><?= h($st) ?></button>
                <?php endforeach; ?>
            </div>
            <label class="table-search">
                <span class="visually-hidden">Search document requests</span>
                <?= sims_icon('search') ?>
                <input type="search" placeholder="Search student or document..." data-table-search>
            </label>
        </div>
    </div>

    <div tabindex="0" role="region" aria-label="Document requests queue" class="table-wrapper responsive-table">
        <table>
            <thead>
                <tr>
                    <th scope="col">Student</th>
                    <th scope="col">Document</th>
                    <th scope="col">Purpose</th>
                    <th scope="col">Status</th>
                    <th scope="col">Update</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$rows): ?>
                <tr><td colspan="5" class="empty-cell"><div class="empty-state"><strong>No document requests</strong>Student document submissions will appear here.</div></td></tr>
            <?php else: ?>
                <?php foreach ($rows as $r): ?>
                    <tr data-row data-status="<?= h($r['status']) ?>">
                        <td data-label="Student">
                            <strong><?= h($r['name']) ?></strong><br>
                            <small class="tabular" style="color: var(--text-muted);"><?= h($r['student_number']) ?></small>
                        </td>
                        <td data-label="Document"><strong><?= h($r['document_type']) ?></strong></td>
                        <td data-label="Purpose"><?= h($r['purpose']) ?></td>
                        <td data-label="Status"><span class="status <?= h($r['status']) ?>"><?= h($r['status']) ?></span></td>
                        <td data-label="Update">
                            <form method="post" class="inline-form">
                                <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                                <label class="visually-hidden" for="req-status-<?= (int) $r['id'] ?>">Status for <?= h($r['name']) ?></label>
                                <select id="req-status-<?= (int) $r['id'] ?>" name="status">
                                    <?php foreach ($allowedStatuses as $st): ?>
                                        <option value="<?= h($st) ?>" <?= $r['status'] === $st ? 'selected' : '' ?>><?= h($st) ?></option>
                                    <?php endforeach; ?>
                                </select>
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
