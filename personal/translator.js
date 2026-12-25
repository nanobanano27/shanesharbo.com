// Voice Translator: the browser's speech recognition fills the first box, and the browser's
// built-in translator fills the second. Both boxes can be read out loud. No API key is needed.
const btn = document.getElementById('rec');
const btnText = btn.querySelector('span');
const from = document.getElementById('from');
const to = document.getElementById('to');
const heard = document.getElementById('heard');
const translated = document.getElementById('translated');
const readHeard = document.getElementById('read-heard');
const readTranslated = document.getElementById('read-translated');
const swapBtn = document.getElementById('swap');
const micStatus = document.getElementById('mic-status');
const translateStatus = document.getElementById('translate-status');

/* ---------- Translating ---------- */

const canTranslate = 'Translator' in self;
let pair = '';          // languages the translator is set up for, such as "en>es"
let translator = null;  // a promise for that translator
let cancel = null;      // stops the old translator when the languages change
let timer = null;
let slowTimer = null;
let busy = false;
let again = false;
let swaps = 0;          // so a translation from before a swap is not shown after it

// "en-US" -> "en"
function shortCode(select) {
    return select.value.split('-')[0];
}

// Sets up the translator for the chosen languages. The first time, the browser downloads a
// language pack, which it only allows right after a click or a key press.
function getTranslator() {
    const newPair = shortCode(from) + '>' + shortCode(to);
    if (newPair === pair) {
        return translator;
    }
    cancel?.abort();
    cancel = new AbortController();
    pair = newPair;
    translator = Translator.create({
        sourceLanguage: shortCode(from),
        targetLanguage: shortCode(to),
        signal: cancel.signal,
        monitor(m) {
            m.addEventListener('downloadprogress', (event) => {
                if (newPair === pair) {
                    translateStatus.textContent = event.loaded < 1
                        ? 'Getting the language pack: ' + Math.round(event.loaded * 100) + '%'
                        : '';
                }
            });
        }
    });
    translator.catch(() => {
        if (newPair === pair) {
            pair = ''; // so the next try starts over
        }
    });
    return translator;
}

// Translates everything in the first box. If the text changes meanwhile, it goes around again.
async function translate() {
    if (!canTranslate) {
        return;
    }
    if (busy) {
        again = true;
        return;
    }
    busy = true;
    do {
        again = false;
        const text = heard.value.trim();
        const swapsBefore = swaps;
        try {
            if (text === '' || shortCode(from) === shortCode(to)) {
                showTranslation(text);
            } else {
                const ready = getTranslator();
                // Only mention it if it takes a while
                clearTimeout(slowTimer);
                slowTimer = setTimeout(() => {
                    if (translateStatus.textContent === '') {
                        translateStatus.textContent = 'Translating...';
                    }
                }, 700);
                const result = await (await ready).translate(text);
                if (swapsBefore === swaps) {
                    showTranslation(result);
                }
            }
            clearTimeout(slowTimer);
            translateStatus.textContent = '';
        } catch (error) {
            clearTimeout(slowTimer);
            if (swapsBefore !== swaps) {
                translateStatus.textContent = '';
            } else if (!again) {
                translateStatus.textContent = error.name === 'NotAllowedError'
                    ? 'Press Start or type something to get the language pack.'
                    : error.name === 'QuotaExceededError'
                        ? 'That is too much text to translate at once.'
                        : 'This browser could not translate between these languages.';
            }
        }
    } while (again);
    busy = false;
}

// Puts text in the first box
function showHeard(text) {
    heard.value = text;
    readHeard.disabled = text.trim() === '';
}

// Puts the translation in the second box
function showTranslation(text) {
    if (text !== translated.value && reading === readTranslated) {
        stopReading();
    }
    translated.value = text;
    readTranslated.disabled = text === '';
}

// Waits a moment, so it does not translate after every single letter
function translateSoon() {
    timer ??= setTimeout(() => {
        timer = null;
        translate();
    }, 400);
}

// Gets the translator ready while the browser still counts this as a click
function prepare() {
    if (canTranslate && shortCode(from) !== shortCode(to)) {
        getTranslator().catch(() => {}); // translate() shows the error
    }
}

if (!canTranslate) {
    translateStatus.textContent = 'Sorry, this browser cannot translate. Try Chrome or Edge on a computer.';
    to.disabled = true;
    swapBtn.disabled = true;
}

heard.addEventListener('input', () => {
    stopReading();
    showHeard(heard.value);
    prepare();
    translateSoon();
});
to.addEventListener('change', () => {
    stopReading();
    prepare();
    translate();
});

/* ---------- Reading out loud ---------- */

const canRead = 'speechSynthesis' in window && 'SpeechSynthesisUtterance' in window;
let reading = null;     // the button that is reading now
let readTurn = 0;       // so a stopped reading cannot change the button for a newer one

function setReading(button) {
    reading = button;
    for (const each of [readHeard, readTranslated]) {
        each.querySelector('span').textContent = each === button ? '⏹ Stop reading' : '🔊 Read out loud';
    }
}

