<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role(['admin']);
$pageTitle = 'Academic Calendar';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim((string) ($_POST['title'] ?? ''));
    $eventDate = (string) ($_POST['event_date'] ?? '');
    $description = trim((string) ($_POST['description'] ?? ''));
    if ($title !== '' && $eventDate !== '') {
        $stmt = $pdo->prepare('INSERT INTO academic_calendar(title, event_date, description) VALUES (?, ?, ?)');
        $stmt->execute([$title, $eventDate, $description]);
        log_activity($pdo, (int) $_SESSION['user']['id'], 'Added an academic calendar event');
        set_flash('success', "Calendar event \"{$title}\" added.");
    } else {
        set_flash('error', 'Please enter an event title and date.');
    }
    header('Location: /SIMS/admin/calendar.php');
    exit;
}

$events = $pdo->query('SELECT * FROM academic_calendar ORDER BY event_date')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading">
    <div>
        <p>School Year Calendar</p>
        <h1>Academic Calendar</h1>
    </div>
</div>

<section class="panel">
    <div class="panel-header">
        <div>
            <h2>Add Event</h2>
            <p>Publish an important academic date for all portals</p>
        </div>
    </div>
    <form method="post" class="form-grid">
        <div class="field">
            <label for="event-title">Event Title</label>
            <input id="event-title" name="title" placeholder="e.g., Enrollment Period" required>
        </div>
        <div class="field">
            <label for="event-date">Date</label>
            <input id="event-date" name="event_date" type="date" required>
        </div>
        <div class="field">
            <label for="event-desc">Description</label>
            <input id="event-desc" name="description" placeholder="Optional details">
        </div>
        <div>
            <button class="btn" type="submit">Add Event</button>
        </div>
    </form>
</section>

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
                <tr><td colspan="3" class="empty-cell"><div class="empty-state"><strong>No events yet</strong>Add an academic calendar event above.</div></td></tr>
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
