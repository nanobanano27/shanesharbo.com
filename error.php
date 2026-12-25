<?php
// The page for missing (404) and blocked (403) pages. Apache shows it through its ErrorDocument
// setting in /etc/apache2/conf-available/site-errors.conf, and tab.php uses it too.
$status = (int) ($_SERVER['REDIRECT_STATUS'] ?? 404) === 403 ? 403 : 404;
http_response_code($status);

$title = $status === 403 ? 'No Entry' : 'Page Not Found';
include __DIR__ . '/header.php';
include __DIR__ . '/leftmenu.php';
?>

<main class="error-page">
    <p class="error-code" aria-hidden="true"><?php echo $status; ?></p>
    <h1><?php echo $title; ?></h1>
    <?php if ($status === 403): ?>
    <p>This part of the site is not open to visitors.</p>
    <?php else: ?>
    <p>I like taking things apart, and most of the time I even get them back together.<br>
        This page might be the exception. It may also have moved, or the address has a typo.</p>
    <?php endif; ?>
    <h2>Try One of These</h2>
    <div class="pill-buttons">
        <?php echo menu_button('Home', '/index.php'), "\n"; ?>
        <?php foreach ($menu as $tabName => $tabLinks): ?>
        <?php echo menu_button($tabName, tab_url($tabName, $tabLinks)), "\n"; ?>
        <?php endforeach; ?>
    </div>
</main>

<?php include __DIR__ . '/footer.php'; ?>
