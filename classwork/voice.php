<?php
require __DIR__ . '/common.php';
$title = 'Voice To Text Example';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';
?>

<main class="classwork">
    <h1>Voice To Text Example</h1>
    <button id="rec">🎤 Start</button>
    <p id="status"></p>
    <textarea id="out" rows="12" aria-label="Transcript" placeholder="Transcript appears here"></textarea>

    <script>
    const btn = document.getElementById('rec');
    const msg = document.getElementById('status');
    const out = document.getElementById('out');

    // 1. Get the browser's built-in speech recognition
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

    if (!SpeechRecognition) {
        msg.textContent = 'Sorry, this browser does not support speech recognition. Try Chrome or Edge.';
        btn.disabled = true;
    } else {
        // 2. Set it up
        const recognition = new SpeechRecognition();
        recognition.lang = 'en-US';        // language to listen for
        recognition.continuous = true;     // keep listening until we stop it
        recognition.interimResults = true; // show words as you speak

        let listening = false;
        let savedText = '';                // text already in the box

        // 3. When words are recognized, put them in the box
        recognition.onresult = (event) => {
        let newText = '';
        for (let i = 0; i < event.results.length; i++) {
            newText += event.results[i][0].transcript;
        }
        out.value = savedText + newText;
        };

        recognition.onerror = (event) => {
        msg.textContent = 'Error: ' + event.error;
        };

        // 4. Reset the button when it stops
        recognition.onend = () => {
        listening = false;
        btn.textContent = '🎤 Start';
        };

        // 5. Button starts and stops listening
        btn.addEventListener('click', () => {
        if (listening) {
            recognition.stop();
        } else {
            savedText = out.value ? out.value + ' ' : '';
            msg.textContent = '';
            recognition.start();
            listening = true;
            btn.textContent = '⏹ Stop';
        }
        });
    }
    </script>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
