<?php
require __DIR__ . '/common.php';
$title = 'PHP Variables & JavaScript';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork">
    <h1>PHP Variables &amp; JavaScript</h1>
    <?php
    // Generate 2 random numbers
    $num1 = rand(1, 12);
    $num2 = rand(1, 12);
    $product = $num1 * $num2;
    echo "<p>Random Times Table Example: $num1 * $num2 = ________</p>";
    ?>
    <p id="output"></p>
    <button type="button" onclick="showValue()">Show Answer</button>
    <button type="button" onclick="location.reload()">Try Another?</button>
    <script>
        function showValue() {
            document.getElementById('output').innerText = 'Answer = <?= $product ?>';
        }
    </script>
    <p><a class="glow-button" href="php1b.php"><span>Back to the PHP examples</span></a></p>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
