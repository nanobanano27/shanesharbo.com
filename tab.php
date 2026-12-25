<?php
// The page for a header tab with a drop-down: /tab.php?name=Socials shows that tab's links in a table.
// The names, links and descriptions come from menu.php.
require_once __DIR__ . '/menu.php';

$tab = $_GET['name'] ?? '';
$found = is_string($tab) && is_array($menu[$tab] ?? null);
if (!$found) {
    include __DIR__ . '/error.php';
    exit;
}
$title = $tab;
include __DIR__ . '/header.php';
include __DIR__ . '/leftmenu.php';
?>

<main>
    <h1><?php echo htmlspecialchars($title); ?></h1>
    <table class="link-table">
        <?php foreach ($menu[$tab] as $linkName => $link): ?>
        <?php [$linkUrl, $about] = link_parts($link); ?>
        <?php if ($linkUrl === '#') continue; ?>
        <tr>
            <th scope="row"><a href="<?php echo htmlspecialchars($linkUrl); ?>"><?php echo htmlspecialchars($linkName); ?></a></th>
            <td><?php echo htmlspecialchars($about); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</main>

<?php include __DIR__ . '/footer.php'; ?>
