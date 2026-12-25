<?php
require __DIR__ . '/common.php';

// Code colors, same as the Basic PHP page
ini_set('highlight.comment', '#a0a0a0');
ini_set('highlight.default', '#467ed8');
ini_set('highlight.html',    '#f6aa3f');
ini_set('highlight.keyword', '#ff2aed');
ini_set('highlight.string',  '#8afa56');

// Each program: label, page to run, file with the code to show
$groups = [
    'Examples of PHP Programs With Decisions' => [
        ['Tuition Calculator', 'tuition.php', 'tuition2.php'],
        ['Grade Calculator', 'grade.php', 'grade2.php'],
        ['Rock Paper Scissors', 'prs.php', 'prs2.php'],
        ['Color Mixer', 'color.php', 'color2.php'],
    ],
    'Examples of PHP Programs With Loops' => [
        ['Coin Flipper', 'coin.php', 'coin.php'],
        ['Advanced Coin Flipper', 'flip.php', 'flip2.php'],
    ],
];

// Gets the part of a program between its <h1> and </main>, without the page layout
function program_code(string $file): string
{
    $code = file_get_contents(__DIR__ . '/' . $file);
    $code = substr($code, strpos($code, "</h1>\n") + 6);
    $code = substr($code, 0, strpos($code, '</main>'));
    return rtrim(preg_replace('/^ {4}/m', '', $code));
}

$title = 'Intermediate PHP';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork">
    <h1>Intermediate PHP</h1>
    <?php foreach ($groups as $heading => $programs): ?>
        <h2><?= $heading ?></h2>
        <?php foreach ($programs as [$label, $page, $file]): ?>
            <h3 data-section="<?= $label ?>"><?= $label ?></h3>
            <div class="php-code"><?php highlight_string(program_code($file)); ?></div>
            <p><a class="glow-button" href="<?= $page ?>"><span>Run it now</span></a></p>
        <?php endforeach; ?>
    <?php endforeach; ?>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
