<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role(['student', 'faculty']);
$pageTitle = 'Academic Calendar';

$events = $pdo->query('SELECT * FROM academic_calendar ORDER BY event_date')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading">
    <div>
        <p>School Year 2025–2026</p>
        <h1>Academic Calendar</h1>
    </div>
</div>

<section class="panel" data-table-filter-target>
    <div class="panel-header">
        <div>
            <h2>Scheduled Events</h2>
            <p class="table-count" data-table-count></p>
        </div>
        <div class="panel-controls">
            <label class="table-search">
                <span class="visually-hidden">Search events</span>
                <?= sims_icon('search') ?>
                <input type="search" placeholder="Search events..." data-table-search>
            </label>
        </div>
    </div>

    <div tabindex="0" role="region" aria-label="Academic calendar events" class="table-wrapper responsive-table">
        <table>
            <thead>
                <tr>
                    <th scope="col">Date</th>
                    <th scope="col">Event</th>
                    <th scope="col">Description</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$events): ?>
                <tr><td colspan="3" class="empty-cell"><div class="empty-state"><strong>No events scheduled</strong>Academic calendar dates will appear here once posted.</div></td></tr>
            <?php else: ?>
                <?php foreach ($events as $e): ?>
                    <?php $ts = strtotime($e['event_date']); ?>
                    <tr data-row>
                        <td data-label="Date">
                            <span class="date-chip">
                                <span class="date-badge" aria-hidden="true">
                                    <small><?= h(date('M', $ts)) ?></small>
                                    <strong><?= h(date('j', $ts)) ?></strong>
                                </span>
                                <span><?= h(date('F j, Y', $ts)) ?></span>
                            </span>
                        </td>
                        <td data-label="Event"><strong><?= h($e['title']) ?></strong></td>
                        <td data-label="Description"><?= h($e['description'] ?: '—') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
