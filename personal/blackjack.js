// Blackjack: one player against the dealer, with a fresh 52-card deck every hand

const START_CHIPS = 100;
const SUITS = ['♠', '♥', '♦', '♣'];
const RANKS = ['A', '2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K'];

const page = (id) => document.getElementById(id);

let deck = [];
let player = [];
let dealer = [];
let bet = 0;
let playing = false; // true while it is the player's turn
let chips = loadChips();

// ---------- Cards ----------

function newDeck() {
    const cards = [];
    for (const suit of SUITS) {
        for (const rank of RANKS) {
            cards.push({ rank, suit });
        }
    }
    // Shuffle: swap each card with a random one at or before it
    for (let i = cards.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [cards[i], cards[j]] = [cards[j], cards[i]];
    }
    return cards;
}

function handTotal(hand) {
    let total = 0;
    let aces = 0;
    for (const card of hand) {
        if (card.rank === 'A') {
            aces++;
            total += 11;
        } else {
            total += Number(card.rank) || 10; // J, Q and K are not numbers, so they count as 10
        }
    }
    // Count aces as 1 instead of 11 while the hand is over 21
    while (total > 21 && aces > 0) {
        total -= 10;
        aces--;
    }
    return total;
}

function isBlackjack(hand) {
    return hand.length === 2 && handTotal(hand) === 21;
}

// ---------- Playing a hand ----------

function deal(event) {
    event.preventDefault(); // stops the form from reloading the page
    if (playing) {
        return;
    }
    const amount = Number(page('bet').value);
    if (!Number.isInteger(amount) || amount < 1 || amount > chips) {
        page('message').textContent = `Bet a whole number from 1 to ${chips}.`;
        return;
    }

    bet = amount;
    chips -= bet;
    deck = newDeck();
    player = [deck.pop(), deck.pop()];
    dealer = [deck.pop(), deck.pop()];
    playing = true;

    if (isBlackjack(player) || isBlackjack(dealer)) {
        finish();
    } else {
        page('message').textContent = 'Your turn: hit or stand?';
        draw();
    }
}

function hit() {
    if (!playing) {
        return;
    }
    player.push(deck.pop());
    const total = handTotal(player);
    if (total > 21) {
        finish();
    } else if (total === 21) {
        stand();
    } else {
        draw();
    }
}

function stand() {
    if (!playing) {
        return;
    }
    while (handTotal(dealer) < 17) {
        dealer.push(deck.pop());
    }
    finish();
}

function canDouble() {
    return playing && player.length === 2 && chips >= bet;
}

function doubleDown() {
    if (!canDouble()) {
        return;
    }
    chips -= bet;
    bet *= 2;
    player.push(deck.pop());
    if (handTotal(player) > 21) {
        finish();
    } else {
        stand();
    }
}

// Works out who won and pays the player. The bet was already taken from their chips.
function finish() {
    const you = handTotal(player);
    const them = handTotal(dealer);
    let payout = 0;
    let message;

    if (isBlackjack(player) && isBlackjack(dealer)) {
        payout = bet;
        message = 'You both have blackjack. It\'s a push, so you get your bet back.';
    } else if (isBlackjack(player)) {
        const winnings = Math.floor(bet * 1.5);
        payout = bet + winnings;
        message = `Blackjack! You win ${winnings}.`;
    } else if (isBlackjack(dealer)) {
        message = `Dealer has blackjack. You lose ${bet}.`;
    } else if (you > 21) {
        message = `Bust! You lose ${bet}.`;
    } else if (them > 21) {
        payout = bet * 2;
        message = `Dealer busts. You win ${bet}!`;
    } else if (you > them) {
        payout = bet * 2;
        message = `You win ${bet}!`;
    } else if (you < them) {
        message = `Dealer wins. You lose ${bet}.`;
    } else {
        payout = bet;
        message = 'Push. You get your bet back.';
    }

    chips += payout;
    playing = false;
    if (chips < 1) {
        message += ' You\'re out of chips!';
    }
    page('message').textContent = message;
    draw();
}

function restart() {
    chips = START_CHIPS;
    player = [];
    dealer = [];
    page('bet').value = 10;
    page('message').textContent = 'Place your bet and press Deal.';
    draw();
}

// ---------- Showing the game ----------

function showCards(box, hand, hideSecond) {
    box.replaceChildren();
    hand.forEach((card, i) => {
        const div = document.createElement('div');
        div.className = 'card';
        if (hideSecond && i === 1) {
            div.classList.add('card-back');
            div.textContent = '?';
        } else {
            if (card.suit === '♥' || card.suit === '♦') {
                div.classList.add('card-red');
            }
            div.textContent = card.rank + card.suit;
        }
        box.appendChild(div);
    });
}

function draw() {
    showCards(page('player-cards'), player, false);
    showCards(page('dealer-cards'), dealer, playing); // hide the dealer's second card until the end
    page('player-total').textContent = player.length ? `Total: ${handTotal(player)}` : '';
    page('dealer-total').textContent = dealer.length
        ? `${playing ? 'Showing' : 'Total'}: ${handTotal(playing ? [dealer[0]] : dealer)}`
        : '';

    page('chips').textContent = chips;
    page('hit').disabled = !playing;
    page('stand').disabled = !playing;
    page('double').disabled = !canDouble();
    page('deal').disabled = playing || chips < 1;
    page('bet').disabled = playing || chips < 1;
    page('bet').max = Math.max(chips, 1);
    if (!playing && chips > 0 && Number(page('bet').value) > chips) {
        page('bet').value = chips;
    }
    page('restart').hidden = playing || chips > 0;
    saveChips();
}

// ---------- Remembering chips between visits (in the visitor's own browser) ----------

function loadChips() {
    try {
        const saved = Number(localStorage.getItem('blackjack-chips'));
        return Number.isInteger(saved) && saved > 0 ? saved : START_CHIPS;
    } catch {
        return START_CHIPS; // storage is blocked, so just start fresh
    }
}

function saveChips() {
    try {
        localStorage.setItem('blackjack-chips', chips);
    } catch {
        // Storage is blocked. The game still works.
    }
}

page('bet-form').addEventListener('submit', deal);
page('hit').addEventListener('click', hit);
page('stand').addEventListener('click', stand);
page('double').addEventListener('click', doubleDown);
page('restart').addEventListener('click', restart);
draw();
