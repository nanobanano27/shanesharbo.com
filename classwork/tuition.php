<?php
require __DIR__ . '/common.php';
$title = 'HFCC Tuition Calculator';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork">
    <h1>HFCC Tuition Calculator</h1>
    <p>This is a class project, so the rates may be out of date.</p>
    <form action="tuition2.php" method="post">
        <p>
            <label for="residency">Residency</label><br>
            <select id="residency" name="residency">
                <option value="1">In-District</option>
                <option value="2">Out-of-District</option>
                <option value="3">Out-of-State</option>
                <option value="4">International</option>
            </select>
        </p>
        <p>
            <label for="lower">Level 100 &amp; 200 Credit Hours</label><br>
            <input type="number" id="lower" name="lower" min="0" max="25">
        </p>
        <p>
            <label for="upper">Level 300 &amp; 400 Credit Hours</label><br>
            <input type="number" id="upper" name="upper" min="0" max="25">
        </p>
        <p>
            <label for="faid">Financial Aid</label><br>
            <select id="faid" name="faid">
                <option value="y">Yes</option>
                <option value="n">No</option>
            </select>
        </p>
        <p><input type="submit" value="Calculate"></p>
    </form>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
