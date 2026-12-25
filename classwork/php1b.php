<?php
require __DIR__ . '/common.php';
// Extra credit: syntax highlighting with PHP's built-in highlight_string()
// Colors PHP uses for each kind of token (applied as inline styles in the output)
ini_set('highlight.comment', '#a0a0a0');
ini_set('highlight.default', '#467ed8');
ini_set('highlight.html',    '#f6aa3f');
ini_set('highlight.keyword', '#ff2aed');
ini_set('highlight.string',  '#8afa56');

// The code samples to display. Nowdoc (<<<'EOT') keeps everything literal,
// so PHP does not run the code or interpolate $variables inside it.
$examples = [];

$examples[1] = <<<'EOT'
<?php 
	echo '<p> Hello World! </p>';
	echo '<p> "Most good programmers do programming not because they expect to get paid 
	or get adulation by the public, but because it is fun to program." - Linus Torvalds </p>';
	echo '<p> Today is ' . date("l n/j/Y g:i:s A") . '</p>';
	echo '<p>Go to <a href="https://www.w3schools.com/css/">W3 Schools CSS</a></p>';
?>
EOT;

$examples[2] = <<<'EOT'
<?php 
	//Generate 2 Random Numbers
	$num1 = rand(1,12);
	$num2 = rand(1,12);
	$product = $num1 * $num2;
	echo "<p> Random Times Table Example: $num1 * $num2 =________ </p>";
?>

<script>
	function showValue(){
		const phpValue = "<?php echo 'Answer = '.$product; ?>"
		document.getElementById('output').innerText= phpValue;
	}
</script>
<div id="output" style="margin-top:20px; font-weight:bold;"></div>
<button onClick = "showValue()">Show Answer </button>
<button onClick = "location.reload()">Try Another? </button>
EOT;

$examples[3] = <<<'EOT'
<?php
	echo '<p>Ethics & Responsibility in IT</p>
	<ol>
	<li><a href="https://www.acm.org/code-of-ethics">ACM Code of Ethics and Professional Conduct</a></li>
	<li><a href="https://www.ieee.org/about/corporate/governance/p7-8">IEEE Code of Ethics</a></li>
	<li><a href="https://www.sans.org/white-papers/1535">SANS IT Code of Ethics</a></li>
	</ol>';
?>
EOT;

$examples[4] = <<<'EOT'
<?php
	echo "<p>Grade Calculator</p>";
	$grade = rand(50,100);
	if ($grade > 100)
		echo "<p>Your grade is an A+ </p>" . $grade;
	elseif ($grade >= 90)
		echo "<p>Your grade is an A </p>"  . $grade;
	elseif ($grade >= 80)
		echo "<p>Your grade is a B </p>"  . $grade;
	elseif ($grade >= 70)
		echo "<p>Your grade is a C </p>"  . $grade;
	elseif ($grade >= 60)
		echo "<p>Your grade is a D </p>"  . $grade;
	else
		echo "<p>Your grade is an E </p>"  . $grade;
?>
EOT;

$titles = [
	1 => 'Basic PHP Output, Concatenation, and Built-In Functions',
	2 => 'Simple Variables, Math and a Function',
	3 => 'Use of Single Quotes',
	4 => 'If, Elseif, Else Statements',
];

$title = 'Basic Examples of PHP';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork">
    <h1>Basic Examples of PHP</h1>
    <?php foreach ($examples as $n => $code): ?>
        <h2>PHP Example #<?= $n ?>: <?= htmlspecialchars($titles[$n]) ?></h2>
        <div class="php-code"><?php highlight_string($code); ?></div>
        <p><a class="glow-button" href="ex<?= $n ?>.php"><span>Run it now</span></a></p>
    <?php endforeach; ?>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
