<?php
require __DIR__ . '/common.php';
$title = 'Color Mixer';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork">
    <h1>Mixed Colors</h1>
    <?php
    // 0 red, 1 green, 2 blue
    $color1 = post_int('color1', 0, 2);
    $color2 = post_int('color2', 0, 2);

    function colorBox($color, $textColor)
    {
        echo "<div class=\"color-box\" style=\"background-color: $color; color: $textColor;\">"
            . ucfirst($color) . " is your mixed color</div>\n";
    }

    if ($color1 === null || $color2 === null) {
        echo '<p>Invalid input: please choose two colors.</p>';
    } elseif ($color1 == $color2) {
        colorBox(['red', 'green', 'blue'][$color1], 'white');
    } elseif ($color1 + $color2 == 1) {
        colorBox('yellow', 'black');  // red + green
    } elseif ($color1 + $color2 == 2) {
        colorBox('magenta', 'black'); // red + blue
    } else {
        colorBox('cyan', 'black');    // green + blue
    }
    ?>
    <p><a class="glow-button" href="color.php"><span>Go back</span></a></p>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
