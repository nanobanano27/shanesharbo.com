<?php
// Nano's Blog. The front page text is in home.html. Every post is its own file in the posts folder,
// so this page never needs editing for a new post.
//
// NEW POST: run the command blog (~/bin/blog), it does all of this for you. Or by hand: copy posts/_template.html to posts/YEAR-MONTH-DAY-short-name.html, like posts/2026-12-25-christmas.html
//   The first line of the file is the title, the rest is the post. The date comes from the file name.
//   The newest few posts are linked on the left. When there are more than that,
//   an Archive link appears, to a page with every post. Saving the file publishes it.
//   A second post on one day: put a 2 after the date, like 2026-12-25-2-name.

const RECENT_POSTS = 8; // how many posts the side bar lists

date_default_timezone_set('America/New_York');

// All posts, newest first: name => title, date and text
$posts = [];
foreach (glob(__DIR__ . '/posts/*.html') as $file) {
    $name = basename($file, '.html');
    // Skips _template and anything else that doesn't start with a real date
    if (!preg_match('/\A(\d{4})-(\d\d)-(\d\d)-/', $name, $d) || !checkdate((int) $d[2], (int) $d[3], (int) $d[1])) {
        continue;
    }
    $parts = explode("\n", ltrim(file_get_contents($file)), 2);
    $posts[$name] = [
        'title' => trim($parts[0]),
        'date' => date('F j, Y', mktime(12, 0, 0, (int) $d[2], (int) $d[3], (int) $d[1])),
        'text' => $parts[1] ?? '',
    ];
}
// By date, then by the number after the date for posts from the same day (no number counts as 1)
$order = fn($name) => [substr($name, 0, 10), preg_match('/\A.{10}-(\d{1,2})-/', $name, $n) ? (int) $n[1] : 1, $name];
uksort($posts, fn($a, $b) => $order($b) <=> $order($a));

// What to show: a post (index.php?post=name, or ?post=newest), the archive, or else the front page
$current = $_GET['post'] ?? null;
if ($current === 'newest') {
    $current = array_key_first($posts);
}
if (!is_string($current) || !isset($posts[$current])) {
    $current = null;
}
$post = $posts[$current ?? ''] ?? null;
$archive = isset($_GET['archive']); // index.php?archive lists every post

// Search: index.php?q=words finds the posts that have every word in the title or the text
$query = $_GET['q'] ?? null;
$query = is_string($query) && preg_match('//u', $query) ? trim(preg_replace('/\s+/u', ' ', $query)) : null;
$words = ($query ?? '') !== '' ? array_slice(explode(' ', $query), 0, 10) : [];
$any_word = '/(' . implode('|', array_map(fn($w) => preg_quote($w, '/'), $words)) . ')/iu';

