<?php
require __DIR__ . '/common.php';
$title = 'Advanced Coin Flipper';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork">
    <h1>Advanced Coin Flipper</h1>
    <form action="flip2.php" method="post">
        <p>
            <label for="currency">Currency</label><br>
            <select id="currency" name="currency">
                <option value="1">Australian</option>
                <option value="2">Canadian</option>
                <option value="3">Mexican Peso</option>
                <option value="4">Egyptian Pound</option>
            </select>
        </p>
        <p>
            <label for="flips">Number of flips (1 to 99)</label><br>
            <input type="number" id="flips" name="flips" min="1" max="99" required>
        </p>
        <p><input type="submit" value="Flip"></p>
    </form>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
