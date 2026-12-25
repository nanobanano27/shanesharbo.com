<?php
require __DIR__ . '/common.php';
$title = 'Grade Calculator';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork">
    <h1>Grade Calculator</h1>
    <?php
    // Highest score allowed for each item
    $limits = ['hw1' => 77, 'hw2' => 77, 'hw3' => 85, 'q1' => 20, 'q2' => 20,
               'q3' => 20, 'q4' => 20, 'q5' => 20, 'exam1' => 115];
    $total = 0;
    $valid = true;
    foreach ($limits as $name => $max) {
        $score = post_int($name, 0, $max);
        if ($score === null) {
            $valid = false;
        }
        $total += $score ?? 0;
    }

    if (!$valid) {
        echo '<p>Invalid input: please enter a valid score for every item.</p>';
    } else {
        // The course is out of 425 points
        $grade = $total / 425 * 100;
        echo '<p>Current course grade is: ' . round($grade) . '<br>';

        if ($grade >= 90)
            echo 'Which is an A!</p>';
        elseif ($grade >= 80)
            echo 'Which is a B.</p>';
        elseif ($grade >= 70)
            echo 'Which is a C.</p>';
        elseif ($grade >= 60)
            echo 'Which is a D.</p>';
        else
            echo 'Which is an E.</p>';
    }
    ?>
    <p><a class="glow-button" href="grade.php"><span>Go back</span></a></p>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