// The post's text without HTML tags, for searching
function plain_text(string $html): string
{
    $text = preg_replace('/<!--.*?-->|<[^>]*>/s', ' ', $html);
    return trim(preg_replace('/\s+/', ' ', html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
}

// Makes text safe to show, with the found words highlighted
function highlight(string $text, string $any_word): string
{
    $html = '';
    foreach (preg_split($any_word, $text, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$text] as $i => $part) {
        $part = htmlspecialchars($part, ENT_QUOTES | ENT_SUBSTITUTE);
        $html .= $i % 2 ? "<mark>$part</mark>" : $part; // every second part is a found word
    }
    return $html;
}

$found = []; // name => the bit of text around the first word
foreach ($words ? $posts : [] as $name => $p) {
    $text = plain_text($p['text']);
    foreach ($words as $word) {
        if (!preg_match('/' . preg_quote($word, '/') . '/iu', $p['title'] . "\n" . $text)) {
            continue 2;
        }
    }
    if (preg_match('/((?<!\S).{0,60}|)' . substr($any_word, 1, -3) . '(.{0,110}(?!\S)|)/iu', $text, $m, PREG_OFFSET_CAPTURE)) {
        $before = $m[0][1] > 0 ? '...' : '';
        $after = $m[0][1] + strlen($m[0][0]) < strlen($text) ? '...' : '';
        $found[$name] = $before . $m[0][0] . $after;
    } else {
        $found[$name] = preg_match('/\A.{0,150}/u', $text, $m) ? $m[0] . '...' : ''; // the word is only in the title
    }
}

$missing = isset($_GET['post']) && !$post && !$archive && $query === null;
if ($missing) {
    http_response_code(404);
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>~*~ Nano's Blog ~*~</title>
<style type="text/css">
body {
  background: #000033 url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120'%3E%3Cg fill='%23fff'%3E%3Cpath d='M12 20h2v2h-2zM70 8h1v1h-1zM98 44h2v2h-2zM40 62h1v1h-1zM22 96h1v1h-1zM84 104h1v1h-1z'/%3E%3Cpath fill='%239cf' d='M55 34h1v1h-1zM108 82h1v1h-1zM60 88h2v2h-2z'/%3E%3Cpath fill='%23ff9' d='M30 44h1v1h-1zM82 70h1v1h-1zM5 70h1v1h-1z'/%3E%3C/g%3E%3C/svg%3E");
}
body, td { font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 13px; }
/* Title: choppy like an old GIF. The letters jump between 6 poses, one every 0.15s,
   and 6 colors, one every 0.9s. Each letter is one step ahead of the one before it */
h1 {
  margin: 0;
  padding: 10px 0;
  font-family: "Arial Black", Impact, "Arial Rounded MT Bold", Arial, sans-serif;
  font-size: min(42px, 6.5vw);
  font-weight: 900;
  line-height: 1.2;
  white-space: nowrap;
  word-spacing: 0.3em; /* gap between the two words */
}
h1 span {
  display: inline-block;
  margin: 0 3px;
  color: #f5e060;
  -webkit-text-stroke: 1px currentColor;
  text-shadow: 3px 3px #000000;
  animation: bounce 0.9s step-end infinite, rainbow 5.4s step-end infinite;
  animation-delay: calc(var(--n) * -0.15s), calc(var(--n) * -0.9s);
}
@keyframes bounce {
  0% { transform: translateY(8px) rotate(-10deg); }
  16.667% { transform: translateY(3px) rotate(6deg); }
  33.333% { transform: translateY(-4px) rotate(-6deg); }
  50% { transform: translateY(-8px) rotate(10deg); }
  66.667% { transform: translateY(-4px) rotate(-6deg); }
  83.333% { transform: translateY(3px) rotate(6deg); }
}
@keyframes rainbow {
  0% { color: #ff8073; }
  16.667% { color: #ffb04d; }
  33.333% { color: #f5e060; }
  50% { color: #7fe07f; }
  66.667% { color: #6cc4ff; }
  83.333% { color: #e08cff; }
}
/* Holds still for people who turn off motion on their device */
@media (prefers-reduced-motion: reduce) {
  h1 span { animation: none; }
}
a:link { color: #0000ff; }
a:visited { color: #800080; }
a:hover { color: #ff0000; }
#page { width: 100%; max-width: 760px; border: 4px ridge #99ccff; }
.bar { background: #336699; color: #ffffff; font-weight: bold; }
.box { border: 2px inset #cccccc; }
#corner { width: 130px; }
#corner a { color: #99ccff; font-size: 9px; text-decoration: none; }
#corner a:hover { color: #ffffff; text-decoration: underline; }
#corner img { border-color: #ff00ff; }
#links, #entries { overflow-wrap: anywhere; }
/* The post and the list of recent posts scroll by themselves. The height fills the window:
   the 250px is the room for the title, the bars and the borders */
#links, #entries { height: var(--box); --box: max(280px, calc(100vh - 250px)); }
#post { height: var(--box); overflow-y: auto; }
#recent { max-height: calc(var(--box) - 190px); overflow-y: auto; }
#recent p { margin: 0 0 8px; }
#recent .current { font-weight: bold; }
#search { margin: 15px 0; }
#search input { font: 12px Verdana, Arial, Helvetica, sans-serif; vertical-align: middle; }
marquee img { vertical-align: top; } /* 15px high or less keeps the bar as thin as the top one */
mark { background: #ffff66; color: inherit; }
.archived { margin: 4px 0 4px 15px; }
#entries img { max-width: 100%; height: auto; }

/* Phones: put the links box above the blog */
@media (max-width: 500px) {
  h1 { font-size: min(25px, 5.4vw); }
  h1 span { margin: 0 1.5px; text-shadow: 2px 2px #000000; }
  #corner { width: 90px; }
  #corner img { width: 84px; height: auto; }
  #links, #entries { display: block; width: auto; }
  #links, #entries, #post { height: auto; }
  #entries { min-height: 320px; }
  /* Phones scroll the whole page instead, only a long list of posts gets its own scroll bar */
  #post { overflow-y: visible; }
  #recent { max-height: 130px; }
  #search input { font-size: 16px; } /* smaller text makes iPhones zoom in */
}
</style>
</head>
<body text="#000000">
<center>

<table id="page" cellpadding="6" cellspacing="2" bgcolor="#c0c0c0">
<tr>
  <td colspan="2" bgcolor="#000066">
    <table width="100%" cellpadding="0" cellspacing="0"><tr>
      <td align="center"><h1 aria-label="Nano's Blog"><span style="--n:0">N</span><span style="--n:1">a</span><span style="--n:2">n</span><span style="--n:3">o</span><span style="--n:4">'</span><span style="--n:5">s</span> <span style="--n:6">B</span><span style="--n:7">l</span><span style="--n:8">o</span><span style="--n:9">g</span></h1></td>
      <td id="corner" align="center"><a href="/index.php"><img src="assets/brock.gif" width="120" height="90" border="2" alt="" title="Back to the main site"><br>Back to main site</a></td>
    </tr></table>
  </td>
</tr>
<tr>
  <td colspan="2" class="bar"><marquee scrollamount="4">*~*~* Welcome to my blog *~*~*</marquee></td>
</tr>
<tr>
  <td id="links" class="box" width="150" valign="top" bgcolor="#ffffcc">
    <b>:: Links ::</b><br><br>

    <!-- ADD YOUR LINKS HERE, one per line, like this:
    &raquo; <a href="https://example.com">Name of site</a><br>
    -->
    &raquo; <a href="/blog/index.php">Home</a><br>
    &raquo; <a href="/blog/index.php?post=newest">Newest Post</a><br>
<?php if (count($posts) > RECENT_POSTS): ?>
    &raquo; <a href="/blog/index.php?archive">Archive</a><br>
<?php endif; ?>

    <form id="search" action="/blog/index.php" method="get" role="search">
      <input type="text" name="q" size="9" maxlength="100" required aria-label="Search the blog" value="<?php echo htmlspecialchars($query ?? ''); ?>">
      <input type="submit" value="Search">
    </form>

    <b>:: Recent Posts ::</b><br><br>
    <div id="recent">
<?php foreach (array_slice($posts, 0, RECENT_POSTS, true) as $name => $p): ?>
      <p>&raquo; <a href="/blog/index.php?post=<?php echo urlencode($name); ?>"<?php if ($name === $current && !$archive && $query === null) echo ' class="current"'; ?>><?php echo htmlspecialchars($p['title']); ?></a><br>
      <font color="#666666" size="1"><?php echo $p['date']; ?></font></p>
<?php endforeach; ?>
    </div>

  </td>
  <td id="entries" class="box" valign="top" bgcolor="#ffffff">

    <div id="post" tabindex="0" role="region" aria-label="Blog">
<?php if ($query !== null): ?>
    <b><font color="#336699" size="3">Search</font></b><br>
<?php if (!$words): ?>
    <p>Type a word in the search box to look through every post.</p>
<?php else: ?>
    <font color="#666666" size="1"><?php echo count($found) === 1 ? '1 post' : count($found) . ' posts'; ?> found for "<?php echo htmlspecialchars($query); ?>"</font>
<?php foreach ($found as $name => $snippet): ?>
    <p>&raquo; <a href="/blog/index.php?post=<?php echo urlencode($name); ?>"><?php echo highlight($posts[$name]['title'], $any_word); ?></a>
    <font color="#666666" size="1"><?php echo $posts[$name]['date']; ?></font><br>
    <?php echo highlight($snippet, $any_word); ?></p>
<?php endforeach; ?>
<?php if (!$found): ?>
    <p>Nothing found. Try fewer or shorter words.</p>
<?php endif; ?>
<?php endif; ?>
<?php elseif ($archive): ?>
    <b><font color="#336699" size="3">Archive</font></b><br>
    <font color="#666666" size="1">Every post, newest first</font>
<?php $month = ''; ?>
<?php foreach ($posts as $name => $p): ?>
<?php $m = date('F Y', strtotime(substr($name, 0, 10))); ?>
<?php if ($m !== $month): $month = $m; ?>
    <p><b><?php echo $month; ?></b></p>
<?php endif; ?>
    <p class="archived">&raquo; <a href="/blog/index.php?post=<?php echo urlencode($name); ?>"><?php echo htmlspecialchars($p['title']); ?></a>
    <font color="#666666" size="1"><?php echo $p['date']; ?></font></p>
<?php endforeach; ?>
<?php elseif ($post): ?>
    <b><font color="#336699" size="3"><?php echo htmlspecialchars($post['title']); ?></font></b><br>
    <font color="#666666" size="1"><?php echo $post['date']; ?></font>
<?php echo $post['text']; ?>
<?php elseif ($missing): ?>
    <p>That post doesn't exist. <a href="/blog/index.php">Back to the front page</a></p>
<?php else: ?>
<?php readfile(__DIR__ . '/home.html'); ?>
<?php endif; ?>
    </div>

  </td>
</tr>
<tr>
  <td colspan="2" class="bar"><marquee scrollamount="4">*~*~* It's over 9000!!! *~*~* Have you tried turning it off and on again? *~*~* Under construction since <img src="assets/1999.gif" width="34" height="15" alt="1999"> *~*~*</marquee></td>
</tr>
</table>

</center>
</body>
</html>
