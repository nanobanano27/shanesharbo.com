<?php require_once __DIR__ . '/menu.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="theme-color" content="#1b2a49">
    <meta name="robots" content="noindex">
    <title><?php echo htmlspecialchars($title ?? 'Shane Sharbo'); ?></title>
    <link rel="stylesheet" href="/style.css?v=<?php echo filemtime(__DIR__ . '/style.css'); ?>">
</head>
<body>

<header class="site-header">
    <button type="button" class="menu-toggle glow-button" aria-expanded="false" aria-controls="left-menu" aria-label="On this page"><span>&#9776;</span></button>
    <a class="site-name" href="/index.php">Shane Sharbo</a>
    <button type="button" class="menu-toggle glow-button" aria-expanded="false" aria-controls="main-menu"><span>Menu</span></button>
    <nav id="main-menu" class="main-menu" aria-label="Main menu">
        <ul class="menu">
            <?php /* The tabs and links are listed in menu.php */ ?>
            <?php foreach ($menu as $tabName => $tabLinks): ?>
            <li>
                <?php echo menu_button($tabName, tab_url($tabName, $tabLinks)), "\n"; ?>
                <?php if (is_array($tabLinks)): ?>
                <ul class="dropdown">
                    <?php foreach ($tabLinks as $linkName => $link): ?>
                    <li><a href="<?php echo htmlspecialchars(link_parts($link)[0]); ?>"><?php echo htmlspecialchars($linkName); ?></a></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>
<div class="menu-backdrop"></div>
<script>
    // Small screens: the two header buttons open and close the side menu and the main menu
    (function () {
        const toggles = document.querySelectorAll('.menu-toggle');

        // Opens the menu for this button and closes the other one. Pass null to close both.
        function openMenu(active) {
            toggles.forEach(function (toggle) {
                const open = toggle === active;
                toggle.setAttribute('aria-expanded', open);
                document.getElementById(toggle.getAttribute('aria-controls'))?.classList.toggle('open', open);
            });
            document.body.classList.toggle('menu-open', active !== null);
        }

        document.addEventListener('click', function (event) {
            const toggle = event.target.closest('.menu-toggle');
            if (toggle) {
                openMenu(toggle.getAttribute('aria-expanded') === 'true' ? null : toggle);
            } else if (event.target.closest('.menu-backdrop, .left-menu a, .main-menu a')) {
                openMenu(null);
            }
        });

        document.addEventListener('keydown', function (event) {
            const active = document.querySelector('.menu-toggle[aria-expanded="true"]');
            if (event.key === 'Escape' && active) {
                openMenu(null);
                active.focus();
            }
        });
    })();
</script>
