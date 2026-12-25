<?php
require __DIR__ . '/common.php';
$title = 'HFCC Tuition Calculator';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork">
    <h1>HFCC Tuition Calculator</h1>
    <?php
    // Each residency: name, cost per 100-200 credit, cost per 300-400 credit
    $rates = [
        1 => ['In-District', 119, 200],
        2 => ['Out-of-District', 208, 265],
        3 => ['Out-of-State', 301, 350],
        4 => ['International', 301, 350],
    ];
    $residency = post_int('residency', 1, 4);
    // A blank box counts as 0 credit hours
    $lower = ($_POST['lower'] ?? '') === '' ? 0 : post_int('lower', 0, 25);
    $upper = ($_POST['upper'] ?? '') === '' ? 0 : post_int('upper', 0, 25);

    if ($residency === null || $lower === null || $upper === null) {
        echo '<p>Invalid input: credit hours must be from 0 to 25.</p>';
    } elseif ($lower + $upper == 0) {
        echo '<p>Invalid input: you must enter at least 1 credit hour.</p>';
    } else {
        [$name, $lowerRate, $upperRate] = $rates[$residency];
        // $24 per credit hour in fees, plus $110
        $tuition = $lower * $lowerRate + $upper * $upperRate + ($lower + $upper) * 24 + 110;

        echo "<p>Total $name tuition cost for $lower 100-200 credit hours and $upper 300-400 credit hours is:</p>"
            . '<p><strong>$' . number_format($tuition, 2) . '</strong></p>';

        if (($_POST['faid'] ?? '') === 'y') {
            echo '<h2>Helpful web resources</h2>'
                . '<p><a class="glow-button" href="https://www.hfcc.edu/financial-aid"><span>HFCC Financial Aid</span></a></p>';
        }
    }
    ?>
    <p><a class="glow-button" href="tuition.php"><span>Go back</span></a></p>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
