<?php
require __DIR__ . '/common.php';
$title = 'Voice To Text Example';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork">
    <h1>Voice To Text Example</h1>
    <p>
        <label for="lang">Language</label><br>
        <select id="lang">
            <option value="en-US">English</option>
            <option value="ar-SA">Arabic - العربية</option>
            <option value="zh-CN">Chinese (Mandarin) - 中文</option>
            <option value="fr-FR">French - Français</option>
            <option value="de-DE">German - Deutsch</option>
            <option value="hi-IN">Hindi - हिन्दी</option>
            <option value="it-IT">Italian - Italiano</option>
            <option value="ja-JP">Japanese - 日本語</option>
            <option value="ko-KR">Korean - 한국어</option>
            <option value="pl-PL">Polish - Polski</option>
            <option value="pt-BR">Portuguese (Brazil) - Português</option>
            <option value="ru-RU">Russian - Русский</option>
            <option value="es-MX">Spanish (Mexico) - Español</option>
        </select>
    </p>
    <p><button type="button" id="rec" class="glow-button"><span>🎤 Start</span></button></p>
    <p id="status" role="status"></p>
    <textarea id="out" rows="12" dir="auto" aria-label="Transcript" placeholder="Transcript appears here"></textarea>

    <script>
    const btn = document.getElementById('rec');
    const btnText = btn.querySelector('span');
    const lang = document.getElementById('lang');
    const msg = document.getElementById('status');
    const out = document.getElementById('out');

    // Easier to read messages for the most common errors
    const errors = {
        'not-allowed': 'Please allow the microphone for this site, then try again.',
        'audio-capture': 'No microphone was found.',
        'no-speech': 'I did not hear anything. Try again.',
        'language-not-supported': 'This browser cannot listen for that language.'
    };

    // 1. Get the browser's built-in speech recognition
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

    if (!SpeechRecognition) {
        msg.textContent = 'Sorry, this browser does not support speech recognition. Try Chrome or Edge.';
        btn.disabled = true;
        lang.disabled = true;
    } else {
        // 2. Set it up
        const recognition = new SpeechRecognition();
        recognition.continuous = true;     // keep listening until we stop it
        recognition.interimResults = true; // show words as you speak

        let listening = false;
        let restart = false;               // true while switching languages
        let savedText = '';                // text already in the box

        function start() {
            savedText = out.value ? out.value + ' ' : '';
            msg.textContent = '';
            recognition.lang = lang.value; // language to listen for
            recognition.start();
            listening = true;
            btnText.textContent = '⏹ Stop';
        }

        // 3. When words are recognized, put them in the box
        recognition.onresult = (event) => {
            let newText = '';
            for (let i = 0; i < event.results.length; i++) {
                newText += event.results[i][0].transcript;
            }
            out.value = savedText + newText;
        };

        recognition.onerror = (event) => {
            restart = false;
            msg.textContent = errors[event.error] || 'Error: ' + event.error;
        };

        // 4. When it stops, start again in the new language or reset the button
        recognition.onend = () => {
            listening = false;
            btnText.textContent = '🎤 Start';
            if (restart) {
                restart = false;
                start();
            }
        };

        // 5. Button starts and stops listening
        btn.addEventListener('click', () => {
            if (listening) {
                restart = false;
                recognition.stop();
            } else {
                start();
            }
        });

        // 6. A new language only works after a restart
        lang.addEventListener('change', () => {
            if (listening) {
                restart = true;
                recognition.stop();
            }
        });
    }
    </script>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
