<?php
// The site's menu. The header, "Take a Look Around" on the home page and the tab pages (tab.php)
// all build themselves from this list, so a link only has to be added here.
//
// 'Name' => '/page.php'     a tab that opens a page
// 'Name' => [ ...links ]    a tab with a drop-down. It gets its own page with the same links.
//
// Each link in a drop-down is 'Name' => ['/page.php', 'Description'],
// The description shows on the tab's page. Write an apostrophe in it as \'
// A link to '#' is a placeholder: it shows in the drop-down only.
$menu = [
    'Class Projects' => [
        'Web Methodologies' => ['/classwork/methodologies.php', 'How websites get planned and built, with Waterfall and Agile compared.'],
        'Methodologies Quiz' => ['/classwork/jsquiz.php', 'Five quick questions on the methodologies page.'],
        'Basic PHP Examples' => ['/classwork/php1b.php', 'Four small PHP programs, with the code and a link to run each one.'],
        'Intermediate PHP' => ['/classwork/php2.php', 'The code behind the calculators, games and coin flippers below.'],
        'Voice to Text' => ['/classwork/voice-to-text.php', 'Talk, and your words get typed out. Works best in Chrome or Edge.'],
        'Tuition Calculator' => ['/classwork/tuition.php', 'Estimates tuition at Henry Ford College. The rates may be out of date.'],
        'Grade Calculator' => ['/classwork/grade.php', 'Turns homework, quiz and exam scores into a course grade.'],
        'Rock Paper Scissors' => ['/classwork/prs.php', 'Play a round against the computer.'],
        'Color Mixer' => ['/classwork/color.php', 'Pick two of red, green and blue to see what they make.'],
        'Coin Flipper' => ['/classwork/coin.php', 'Flips a coin 20 times and counts the heads and tails.'],
        'Advanced Coin Flipper' => ['/classwork/flip.php', 'Pick a currency and flip up to 99 times.'],
    ],
    'Personal Projects' => [
        'Blackjack' => ['/personal/blackjack.php', 'Beat the dealer with 100 free chips. No real money needed.'],
        'Voice Translator' => ['/personal/translator.php', 'Talk or type, and it gets translated. Needs Chrome or Edge on a computer.'],
    ],
    'Socials' => [
        'GitHub' => ['https://github.com/nanobanano27', 'The code behind this site and my other projects.'],
        'LinkedIn' => ['https://www.linkedin.com/in/shane-sharbo-254944164', 'My work history and professional profile.'],
    ],
    'Blog' => '/blog/index.php',
    'Contact' => '/contact.php',
];

// Where a tab goes: its own page, or tab.php for a tab with a drop-down
function tab_url($name, $links) {
    return is_array($links) ? '/tab.php?name=' . urlencode($name) : $links;
}

// One button. The text goes in a <span> because of the .glow-button style
function menu_button($name, $url) {
    return '<a class="glow-button" href="' . htmlspecialchars($url) . '"><span>' . htmlspecialchars($name) . '</span></a>';
}

// Splits a drop-down link into its address and description. A plain '/page.php' works too, without a description
function link_parts($link) {
    return is_array($link) ? [$link[0], $link[1] ?? ''] : [$link, ''];
}