function stopReading() {
    if (reading) {
        setReading(null);
        speechSynthesis.cancel();
    }
}

// The device's voice for a language: the exact one (es-MX) if it has it, else a close one (es-ES)
function findVoice(code) {
    const voices = speechSynthesis.getVoices();
    const lang = (voice) => voice.lang.replace('_', '-');
    return voices.find((voice) => lang(voice) === code)
        || voices.find((voice) => lang(voice).split('-')[0] === code.split('-')[0]);
}

// Reads a text box in the language of its drop-down
function readOutLoud(button, box, language) {
    const voice = findVoice(language.value);
    if (!voice && speechSynthesis.getVoices().length > 0) {
        translateStatus.textContent = 'This device has no voice for that language.';
        return;
    }
    // Stop the microphone, or it would hear the voice and translate that too
    if (listening) {
        restart = false;
        recognition.abort();
    }
    translateStatus.textContent = '';
    speechSynthesis.cancel();
    setReading(button);

    // One sentence at a time, because some voices cut off long text
    const sentences = box.value.split(/(?<=[.!?؟।]\s)|(?<=[。？！\n])/).filter((part) => part.trim() !== '');
    const turn = ++readTurn;
    sentences.forEach((sentence, i) => {
        const speech = new SpeechSynthesisUtterance(sentence.trim());
        speech.lang = language.value;
        if (voice) {
            speech.voice = voice;
        }
        if (i === sentences.length - 1) {
            speech.onend = () => {
                if (turn === readTurn) {
                    setReading(null);
                }
            };
        }
        speech.onerror = (event) => {
            // These two only mean that it was stopped on purpose
            if (turn === readTurn && event.error !== 'canceled' && event.error !== 'interrupted') {
                stopReading();
                translateStatus.textContent = 'The browser could not read this out loud.';
            }
        };
        speechSynthesis.speak(speech);
    });
}

if (canRead) {
    readHeard.hidden = false;
    readTranslated.hidden = !canTranslate;
    speechSynthesis.getVoices(); // some browsers only load the list after the first ask
    for (const [button, box, language] of [[readHeard, heard, from], [readTranslated, translated, to]]) {
        button.addEventListener('click', () => reading === button ? stopReading() : readOutLoud(button, box, language));
    }
    window.addEventListener('pagehide', stopReading);
}

/* ---------- Listening ---------- */

// Easier to read messages for the most common errors
const micErrors = {
    'not-allowed': 'Please allow the microphone for this site, then try again.',
    'audio-capture': 'No microphone was found.',
    'no-speech': 'I did not hear anything. Try again.',
    'language-not-supported': 'This browser cannot listen for that language.'
};

const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
let listening = false;
let restart = false;  // true while switching languages
let savedText = '';   // text already in the box
let recognition = null;

function start() {
    stopReading();
    savedText = heard.value ? heard.value + ' ' : '';
    micStatus.textContent = '';
    recognition.lang = from.value;
    recognition.start();
    listening = true;
    btnText.textContent = '⏹ Stop';
}

if (!SpeechRecognition) {
    micStatus.textContent = 'Sorry, this browser cannot listen. You can still type.';
    btn.disabled = true;
} else {
    recognition = new SpeechRecognition();
    recognition.continuous = true;     // keep listening until we stop it
    recognition.interimResults = true; // show words as you speak

    recognition.onresult = (event) => {
        let newText = '';
        for (let i = 0; i < event.results.length; i++) {
            newText += event.results[i][0].transcript;
        }
        showHeard(savedText + newText);
        translateSoon();
    };

    recognition.onerror = (event) => {
        if (event.error === 'aborted') {
            return; // stopped on purpose by the Swap or Read out loud button
        }
        restart = false;
        micStatus.textContent = micErrors[event.error] || 'Error: ' + event.error;
    };

    // When it stops, start again in the new language or reset the button
    recognition.onend = () => {
        listening = false;
        btnText.textContent = '🎤 Start';
        if (restart) {
            restart = false;
            start();
        }
    };

    btn.addEventListener('click', () => {
        if (listening) {
            restart = false;
            recognition.stop();
        } else {
            prepare();
            start();
        }
    });
}

// A new language only works after the microphone restarts
from.addEventListener('change', () => {
    stopReading();
    if (listening) {
        restart = true;
        recognition.stop();
    }
    prepare();
    translate();
});

/* ---------- Swapping ---------- */

// Trades the languages and the text of the two boxes, so two people can take turns
swapBtn.addEventListener('click', () => {
    swaps++;
    clearTimeout(timer);
    timer = null;
    if (listening) {
        restart = true;
        recognition.abort(); // unlike stop(), this drops words still on their way in the old language
    }
    [from.value, to.value] = [to.value, from.value];
    const text = heard.value;
    stopReading();
    showHeard(translated.value);
    showTranslation(text);
    prepare();
});
