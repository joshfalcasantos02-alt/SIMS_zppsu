<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role(['admin']);
$pageTitle = 'User Accounts';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $role = (string) ($_POST['role'] ?? 'student');
    $validRoles = ['student', 'faculty', 'registrar', 'admin'];

    if ($name !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $password !== '' && in_array($role, $validRoles, true)) {
        $dup = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $dup->execute([$email]);
        if ($dup->fetch()) {
            set_flash('error', "An account with email \"{$email}\" already exists.");
        } else {
            $stmt = $pdo->prepare('INSERT INTO users(name, email, password, role) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
            log_activity($pdo, (int) $_SESSION['user']['id'], 'Created a user account');
            set_flash('success', "Account created for {$name} ({$role}).");
        }
    } else {
        set_flash('error', 'Please provide a valid name, email, password, and role.');
    }
    header('Location: /SIMS/admin/users.php');
    exit;
}

$users = $pdo->query('SELECT * FROM users ORDER BY name')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading">
    <div>
        <p>Access Management</p>
        <h1>User Accounts</h1>
    </div>
</div>

<section class="panel">
    <div class="panel-header">
        <div>
            <h2>Create Account</h2>
            <p>Provision portal access for students, faculty, registrars, or administrators</p>
        </div>
    </div>
    <form method="post" class="form-grid">
        <div class="field">
            <label for="user-name">Full Name</label>
            <input id="user-name" name="name" autocomplete="name" placeholder="e.g., Juan Dela Cruz" required>
        </div>
        <div class="field">
            <label for="user-email">Email Address</label>
            <input id="user-email" name="email" type="email" autocomplete="email" spellcheck="false" placeholder="user@sims.local" required>
        </div>
        <div class="field">
            <label for="user-password">Temporary Password</label>
            <div class="password-wrap">
                <input id="user-password" name="password" type="password" autocomplete="new-password" placeholder="Enter initial password" required>
                <button class="password-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false">
                    <span class="eye-open"><?= sims_icon('eye') ?></span>
                    <span class="eye-closed" hidden><?= sims_icon('eye-off') ?></span>
                </button>
            </div>
        </div>
        <div class="field">
            <label for="user-role">Role</label>
            <select id="user-role" name="role">
                <option value="student">Student</option>
                <option value="faculty">Faculty</option>
                <option value="registrar">Registrar</option>
                <option value="admin">Administrator</option>
            </select>
        </div>
        <div>
            <button class="btn" type="submit">Create Account</button>
        </div>
    </form>
</section>

<section class="panel" data-table-filter-target>
    <div class="panel-header">
        <div>
            <h2>Registered Users</h2>
            <p class="table-count" data-table-count></p>
        </div>
        <div class="panel-controls">
            <div class="filter-pills" role="group" aria-label="Filter by role">
                <button class="filter-pill" type="button" data-filter-status="all" aria-pressed="true">All</button>
                <button class="filter-pill" type="button" data-filter-status="student" aria-pressed="false">Student</button>
                <button class="filter-pill" type="button" data-filter-status="faculty" aria-pressed="false">Faculty</button>
                <button class="filter-pill" type="button" data-filter-status="registrar" aria-pressed="false">Registrar</button>
                <button class="filter-pill" type="button" data-filter-status="admin" aria-pressed="false">Admin</button>
            </div>
            <label class="table-search">
                <span class="visually-hidden">Search users</span>
                <?= sims_icon('search') ?>
                <input type="search" placeholder="Search name or email..." data-table-search>
            </label>
        </div>
    </div>

    <div tabindex="0" role="region" aria-label="User accounts table" class="table-wrapper responsive-table">
        <table>
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Role</th>
                    <th scope="col">Status</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$users): ?>
                <tr><td colspan="4" class="empty-cell"><div class="empty-state"><strong>No users found</strong></div></td></tr>
            <?php else: ?>
                <?php foreach ($users as $u): ?>
                    <?php
                    $roleText = ucfirst($u['role']);
                    $statusText = $u['active'] ? 'Active' : 'Inactive';
                    ?>
                    <tr data-row data-status="<?= h($u['role']) ?>">
                        <td data-label="Name"><strong><?= h($u['name']) ?></strong></td>
                        <td data-label="Email"><?= h($u['email']) ?></td>
                        <td data-label="Role"><span class="status <?= h($roleText) ?>"><?= h($roleText) ?></span></td>
                        <td data-label="Status"><span class="status <?= h($statusText) ?>"><?= h($statusText) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
