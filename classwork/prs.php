<?php
require __DIR__ . '/common.php';
$title = 'Rock Paper Scissors';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork">
    <h1>Rock Paper Scissors</h1>
    <p>Your choice:</p>
    <form action="prs2.php" method="post">
        <p>
            <label><input type="radio" name="choice" value="0" required> Paper</label>
            <label><input type="radio" name="choice" value="1"> Rock</label>
            <label><input type="radio" name="choice" value="2"> Scissors</label>
        </p>
        <p><input type="submit" value="Play"></p>
    </form>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
