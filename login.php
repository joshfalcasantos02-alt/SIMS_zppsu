<?php
require __DIR__ . '/includes/bootstrap.php';
if (!empty($_SESSION['user'])) {
    require_login();
    header('Location: /SIMS/dashboard.php');
    exit;
}

$error = '';
$selectedRole = (string) ($_POST['role'] ?? 'student');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([trim((string) $_POST['email'])]);
    $user = $stmt->fetch();
    if ($user && !empty($user['active']) && $user['role'] === $selectedRole && password_verify((string) $_POST['password'], $user['password'])) {
        unset($user['password']);
        $_SESSION['user'] = $user;
        log_activity($pdo, (int) $user['id'], 'Signed in');
        header('Location: /SIMS/dashboard.php');
        exit;
    }
    $error = 'The email, password, or selected user role is incorrect.';
}

$roles = [
    ['value' => 'student',   'label' => 'Student',       'desc' => 'Grades, schedules, requests & profile', 'email' => 'student@sims.local',   'icon' => 'user'],
    ['value' => 'faculty',   'label' => 'Faculty',       'desc' => 'Classes & student gradebook',           'email' => 'faculty@sims.local',   'icon' => 'book'],
    ['value' => 'registrar', 'label' => 'Registrar',     'desc' => 'Records, enrollment & reports',         'email' => 'registrar@sims.local', 'icon' => 'document'],
    ['value' => 'admin',     'label' => 'Administrator', 'desc' => 'Accounts, calendar & audit oversight',  'email' => 'admin@sims.local',     'icon' => 'shield'],
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <script>
        try {
            const saved = localStorage.getItem('color-scheme');
            if (saved === 'light' || saved === 'dark') {
                document.querySelector('meta[name="color-scheme"]').content = saved;
            }
        } catch (e) {}
    </script>
    <title>Sign in — SIMS</title>
    <link rel="stylesheet" href="/SIMS/assets/style.css">
</head>
<body class="login-page">
<main class="login-shell">
    <div class="login-topbar">
        <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch theme" aria-pressed="false">
            <span class="icon-sun"><?= sims_icon('sun') ?></span>
            <span class="icon-moon"><?= sims_icon('moon') ?></span>
        </button>
    </div>

    <div class="login-card">
        <div class="login-brand">
            <span class="brand-mark" aria-hidden="true">S</span>
            <div>
                <h1>Student Information Management System</h1>
                <p>Manage student records, courses, grades, schedules, and requests.</p>
            </div>
        </div>

        <form method="post" id="loginForm">
            <fieldset class="role-fieldset">
                <legend>Choose account type</legend>
                <p class="role-subtitle">Select the portal role you want to sign in with.</p>
                <div class="role-grid">
                    <?php foreach ($roles as $r): ?>
                        <?php $checked = ($selectedRole === $r['value']); ?>
                        <label class="role-option <?= $checked ? 'selected' : '' ?>">
                            <input
                                type="radio"
                                name="role"
                                value="<?= h($r['value']) ?>"
                                data-email="<?= h($r['email']) ?>"
                                <?= $checked ? 'checked' : '' ?>
                            >
                            <span class="role-icon"><?= sims_icon($r['icon']) ?></span>
                            <span class="role-copy">
                                <strong><?= h($r['label']) ?></strong>
                                <span><?= h($r['desc']) ?></span>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <?php if ($error): ?>
                <div class="alert" role="alert">
                    <?= sims_icon('alert') ?>
                    <span><?= h($error) ?></span>
                </div>
            <?php endif; ?>

            <div class="login-fields">
                <div class="field">
                    <label for="email">Email address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        autocomplete="username"
                        spellcheck="false"
                        enterkeyhint="next"
                        data-error="email-error"
                        value="<?= h((string) ($_POST['email'] ?? 'student@sims.local')) ?>"
                        placeholder="student@sims.local"
                        required
                    >
                    <div id="email-error" class="error-msg">Enter a valid email address (for example, student@sims.local).</div>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="password-wrap">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            autocomplete="current-password"
                            enterkeyhint="done"
                            data-error="password-error"
                            placeholder="Enter password"
                            required
                        >
                        <button
                            class="password-toggle"
                            type="button"
                            data-password-toggle
                            aria-label="Show password"
                            aria-pressed="false"
                        >
                            <span class="eye-open"><?= sims_icon('eye') ?></span>
                            <span class="eye-closed" hidden><?= sims_icon('eye-off') ?></span>
                        </button>
                    </div>
                    <div id="password-error" class="error-msg">Please enter your password to continue.</div>
                </div>

                <button class="primary" type="submit">Sign in</button>
            </div>
        </form>

        <p class="demo">Demo password: <code>password</code> &middot; Select a role card to fill its demo email</p>
    </div>
</main>

<script src="/SIMS/assets/app.js" defer></script>
<script>
const roleRadios = document.querySelectorAll('.role-option input[type="radio"]');
const emailInput = document.getElementById('email');
const demoEmails = new Set(Array.from(roleRadios, (r) => r.dataset.email));

roleRadios.forEach((radio) => {
    radio.addEventListener('change', () => {
        document.querySelectorAll('.role-option').forEach((item) => item.classList.remove('selected'));
        radio.closest('.role-option')?.classList.add('selected');
        if (!emailInput.value.trim() || demoEmails.has(emailInput.value.trim())) {
            emailInput.value = radio.dataset.email || '';
        }
    });
});
</script>
</body>
</html>
