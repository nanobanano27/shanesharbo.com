<?php
require __DIR__ . '/common.php';
$title = 'Grade Calculator';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork">
    <h1>Grade Calculator</h1>
    <form action="grade2.php" method="post">
        <table>
            <?php
            $fields = [
                'hw1' => ['Homework #1', 77],
                'hw2' => ['Homework #2', 77],
                'hw3' => ['Homework #3', 85],
                'q1' => ['Course &amp; Syllabus Quiz', 20],
                'q2' => ['Client Server Quiz', 20],
                'q3' => ['HTML Quiz', 20],
                'q4' => ['CSS Quiz', 20],
                'q5' => ['Internet/Web Quiz', 20],
                'exam1' => ['Exam #1', 115],
            ];
            foreach ($fields as $name => [$label, $max]) {
                echo "<tr><td><label for=\"$name\">$label</label></td>"
                    . "<td><input type=\"number\" id=\"$name\" name=\"$name\" min=\"0\" max=\"$max\" required></td></tr>\n";
            }
            ?>
        </table>
        <p><input type="submit" value="Submit"></p>
    </form>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
