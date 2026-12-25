<?php
require __DIR__ . '/common.php';
$title = 'Advanced Coin Flipper';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork">
    <h1>Advanced Coin Flipper</h1>
    <?php
    // Each currency: name and the start of its image file names
    $currencies = [
        1 => ['Australian', ''],
        2 => ['Canadian', 'can_'],
        3 => ['Mexican Peso', 'mex_'],
        4 => ['Egyptian Pound', 'egypt_'],
    ];
    $currency = post_int('currency', 1, 4);
    $flips = post_int('flips', 1, 99);

    if ($currency === null || $flips === null) {
        echo '<p>Invalid input: please choose a currency and enter 1 to 99 flips.</p>';
    } else {
        [$name, $prefix] = $currencies[$currency];
        echo "<p>Currency = $name</p>\n";

        $heads = 0;
        $tails = 0;
        for ($i = 1; $i <= $flips; $i++) {
            if (mt_rand(0, 1) == 0) {
                $heads++;
                echo "<p>Flip #$i: Heads " . picture($prefix . 'heads.png', 'Heads') . "</p>\n";
            } else {
                $tails++;
                echo "<p>Flip #$i: Tails " . picture($prefix . 'tails.png', 'Tails') . "</p>\n";
            }
        }
        echo "<h2>Coin Flip Stats</h2>\n<p>Number of Heads = $heads<br>Number of Tails = $tails<br>"
            . '% of Heads = ' . round($heads / $flips * 100, 1) . '<br>'
            . '% of Tails = ' . round($tails / $flips * 100, 1) . '</p>';
    }
    ?>
    <p><a class="glow-button" href="flip.php"><span>Go back</span></a></p>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
