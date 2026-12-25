<?php
// Contact form, test version: checks what was typed and shows it back.
// Nothing is saved or sent yet. To make it real, do that where the TODO is.

// Returns what was typed in one form box, without spaces around it
function field(string $name): string
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim(str_replace("\r\n", "\n", $value)) : '';
}

// Returns '' if everything is filled in correctly, else an error message
function check_message(string $name, string $email, string $message): string
{
    if (!preg_match('/\A[^\r\n]{1,80}\z/u', $name)) {
        return 'Please enter your name (up to 80 characters).';
    }
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email address.';
    }
    if (!preg_match('/\A.{1,2000}\z/us', $message)) {
        return 'Please enter a message (up to 2000 characters).';
    }
    return '';
}

$name = field('name');
$email = field('email');
$message = field('message');
$error = '';
$done = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = check_message($name, $email, $message);
    $done = $error === '';
    // "website" is hidden from people, so only bots fill it in
    if ($done && field('website') === '') {
        // TODO: save or email the message here
    }
}

$title = 'Contact - Shane Sharbo';
include __DIR__ . '/header.php';
include __DIR__ . '/leftmenu.php';
?>

<main>
    <h1>Contact Me</h1>
    <?php if ($done): ?>
        <p class="form-message" role="status">The form works! This was only a test, so your message was not sent.</p>
        <p>To reach me now, email <a href="mailto:shanesharbo@gmail.com">shanesharbo@gmail.com</a>.</p>
        <dl class="form-result">
            <dt>Name</dt>
            <dd><?php echo htmlspecialchars($name); ?></dd>
            <dt>Email</dt>
            <dd><?php echo htmlspecialchars($email); ?></dd>
            <dt>Message</dt>
            <dd><?php echo nl2br(htmlspecialchars($message)); ?></dd>
        </dl>
        <p><a class="glow-button" href="/contact.php"><span>Back to the form</span></a></p>
    <?php else: ?>
        <p>This form is still being tested and doesn't send messages yet.<br>
            To reach me now, email <a href="mailto:shanesharbo@gmail.com">shanesharbo@gmail.com</a>.</p>
        <?php if ($error !== ''): ?>
            <p class="form-message form-error" role="alert"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form class="request-form" method="post" action="/contact.php">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required maxlength="80" autocomplete="name"
                   value="<?php echo htmlspecialchars($name); ?>">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required maxlength="254" autocomplete="email"
                   value="<?php echo htmlspecialchars($email); ?>">
            <label for="message">Message</label>
            <textarea id="message" name="message" required maxlength="2000" rows="6"><?php echo "\n" . htmlspecialchars($message); ?></textarea>
            <div class="form-trap" aria-hidden="true">
                <input type="text" name="website" tabindex="-1" autocomplete="off">
            </div>
            <button type="submit">Send message</button>
        </form>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/footer.php'; ?>
