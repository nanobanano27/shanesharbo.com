<?php
$title = 'Shane Sharbo';
date_default_timezone_set('America/New_York');

// Greeting that fits the time of day here in Michigan
$hour = (int) date('G');
$greeting = $hour < 5 ? 'Up late?' : ($hour < 12 ? 'Good morning!' : ($hour < 18 ? 'Good afternoon!' : 'Good evening!'));

include __DIR__ . '/header.php';
include __DIR__ . '/leftmenu.php';
?>

<main class="home">
    <section class="hero">
        <p class="hero-greeting"><?php echo $greeting; ?> Welcome to my site.</p>
        <h1>I'm Shane Sharbo</h1>
        <p>Computer Science student, home server tinkerer and fixer of things with screws.</p>
        <p class="pill-buttons">
            <a class="glow-button" href="/resume.php"><span>View my resume</span></a>
            <a class="glow-button" href="https://github.com/nanobanano27"><span>View my GitHub</span></a>
            <a class="glow-button" href="https://www.linkedin.com/in/shane-sharbo-254944164"><span>View my LinkedIn</span></a>
            <a class="glow-button" href="/contact.php"><span>Say hello</span></a>
        </p>
        <p class="hero-time">It's <?php echo date('g:i A'); ?> in Michigan</p>
    </section>

    <section>
        <h2>Take a Look Around</h2>
        <?php /* The same tabs as the header, from menu.php */ ?>
        <div class="pill-buttons">
            <?php foreach ($menu as $tabName => $tabLinks): ?>
            <?php echo menu_button($tabName, tab_url($tabName, $tabLinks)), "\n"; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="about">
        <h2>About Me</h2>
        <p>I'm from Michigan, and I like taking things apart to see how they work. Most of the time I even get them back together.</p>
        <ul>
            <li><strong>By day:</strong> I work in a greenhouse, where I look after both the plants and the network.</li>
            <li><strong>By night:</strong> I tinker with a home server I built from new and used parts. This site is running on it right now.</li>
            <li><strong>Past lives:</strong> tire changer, house remodeler, front end manager and museum money counter.</li>
            <li><strong>Up next:</strong> my first full-time IT job.</li>
        </ul>
    </section>
</main>

<?php include __DIR__ . '/footer.php'; ?>
