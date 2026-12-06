<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role(['admin']);
$pageTitle = 'Activity Logs';

$logs = $pdo->query('SELECT l.*, u.name, u.role FROM activity_logs l LEFT JOIN users u ON u.id = l.user_id ORDER BY l.created_at DESC LIMIT 200')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading">
    <div>
        <p>System Audit</p>
        <h1>Activity Logs</h1>
    </div>
</div>

<section class="panel" data-table-filter-target>
    <div class="panel-header">
        <div>
            <h2>Recent Events</h2>
            <p class="table-count" data-table-count></p>
        </div>
        <div class="panel-controls">
            <label class="table-search">
                <span class="visually-hidden">Search activity logs</span>
                <?= sims_icon('search') ?>
                <input type="search" placeholder="Search user, role, or action..." data-table-search>
            </label>
        </div>
    </div>

    <div tabindex="0" role="region" aria-label="Activity logs table" class="table-wrapper responsive-table">
        <table>
            <thead>
                <tr>
                    <th scope="col">User</th>
                    <th scope="col">Role</th>
                    <th scope="col">Action</th>
                    <th scope="col">Date &amp; Time</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$logs): ?>
                <tr><td colspan="4" class="empty-cell"><div class="empty-state"><strong>No activity recorded yet</strong>Sign-ins and updates will appear here.</div></td></tr>
            <?php else: ?>
                <?php foreach ($logs as $l): ?>
                    <?php $roleText = !empty($l['role']) ? ucfirst($l['role']) : 'System'; ?>
                    <tr data-row>
                        <td data-label="User"><strong><?= h($l['name'] ?? 'System') ?></strong></td>
                        <td data-label="Role"><span class="status <?= h($roleText) ?>"><?= h($roleText) ?></span></td>
                        <td data-label="Action"><?= h($l['action']) ?></td>
                        <td data-label="Date & Time" class="tabular"><?= h(date('M j, Y · g:i A', strtotime($l['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
