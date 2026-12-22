<?php
$title = 'Shane Sharbo';
date_default_timezone_set('America/New_York');
include __DIR__ . '/header.php';
include __DIR__ . '/leftmenu.php';
?>

<main>
    <h1>Shane Sharbo</h1>
    <p><a href="resume.php">View my resume</a></p>
    <p><a href="https://github.com/nanobanano27">View my GitHub</a></p>
    <p>
    <?php
    echo date('m/d/Y H:i');
    ?>
    </p>
</main>

<?php include __DIR__ . '/footer.php'; ?>
