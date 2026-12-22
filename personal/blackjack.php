<?php
$title = 'Blackjack';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork blackjack">
    <h1>Blackjack</h1>
    <p>Chips: <strong id="chips">100</strong></p>

    <h2>Dealer</h2>
    <div id="dealer-cards" class="cards"></div>
    <p id="dealer-total" class="hand-total"></p>

    <h2>You</h2>
    <div id="player-cards" class="cards"></div>
    <p id="player-total" class="hand-total"></p>

    <p id="message" class="game-message" role="status">Place your bet and press Deal.</p>

    <p>
        <button type="button" id="hit" disabled>Hit</button>
        <button type="button" id="stand" disabled>Stand</button>
        <button type="button" id="double" disabled>Double</button>
    </p>
    <form id="bet-form">
        <label for="bet">Bet</label>
        <input type="number" id="bet" min="1" max="100" step="1" value="10" required>
        <button type="submit" id="deal">Deal</button>
    </form>
    <p><button type="button" id="restart" hidden>Start over with 100 chips</button></p>

    <h2>How to Play</h2>
    <ul class="rules">
        <li>Get closer to 21 than the dealer without going over.</li>
        <li>Face cards are worth 10. Aces are worth 1 or 11.</li>
        <li><strong>Hit</strong> takes a card. <strong>Stand</strong> ends your turn.</li>
        <li><strong>Double</strong> doubles your bet, and you get exactly one more card.</li>
        <li>The dealer hits until reaching 17 or more.</li>
        <li>An ace and a 10-value card on the deal is a blackjack, which pays 3 to 2.</li>
    </ul>
    <p>The chips are just for fun and have no cash value.</p>
    <noscript><p>This game needs JavaScript turned on.</p></noscript>
</main>

<script src="blackjack.js?v=<?= filemtime(__DIR__ . '/blackjack.js') ?>"></script>

<?php include __DIR__ . '/../footer.php'; ?>
