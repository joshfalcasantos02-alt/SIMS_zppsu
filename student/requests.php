<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role(['student']);
$pageTitle = 'Document Requests';

$stmt = $pdo->prepare('SELECT id FROM students WHERE user_id = ?');
$stmt->execute([(int) $_SESSION['user']['id']]);
$sid = (int) $stmt->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $docType = trim((string) ($_POST['document_type'] ?? ''));
    $purpose = trim((string) ($_POST['purpose'] ?? ''));
    if ($sid > 0 && $docType !== '' && $purpose !== '') {
        $ins = $pdo->prepare('INSERT INTO document_requests(student_id, document_type, purpose) VALUES (?, ?, ?)');
        $ins->execute([$sid, $docType, $purpose]);
        log_activity($pdo, (int) $_SESSION['user']['id'], 'Submitted document request');
        set_flash('success', "Request for \"{$docType}\" has been submitted.");
    } else {
        set_flash('error', 'Please select a document type and provide a purpose.');
    }
    header('Location: /SIMS/student/requests.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM document_requests WHERE student_id = ? ORDER BY requested_at DESC');
$stmt->execute([$sid]);
$requests = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading">
    <div>
        <p>Registrar Services</p>
        <h1>Document Requests</h1>
    </div>
</div>

<section class="panel">
    <div class="panel-header">
        <div>
            <h2>New Request</h2>
            <p>Submit an official document request to the Registrar</p>
        </div>
    </div>
    <form method="post" class="form-grid">
        <div class="field">
            <label for="document_type">Document type</label>
            <select id="document_type" name="document_type">
                <option>Certificate of Enrollment</option>
                <option>Good Moral Certificate</option>
                <option>Transcript of Records</option>
                <option>Certificate of Grades</option>
            </select>
        </div>
        <div class="field">
            <label for="purpose">Purpose</label>
            <input
                id="purpose"
                name="purpose"
                placeholder="e.g., Scholarship renewal, internship requirement"
                data-error="purpose-error"
                required
            >
            <div id="purpose-error" class="error-msg">Please enter the purpose for this document request.</div>
        </div>
        <div>
            <button class="btn" type="submit">Submit Request</button>
        </div>
    </form>
</section>

<section class="panel" data-table-filter-target>
    <div class="panel-header">
        <div>
            <h2>Request History</h2>
            <p class="table-count" data-table-count></p>
        </div>
        <div class="panel-controls">
            <label class="table-search">
                <span class="visually-hidden">Search requests</span>
                <?= sims_icon('search') ?>
                <input type="search" placeholder="Search document or status..." data-table-search>
            </label>
        </div>
    </div>

    <div tabindex="0" role="region" aria-label="Document request history" class="table-wrapper responsive-table">
        <table>
            <thead>
                <tr>
                    <th scope="col">Document</th>
                    <th scope="col">Purpose</th>
                    <th scope="col">Status</th>
                    <th scope="col">Requested</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$requests): ?>
                <tr><td colspan="4" class="empty-cell"><div class="empty-state"><strong>No document requests yet</strong>Use the form above to submit your first request.</div></td></tr>
            <?php else: ?>
                <?php foreach ($requests as $r): ?>
                    <tr data-row data-status="<?= h($r['status']) ?>">
                        <td data-label="Document"><strong><?= h($r['document_type']) ?></strong></td>
                        <td data-label="Purpose"><?= h($r['purpose']) ?></td>
                        <td data-label="Status"><span class="status <?= h($r['status']) ?>"><?= h($r['status']) ?></span></td>
                        <td data-label="Requested" class="tabular"><?= h(date('M j, Y', strtotime($r['requested_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
