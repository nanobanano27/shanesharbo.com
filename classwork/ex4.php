<?php
require __DIR__ . '/common.php';
$title = 'Random Grade';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork">
    <h1>Random Grade</h1>
    <?php
    $grade = rand(50, 100);
    if ($grade > 100)
        echo "<p>Your grade is an A+</p>";
    elseif ($grade >= 90)
        echo "<p>Your grade is an A</p>";
    elseif ($grade >= 80)
        echo "<p>Your grade is a B</p>";
    elseif ($grade >= 70)
        echo "<p>Your grade is a C</p>";
    elseif ($grade >= 60)
        echo "<p>Your grade is a D</p>";
    else
        echo "<p>Your grade is an E</p>";
    echo "<p>$grade</p>";
    ?>
    <p><a href="php1b.php">Back to the PHP examples</a></p>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
