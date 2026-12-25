<?php
require __DIR__ . '/common.php';
$title = 'PHP Hello World';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork">
    <h1>PHP Hello World</h1>
    <?php
    echo '<p>Hello World!</p>';
    echo '<p>"Most good programmers do programming not because they expect to get paid
    or get adulation by the public, but because it is fun to program." - Linus Torvalds</p>';
    echo '<p>Today is ' . date("l n/j/Y g:i:s A") . '</p>';
    echo '<p>Go to <a href="https://www.w3schools.com/css/">W3 Schools CSS</a></p>';
    ?>
    <p><a class="glow-button" href="php1b.php"><span>Back to the PHP examples</span></a></p>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
