<?php
require __DIR__ . '/common.php';
$title = 'Web Development Methodologies Quiz';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork">
    <h1>Web Development Methodologies Quiz</h1>
    <div class="question" data-section="Question 1">
        <p>1. Which methodology moves through its phases in a strict sequence?</p>
        <button onclick="showResult(false)">A. Agile</button>
        <button onclick="showResult(true)">B. Waterfall</button>
        <button onclick="showResult(false)">C. Scrum</button>
        <button onclick="showResult(false)">D. Kanban</button>
    </div>

    <div class="question" data-section="Question 2">
        <p>2. True or False: Agile teams work in short iterations called sprints.</p>
        <button onclick="showResult(true)">True</button>
        <button onclick="showResult(false)">False</button>
    </div>

    <div class="question" data-section="Question 3">
        <p>3. In a typical SDLC, which phase comes directly after testing?</p>
        <button onclick="showResult(false)">A. Requirements gathering</button>
        <button onclick="showResult(false)">B. Design</button>
        <button onclick="showResult(true)">C. Deployment</button>
        <button onclick="showResult(false)">D. Planning</button>
    </div>

    <div class="question" data-section="Question 4">
        <p>4. True or False: In the waterfall model, requirements can easily be changed once development has started.</p>
        <button onclick="showResult(false)">True</button>
        <button onclick="showResult(true)">False</button>
    </div>

    <div class="question" data-section="Question 5">
        <p>5. True or False: Web development often includes maintenance and iteration after launch.</p>
        <button onclick="showResult(true)">True</button>
        <button onclick="showResult(false)">False</button>
    </div>

    <script>
        // Called when a visitor clicks an answer button.
        // isCorrect is true for the right answer and false for the wrong ones.
        function showResult(isCorrect) {
            if (isCorrect) {
                alert("Correct!");
            } else {
                alert("Incorrect. Try again!");
            }
        }
    </script>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
