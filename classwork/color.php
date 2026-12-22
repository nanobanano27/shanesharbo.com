<?php
require __DIR__ . '/common.php';
$title = 'Color Mixer';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork">
    <h1>Color Mixer</h1>
    <p>Choose two colors to mix (primary colors only):</p>
    <form action="color2.php" method="post">
        <p>
            <label><input type="radio" name="color1" value="0" required> Red</label>
            <label><input type="radio" name="color1" value="1"> Green</label>
            <label><input type="radio" name="color1" value="2"> Blue</label>
        </p>
        <p>
            <label><input type="radio" name="color2" value="0" required> Red</label>
            <label><input type="radio" name="color2" value="1"> Green</label>
            <label><input type="radio" name="color2" value="2"> Blue</label>
        </p>
        <p><input type="submit" value="Mix"></p>
    </form>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
