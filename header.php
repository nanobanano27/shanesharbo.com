<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?php echo htmlspecialchars($title ?? 'Shane Sharbo'); ?></title>
    <link rel="stylesheet" href="/style.css?v=<?php echo filemtime(__DIR__ . '/style.css'); ?>">
</head>
<body>

<header class="site-header">
    <a class="site-name" href="/index.php">Shane Sharbo</a>
    <nav aria-label="Main menu">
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
        </ul>
    </nav>
</header>
