<?php
require __DIR__ . '/common.php';
$title = 'Coin Flipper';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork">
    <h1>Coin Flipper</h1>
    <?php
    $heads = 0;
    $tails = 0;
    for ($i = 1; $i <= 20; $i++) {
        if (mt_rand(0, 1) == 0) {
            $heads++;
            echo "<p>Flip #$i: Heads " . picture('heads.png', 'Heads') . "</p>\n";
        } else {
            $tails++;
            echo "<p>Flip #$i: Tails " . picture('tails.png', 'Tails') . "</p>\n";
        }
    }
    ?>
    <h2>Coin Flip Stats</h2>
    <p>
        Number of Heads = <?= $heads ?><br>
        Number of Tails = <?= $tails ?><br>
        % of Heads = <?= $heads / 20 * 100 ?><br>
        % of Tails = <?= $tails / 20 * 100 ?>
    </p>
    <p><a class="glow-button" href="coin.php"><span>Flip again</span></a></p>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
