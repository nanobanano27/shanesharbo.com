<?php
$title = 'Voice Translator';

// Languages to pick from: code => name. The browser listens for the full code (en-US)
// and translates with the first part of it (en)
$languages = [
    'en-US' => 'English',
    'ar-SA' => 'Arabic - العربية',
    'zh-CN' => 'Chinese (Mandarin) - 中文',
    'fr-FR' => 'French - Français',
    'de-DE' => 'German - Deutsch',
    'hi-IN' => 'Hindi - हिन्दी',
    'it-IT' => 'Italian - Italiano',
    'ja-JP' => 'Japanese - 日本語',
    'ko-KR' => 'Korean - 한국어',
    'pl-PL' => 'Polish - Polski',
    'pt-BR' => 'Portuguese (Brazil) - Português',
    'ru-RU' => 'Russian - Русский',
    'es-MX' => 'Spanish (Mexico) - Español',
];

// Prints the choices for a language drop-down
function language_options($languages, $selected) {
    foreach ($languages as $code => $name) {
        echo '<option value="' . $code . '"' . ($code === $selected ? ' selected' : '') . '>' . $name . "</option>\n";
    }
}

include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork translator-page">
    <h1>Voice Translator</h1>
    <p>Press Start and talk, or type in the first box. Translating works in Chrome or Edge on a computer.</p>
    <p><button type="button" id="rec" class="glow-button"><span>🎤 Start</span></button></p>

    <div class="translator">
        <div>
            <label for="from">I'm speaking</label>
            <select id="from"><?php language_options($languages, 'en-US'); ?></select>
            <textarea id="heard" rows="10" dir="auto" aria-label="What you said" placeholder="Your words appear here"></textarea>
            <p><button type="button" id="read-heard" class="glow-button" hidden disabled><span>🔊 Read out loud</span></button></p>
        </div>
        <button type="button" id="swap" class="glow-button"><span>⇄ Swap</span></button>
        <div>
            <label for="to">Translate to</label>
            <select id="to"><?php language_options($languages, 'es-MX'); ?></select>
            <textarea id="translated" rows="10" dir="auto" readonly aria-label="Translation" placeholder="The translation appears here"></textarea>
            <p><button type="button" id="read-translated" class="glow-button" hidden disabled><span>🔊 Read out loud</span></button></p>
        </div>
    </div>
    <div class="translator-status">
        <p id="mic-status" role="status"></p>
        <p id="translate-status" role="status"></p>
    </div>
    <noscript><p>This page needs JavaScript turned on.</p></noscript>
</main>

<script src="translator.js?v=<?= filemtime(__DIR__ . '/translator.js') ?>"></script>

<?php include __DIR__ . '/../footer.php'; ?>
