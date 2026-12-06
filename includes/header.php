<?php
$user = require_login();
$roleLabels = [
    'student'   => 'Student',
    'faculty'   => 'Faculty',
    'registrar' => 'Registrar',
    'admin'     => 'Administrator',
];
$roleLabel = $roleLabels[$user['role']] ?? ucfirst($user['role']);
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$docTitle = isset($pageTitle) && $pageTitle !== '' ? "{$pageTitle} — SIMS" : 'Student Information Management System';
$flash = get_flash();

$navGroups = [];
if ($user['role'] === 'student') {
    $navGroups = [
        'Student Menu' => [
            ['href' => '/SIMS/dashboard.php',             'label' => 'Dashboard',          'icon' => 'dashboard'],
            ['href' => '/SIMS/student/profile.php',  'label' => 'My Profile',        'icon' => 'user'],
            ['href' => '/SIMS/student/grades.php',   'label' => 'My Grades',         'icon' => 'grades'],
            ['href' => '/SIMS/student/schedule.php', 'label' => 'Class Schedule',    'icon' => 'schedule'],
            ['href' => '/SIMS/student/requests.php', 'label' => 'Document Requests', 'icon' => 'document'],
            ['href' => '/SIMS/student/calendar.php', 'label' => 'Academic Calendar', 'icon' => 'calendar'],
        ],
    ];
} elseif ($user['role'] === 'faculty') {
    $navGroups = [
        'Faculty Menu' => [
            ['href' => '/SIMS/dashboard.php',          'label' => 'Dashboard',         'icon' => 'dashboard'],
            ['href' => '/SIMS/faculty/classes.php',    'label' => 'My Classes',        'icon' => 'book'],
            ['href' => '/SIMS/faculty/grades.php',     'label' => 'Enter Grades',      'icon' => 'grades'],
            ['href' => '/SIMS/student/calendar.php',   'label' => 'Academic Calendar', 'icon' => 'calendar'],
        ],
    ];
} elseif ($user['role'] === 'registrar') {
    $navGroups = [
        'Registrar Menu' => [
            ['href' => '/SIMS/dashboard.php',            'label' => 'Dashboard',         'icon' => 'dashboard'],
            ['href' => '/SIMS/registrar/students.php',   'label' => 'Students',          'icon' => 'users'],
            ['href' => '/SIMS/registrar/enrollment.php', 'label' => 'Enrollment',        'icon' => 'book'],
            ['href' => '/SIMS/registrar/schedules.php',  'label' => 'Schedules',         'icon' => 'schedule'],
            ['href' => '/SIMS/registrar/requests.php',   'label' => 'Document Requests', 'icon' => 'document'],
            ['href' => '/SIMS/registrar/reports.php',    'label' => 'Reports',           'icon' => 'chart'],
        ],
    ];
} else {
    $navGroups = [
        'Administration' => [
            ['href' => '/SIMS/dashboard.php',      'label' => 'Dashboard',         'icon' => 'dashboard'],
            ['href' => '/SIMS/admin/users.php',    'label' => 'User Accounts',     'icon' => 'users'],
            ['href' => '/SIMS/admin/calendar.php', 'label' => 'Academic Calendar', 'icon' => 'calendar'],
            ['href' => '/SIMS/admin/activity.php', 'label' => 'Activity Logs',     'icon' => 'activity'],
        ],
        'Registrar' => [
            ['href' => '/SIMS/registrar/students.php',   'label' => 'Students',          'icon' => 'users'],
            ['href' => '/SIMS/registrar/enrollment.php', 'label' => 'Enrollment',        'icon' => 'book'],
            ['href' => '/SIMS/registrar/requests.php',   'label' => 'Document Requests', 'icon' => 'document'],
            ['href' => '/SIMS/registrar/reports.php',    'label' => 'Reports',           'icon' => 'chart'],
        ],
    ];
}

