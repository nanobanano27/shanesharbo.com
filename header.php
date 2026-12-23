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
    <button type="button" class="menu-toggle" aria-expanded="false" aria-controls="left-menu" aria-label="On this page">&#9776;</button>
    <a class="site-name" href="/index.php">Shane Sharbo</a>
    <button type="button" class="menu-toggle" aria-expanded="false" aria-controls="main-menu">Menu</button>
    <nav id="main-menu" class="main-menu" aria-label="Main menu">
        <ul class="menu">
            <li>
                <a href="#">Class Projects</a>
                <ul class="dropdown">
                    <li><a href="/classwork/methodologies.php">Web Methodologies</a></li>
                    <li><a href="/classwork/jsquiz.php">Methodologies Quiz</a></li>
                    <li><a href="/classwork/php1b.php">Basic PHP Examples</a></li>
                    <li><a href="/classwork/php2.php">Intermediate PHP</a></li>
                    <li><a href="/classwork/voice.php">Voice to Text</a></li>
                    <li><a href="/classwork/tuition.php">Tuition Calculator</a></li>
                    <li><a href="/classwork/grade.php">Grade Calculator</a></li>
                    <li><a href="/classwork/prs.php">Rock Paper Scissors</a></li>
                    <li><a href="/classwork/color.php">Color Mixer</a></li>
                    <li><a href="/classwork/coin.php">Coin Flipper</a></li>
                    <li><a href="/classwork/flip.php">Advanced Coin Flipper</a></li>
                </ul>
            </li>
            <li>
                <a href="#">Personal Projects</a>
                <ul class="dropdown">
                    <li><a href="/personal/blackjack.php">Blackjack</a></li>
                    <li><a href="#">Link 2</a></li>
                    <li><a href="#">Link 3</a></li>
                </ul>
            </li>
            <li>
                <a href="#">Socials</a>
                <ul class="dropdown">
                    <li><a href="https://github.com/nanobanano27">GitHub</a></li>
                </ul>
            </li>
            <li><a href="/blog/index.html">Blog</a></li>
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
