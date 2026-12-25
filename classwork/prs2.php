<?php
require __DIR__ . '/common.php';
$title = 'Rock Paper Scissors';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork">
    <h1>Rock Paper Scissors</h1>
    <?php
    $names = ['paper', 'rock', 'scissors'];
    $emoji = ['✋', '✊', '✌️'];
    $choice = post_int('choice', 0, 2);
    $comp = mt_rand(0, 2);

    if ($choice === null) {
        echo '<p>Invalid input: please choose paper, rock or scissors.</p>';
    } else {
        // Player 1 is you, player 2 is the computer
        echo '<p class="hands">'
            . picture($names[$choice] . '1.png', "You chose {$names[$choice]}", $emoji[$choice]) . ' '
            . picture($names[$comp] . '2.png', "The computer chose {$names[$comp]}", $emoji[$comp]) . "</p>\n";
        echo "<p>You chose {$names[$choice]}. The computer chose {$names[$comp]}.</p>\n";

        // Paper beats rock, rock beats scissors, scissors beat paper
        if ($choice == $comp)
            echo "<p><strong>It's a draw</strong></p>";
        elseif (($choice + 1) % 3 == $comp)
            echo '<p><strong>You Win!</strong></p>';
        else
            echo '<p><strong>You Lose.</strong></p>';
    }
    ?>
    <p><a class="glow-button" href="prs.php"><span>Play again</span></a></p>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