$initials = strtoupper(substr(trim((string) $user['name']), 0, 1) ?: 'U');
$renderNavGroups = static function (array $groups, string $currentScript): string {
    $html = '';
    foreach ($groups as $groupTitle => $items) {
        $html .= '<p class="nav-section-label">' . h($groupTitle) . '</p><ul class="nav-list">';
        foreach ($items as $item) {
            $isCurrent = $currentScript === $item['href'];
            $attr = $isCurrent ? ' aria-current="page"' : '';
            $html .= '<li><a class="nav-link" href="' . h($item['href']) . '"' . $attr . '>'
                . sims_icon($item['icon'])
                . '<span>' . h($item['label']) . '</span></a></li>';
        }
        $html .= '</ul>';
    }
    return $html;
};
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
    <title><?= h($docTitle) ?></title>
    <link rel="stylesheet" href="/SIMS/assets/style.css">
</head>
<body>
<a href="#main-content" class="skip-link visually-hidden">Skip to main content</a>

<div class="app-shell">
    <aside class="sidebar" aria-label="Sidebar">
        <a class="brand" href="/SIMS/dashboard.php">
            <span class="brand-mark" aria-hidden="true">S</span>
            <div class="brand-text">
                <strong>SIMS</strong>
                <small>Student Information System</small>
            </div>
        </a>

        <nav aria-label="Primary">
            <?= $renderNavGroups($navGroups, $scriptName) ?>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="avatar" aria-hidden="true"><?= h($initials) ?></div>
                <div class="sidebar-user-meta">
                    <strong><?= h($user['name']) ?></strong>
                    <span><?= h($roleLabel) ?></span>
                </div>
            </div>
            <a class="logout" href="/SIMS/logout.php">
                <?= sims_icon('logout') ?>
                <span>Sign out</span>
            </a>
        </div>
    </aside>

    <dialog class="mobile-drawer" id="mobile-drawer" aria-label="Navigation menu">
        <div class="mobile-drawer-sheet">
            <div class="mobile-drawer-head">
                <a class="brand" href="/SIMS/dashboard.php">
                    <span class="brand-mark" aria-hidden="true">S</span>
                    <div class="brand-text">
                        <strong>SIMS</strong>
                        <small><?= h($roleLabel) ?> Portal</small>
                    </div>
                </a>
                <button class="drawer-close" id="drawer-close" type="button" aria-label="Close navigation menu" autofocus>
                    <?= sims_icon('close') ?>
                </button>
            </div>

            <nav aria-label="Mobile navigation">
                <?= $renderNavGroups($navGroups, $scriptName) ?>
            </nav>

            <div class="sidebar-footer">
                <div class="sidebar-user">
                    <div class="avatar" aria-hidden="true"><?= h($initials) ?></div>
                    <div class="sidebar-user-meta">
                        <strong><?= h($user['name']) ?></strong>
                        <span><?= h($roleLabel) ?></span>
                    </div>
                </div>
                <a class="logout" href="/SIMS/logout.php">
                    <?= sims_icon('logout') ?>
                    <span>Sign out</span>
                </a>
            </div>
        </div>
    </dialog>

    <div class="app-main">
        <header class="topbar">
            <div class="topbar-left">
                <button
                    class="menu-toggle"
                    id="drawer-open"
                    type="button"
                    aria-label="Open navigation menu"
                    aria-expanded="false"
                    aria-controls="mobile-drawer"
                >
                    <?= sims_icon('menu') ?>
                </button>
                <div class="topbar-portal">
                    <strong><?= h($roleLabel) ?> Portal</strong>
                    <span class="term-pill">Student Information System</span>
                </div>
            </div>

            <div class="topbar-right">
                <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch theme" aria-pressed="false">
                    <span class="icon-sun"><?= sims_icon('sun') ?></span>
                    <span class="icon-moon"><?= sims_icon('moon') ?></span>
                </button>
                <div class="user-chip">
                    <div class="user-chip-info">
                        <strong><?= h($user['name']) ?></strong>
                        <small><?= h($user['email']) ?></small>
                    </div>
                    <div class="avatar" aria-hidden="true"><?= h($initials) ?></div>
                </div>
            </div>
        </header>

        <main class="content" id="main-content" tabindex="-1">
            <?php if ($flash): ?>
                <div class="flash-banner <?= h($flash['type']) ?>" role="status">
                    <div class="flash-banner-body">
                        <?= sims_icon($flash['type'] === 'error' ? 'alert' : 'check') ?>
                        <span><?= h($flash['message']) ?></span>
                    </div>
                    <button class="flash-close" type="button" data-flash-close aria-label="Dismiss notification">&times;</button>
                </div>
            <?php endif; ?>
