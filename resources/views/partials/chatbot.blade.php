{{-- ===== KKG AI Assistant Bot Widget ===== --}}
<style>
/* Chatbot floating button — hidden, replaced by floating-shortcuts.blade.php */
#kkg-chat-toggle {
    display: none !important;
}
.kkg-chat-badge {
    position: absolute;
    top: -4px;
    right: -4px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: var(--kkg-gold);
    font-size: 0.65rem;
    color: var(--kkg-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

/* Chatbot window */
#kkg-chat-window {
    position: fixed;
    bottom: 100px;
    right: 24px;
    width: 380px;
    max-width: calc(100vw - 32px);
    height: 540px;
    max-height: calc(100vh - 140px);
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 16px 48px rgba(0,0,0,0.25);
    z-index: 9998;
    display: none;
    flex-direction: column;
    overflow: hidden;
    transform-origin: bottom right;
    animation: kkg-slide-up 0.3s ease-out;
}
#kkg-chat-window.open {
    display: flex;
}
@keyframes kkg-slide-up {
    from { opacity: 0; transform: translateY(20px) scale(0.95); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

/* Chatbot header */
.kkg-chat-header {
    background: linear-gradient(135deg, var(--kkg-green), #2d7a1d);
    color: #fff;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
}
.kkg-chat-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: rgba(255,255,255,0.15);
    border: 2px solid var(--kkg-gold);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    flex-shrink: 0;
}
.kkg-chat-header-info {
    flex: 1;
}
.kkg-chat-header-info h6 {
    margin: 0;
    font-weight: 700;
    font-size: 1rem;
}
.kkg-chat-header-info small {
    color: rgba(255,255,255,0.8);
    font-size: 0.75rem;
}
.kkg-chat-status {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: #4ade80;
    display: inline-block;
    margin-right: 4px;
    animation: kkg-blink 1.5s infinite;
}
@keyframes kkg-blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}
.kkg-chat-close {
    background: none;
    border: none;
    color: rgba(255,255,255,0.7);
    font-size: 1.4rem;
    cursor: pointer;
    padding: 4px;
    line-height: 1;
    transition: color 0.2s;
}
.kkg-chat-close:hover { color: #fff; }

/* Chatbot messages area */
.kkg-chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 16px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    background: #f8faf6;
    scrollbar-width: thin;
    scrollbar-color: #c5d5b8 #f8faf6;
}
.kkg-chat-messages::-webkit-scrollbar {
    width: 5px;
}
.kkg-chat-messages::-webkit-scrollbar-thumb {
    background: #c5d5b8;
    border-radius: 3px;
}

/* Individual messages */
.kkg-msg {
    max-width: 80%;
    padding: 10px 14px;
    border-radius: 14px;
    font-size: 0.875rem;
    line-height: 1.5;
    word-wrap: break-word;
    animation: kkg-msg-in 0.3s ease-out;
}
@keyframes kkg-msg-in {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}
.kkg-msg-bot {
    background: #fff;
    border: 1px solid #e3e8de;
    border-bottom-left-radius: 4px;
    align-self: flex-start;
}
.kkg-msg-user {
    background: linear-gradient(135deg, var(--kkg-green), #2d7a1d);
    color: #fff;
    border-bottom-right-radius: 4px;
    align-self: flex-end;
}
.kkg-msg-time {
    font-size: 0.65rem;
    color: #999;
    margin-top: 4px;
    text-align: right;
}

/* Typing indicator */
.kkg-typing {
    display: flex;
    gap: 4px;
    padding: 8px 14px;
    align-self: flex-start;
}
.kkg-typing span {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #b0c098;
    animation: kkg-typing-bounce 1.2s infinite;
}
.kkg-typing span:nth-child(2) { animation-delay: 0.2s; }
.kkg-typing span:nth-child(3) { animation-delay: 0.4s; }
@keyframes kkg-typing-bounce {
    0%, 60%, 100% { transform: translateY(0); }
    30% { transform: translateY(-6px); }
}

/* Quick reply chips */
.kkg-quick-replies {
    padding: 8px 16px 4px;
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    background: #f8faf6;
    flex-shrink: 0;
}
.kkg-quick-chip {
    padding: 6px 14px;
    border-radius: 20px;
    border: 1.5px solid var(--kkg-green);
    background: #fff;
    color: var(--kkg-green);
    font-size: 0.78rem;
    cursor: pointer;
    transition: all 0.2s;
    white-space: nowrap;
}
.kkg-quick-chip:hover {
    background: var(--kkg-green);
    color: #fff;
}

/* Chatbot input area */
.kkg-chat-input-area {
    padding: 12px 16px;
    background: #fff;
    border-top: 1px solid #e3e8de;
    display: flex;
    gap: 8px;
    align-items: center;
    flex-shrink: 0;
}
#kkg-chat-input {
    flex: 1;
    border: 1.5px solid #dde5d4;
    border-radius: 24px;
    padding: 10px 16px;
    font-size: 0.875rem;
    outline: none;
    transition: border-color 0.2s;
}
#kkg-chat-input:focus {
    border-color: var(--kkg-green);
}
#kkg-chat-send {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--kkg-green), #2d7a1d);
    border: none;
    color: #fff;
    font-size: 1.1rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: transform 0.2s;
}
#kkg-chat-send:hover { transform: scale(1.1); }
#kkg-chat-send:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* ===== VOICE AGENT ===== */
/* Speaker toggle in header */
.kkg-voice-toggle {
    background: none;
    border: none;
    color: rgba(255,255,255,0.7);
    font-size: 1.1rem;
    cursor: pointer;
    padding: 4px 6px;
    line-height: 1;
    transition: color 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
}
.kkg-voice-toggle:hover { color: #fff; }
.kkg-voice-toggle.on { color: var(--kkg-gold); }
.kkg-voice-toggle.hidden { display: none; }

/* Mic button in input area */
#kkg-chat-mic {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #fff;
    border: 1.5px solid #dde5d4;
    color: var(--kkg-green);
    font-size: 1rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: all 0.2s;
}
#kkg-chat-mic:hover {
    border-color: var(--kkg-green);
    transform: scale(1.1);
}
#kkg-chat-mic.recording {
    background: #e74c3c;
    border-color: #c0392b;
    color: #fff;
    animation: kkg-mic-pulse 1s ease-in-out infinite;
}
#kkg-chat-mic:disabled {
    opacity: 0.4;
    cursor: not-allowed;
    transform: none;
}
@keyframes kkg-mic-pulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(231,76,60,0.5); }
    50% { box-shadow: 0 0 0 8px rgba(231,76,60,0); }
}

/* Voice recording bar */
.kkg-voice-bar {
    display: none;
    align-items: center;
    gap: 6px;
    padding: 6px 16px;
    background: #fef5f3;
    border-top: 1px solid #f5d4cf;
    flex-shrink: 0;
}
.kkg-voice-bar.active { display: flex; }
.kkg-voice-bar-text {
    flex: 1;
    font-size: 0.78rem;
    color: #c0392b;
    font-weight: 500;
}
.kkg-voice-wave {
    display: inline-flex;
    gap: 2px;
    align-items: center;
    height: 16px;
}
.kkg-voice-wave span {
    width: 3px;
    height: 100%;
    background: #e74c3c;
    border-radius: 2px;
    animation: kkg-wave 0.6s ease-in-out infinite;
}
.kkg-voice-wave span:nth-child(2) { animation-delay: 0.1s; }
.kkg-voice-wave span:nth-child(3) { animation-delay: 0.2s; }
.kkg-voice-wave span:nth-child(4) { animation-delay: 0.3s; }
.kkg-voice-wave span:nth-child(5) { animation-delay: 0.4s; }
@keyframes kkg-wave {
    0%, 100% { transform: scaleY(0.4); }
    50% { transform: scaleY(1); }
}

/* Speaker indicator on bot message */
.kkg-msg-speaking {
    position: relative;
}
.kkg-msg-speaking::after {
    content: '🔊';
    position: absolute;
    top: 6px;
    right: 8px;
    font-size: 0.7rem;
    animation: kkg-blink 0.8s infinite;
}

@media (max-width: 480px) {
    #kkg-chat-window {
        right: 0;
        bottom: 0;
        width: 100vw;
        max-width: 100vw;
        height: 100vh;
        max-height: 100vh;
        border-radius: 0;
    }
    .kkg-quick-replies { overflow-x: auto; flex-wrap: nowrap; }
}
</style>

<!-- Chatbot toggle button -->
<button id="kkg-chat-toggle" aria-label="Open assistant">
    <i class="bi bi-chat-dots-fill"></i>
    <span class="kkg-chat-badge">!</span>
</button>

<!-- Chatbot window -->
<div id="kkg-chat-window" role="dialog" aria-label="KKG Assistant">
    <div class="kkg-chat-header">
        <div class="kkg-chat-avatar">
            <i class="bi bi-flower1" style="color: var(--kkg-gold);"></i>
        </div>
        <div class="kkg-chat-header-info">
            <h6 data-i18n="chat.title">KKG Saaj Assistant</h6>
            <small><span class="kkg-chat-status"></span> <span data-i18n="chat.online">Online — Ask me anything</span></small>
        </div>
        <button class="kkg-voice-toggle" id="kkg-voice-toggle" aria-label="Toggle voice responses" data-i18n-title="chat.voice_on" title="Read answers aloud">
            <i class="bi bi-volume-mute-fill"></i>
        </button>
        <button class="kkg-chat-close" id="kkg-chat-close" aria-label="Close">&times;</button>
    </div>

    <div class="kkg-chat-messages" id="kkg-chat-messages">
        <div class="kkg-msg kkg-msg-bot">
            <span data-i18n="chat.welcome">🌾 Namaskar! I'm your KKG Saaj Assistant. I can help you with:</span>
            <ul class="mb-0 mt-1 ps-3" style="font-size:0.82rem;">
                <li data-i18n="chat.welcome_1">Government schemes (PM-KISAN, KCC, insurance)</li>
                <li data-i18n="chat.welcome_2">Seeds, fertilizers & pesticides at 50% subsidy</li>
                <li data-i18n="chat.welcome_3">Farming advice & technical guidance</li>
                <li data-i18n="chat.welcome_4">Weather and mandi rates</li>
            </ul>
            <div class="kkg-msg-time" style="text-align:left;">Just now</div>
        </div>
    </div>

    <div class="kkg-quick-replies" id="kkg-quick-replies">
        <button class="kkg-quick-chip" data-msg="What is today's weather in Saaj?" data-i18n="chat.quick_weather">🌦️ Today's Weather</button>
        <button class="kkg-quick-chip" data-msg="What is the 3-day weather forecast for Saaj?" data-i18n="chat.quick_forecast">📅 3-Day Forecast</button>
        <button class="kkg-quick-chip" data-msg="Should I spray pesticides today?" data-i18n="chat.quick_spray">🚜 Spray Advisory</button>
        <button class="kkg-quick-chip" data-msg="How do I register for PM-KISAN scheme?" data-i18n="chat.quick_pmkisan">PM-KISAN</button>
        <button class="kkg-quick-chip" data-msg="What seeds and fertilizers are available?" data-i18n="chat.quick_seeds">Seeds & Fertilizers</button>
    </div>

    <!-- Voice recording indicator bar -->
    <div class="kkg-voice-bar" id="kkg-voice-bar">
        <div class="kkg-voice-wave">
            <span></span><span></span><span></span><span></span><span></span>
        </div>
        <span class="kkg-voice-bar-text" id="kkg-voice-bar-text">Listening...</span>
        <button class="kkg-chat-close" id="kkg-voice-cancel" style="color:#c0392b;font-size:1rem;">Cancel</button>
    </div>

    <div class="kkg-chat-input-area">
        <input type="text" id="kkg-chat-input" placeholder="Type or speak..." autocomplete="off" data-i18n-placeholder="chat.placeholder">
        <button id="kkg-chat-mic" aria-label="Speak" title="Click and speak your question">
            <i class="bi bi-mic-fill"></i>
        </button>
        <button id="kkg-chat-send" aria-label="Send">
            <i class="bi bi-send-fill"></i>
        </button>
    </div>
</div>

<script>
(function() {
    var toggle = document.getElementById('kkg-chat-toggle');
    var win = document.getElementById('kkg-chat-window');
    var closeBtn = document.getElementById('kkg-chat-close');
    var input = document.getElementById('kkg-chat-input');
    var sendBtn = document.getElementById('kkg-chat-send');
    var messages = document.getElementById('kkg-chat-messages');
    var quickReplies = document.getElementById('kkg-quick-replies');
    var micBtn = document.getElementById('kkg-chat-mic');
    var voiceToggle = document.getElementById('kkg-voice-toggle');
    var voiceBar = document.getElementById('kkg-voice-bar');
    var voiceBarText = document.getElementById('kkg-voice-bar-text');
    var voiceCancel = document.getElementById('kkg-voice-cancel');

    var conversation = [];
    var isTyping = false;
    var voiceEnabled = false;  // TTS on/off
    var isRecording = false;
    var recognition = null;
    var currentUtterance = null;
    var lastBotMsgEl = null;

    // ===== FEATURE DETECTION =====
    var SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    var SpeechSynthesis = window.speechSynthesis;

    // Disable mic if not supported
    if (!SpeechRecognition) {
        micBtn.disabled = true;
        micBtn.title = 'Voice input not supported in this browser';
        micBtn.style.opacity = '0.4';
    }

    // Hide speaker toggle if TTS not supported
    if (!SpeechSynthesis) {
        voiceToggle.classList.add('hidden');
    }

    // ===== TEXT-TO-SPEECH (Voice Output) =====
    function stripMarkdown(text) {
        return text
            .replace(/\*\*(.*?)\*\*/g, '$1')
            .replace(/\*(.*?)\*/g, '$1')
            .replace(/__(.*?)__/g, '$1')
            .replace(/`(.*?)`/g, '$1')
            .replace(/#+\s/g, '')
            .replace(/\[(.*?)\]\(.*?\)/g, '$1')
            .replace(/[🔴•▪◆○●✅❌🌾📞]/g, '')
            .replace(/₹/g, 'rupees ')
            .replace(/\n{2,}/g, '. ')
            .replace(/\n/g, '. ')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function speakOut(text) {
        if (!voiceEnabled || !SpeechSynthesis) return;

        // Cancel any existing speech
        SpeechSynthesis.cancel();

        var clean = stripMarkdown(text);
        var utter = new SpeechSynthesisUtterance(clean);
        utter.lang = 'en-IN';
        utter.rate = 0.95;
        utter.pitch = 1;

        // Try to find an Indian English voice
        var voices = SpeechSynthesis.getVoices();
        var inVoice = voices.find(function(v) {
            return v.lang && (v.lang.indexOf('en-IN') !== -1 || v.lang.indexOf('hi-IN') !== -1);
        });
        if (inVoice) utter.voice = inVoice;

        // Highlight the message being spoken
        utter.onstart = function() {
            if (lastBotMsgEl) lastBotMsgEl.classList.add('kkg-msg-speaking');
        };
        utter.onend = function() {
            if (lastBotMsgEl) lastBotMsgEl.classList.remove('kkg-msg-speaking');
        };

        currentUtterance = utter;
        SpeechSynthesis.speak(utter);
    }

    // Speaker toggle
    if (voiceToggle && SpeechSynthesis) {
        voiceToggle.addEventListener('click', function() {
            voiceEnabled = !voiceEnabled;
            voiceToggle.classList.toggle('on', voiceEnabled);
            voiceToggle.innerHTML = voiceEnabled
                ? '<i class="bi bi-volume-up-fill"></i>'
                : '<i class="bi bi-volume-mute-fill"></i>';
            voiceToggle.title = voiceEnabled ? 'Voice responses ON — click to mute' : 'Read answers aloud';
            if (!voiceEnabled) {
                SpeechSynthesis.cancel();
                if (lastBotMsgEl) lastBotMsgEl.classList.remove('kkg-msg-speaking');
            }
        });
    }

    // ===== SPEECH-TO-TEXT (Voice Input) =====
    if (SpeechRecognition) {
        recognition = new SpeechRecognition();
        recognition.lang = 'en-IN';
        recognition.continuous = false;
        recognition.interimResults = true;
        recognition.maxResultAlternatives = 1;

        var finalTranscript = '';
        var silenceTimer = null;

        recognition.onstart = function() {
            isRecording = true;
            micBtn.classList.add('recording');
            micBtn.innerHTML = '<i class="bi bi-stop-fill"></i>';
            voiceBar.classList.add('active');
            voiceBarText.textContent = 'Listening... speak now';
            finalTranscript = '';
            input.value = '';
            input.placeholder = 'Listening...';
        };

        recognition.onresult = function(event) {
            var interim = '';
            finalTranscript = '';
            for (var i = 0; i < event.results.length; i++) {
                var transcript = event.results[i][0].transcript;
                if (event.results[i].isFinal) {
                    finalTranscript += transcript;
                } else {
                    interim += transcript;
                }
            }
            input.value = finalTranscript || interim;

            // Reset silence timer on each result
            if (silenceTimer) clearTimeout(silenceTimer);
            silenceTimer = setTimeout(function() {
                if (isRecording && finalTranscript) {
                    recognition.stop();
                }
            }, 2000);
        };

        recognition.onerror = function(event) {
            if (event.error === 'not-allowed') {
                voiceBarText.textContent = 'Microphone access denied. Please allow mic permission.';
            } else if (event.error === 'no-speech') {
                voiceBarText.textContent = 'No speech detected. Try again.';
            } else {
                voiceBarText.textContent = 'Voice error: ' + event.error;
            }
            setTimeout(stopRecording, 1500);
        };

        recognition.onend = function() {
            stopRecording();
            // Auto-send if we got text
            if (finalTranscript.trim()) {
                input.value = finalTranscript.trim();
                sendMessage(finalTranscript.trim());
            }
        };

        function stopRecording() {
            isRecording = false;
            micBtn.classList.remove('recording');
            micBtn.innerHTML = '<i class="bi bi-mic-fill"></i>';
            voiceBar.classList.remove('active');
            input.placeholder = 'Type or speak...';
            if (silenceTimer) { clearTimeout(silenceTimer); silenceTimer = null; }
        }

        // Expose stopRecording for cancel button
        window._kkgStopRecording = stopRecording;

        micBtn.addEventListener('click', function() {
            if (isRecording) {
                recognition.stop();
            } else {
                // Cancel any ongoing speech
                if (SpeechSynthesis) SpeechSynthesis.cancel();
                try {
                    recognition.start();
                } catch(e) {
                    // Already started or other error
                }
            }
        });

        voiceCancel.addEventListener('click', function() {
            if (isRecording) {
                finalTranscript = '';
                recognition.stop();
            }
        });
    }

    // ===== CHAT CORE =====
    function toggleChat() {
        var isOpen = win.classList.toggle('open');
        if (toggle) {
            toggle.classList.toggle('active', isOpen);
            toggle.innerHTML = isOpen ? '<i class="bi bi-x-lg"></i>' :
                '<i class="bi bi-chat-dots-fill"></i><span class="kkg-chat-badge">!</span>';
        }
        if (isOpen) {
            var badge = toggle ? toggle.querySelector('.kkg-chat-badge') : null;
            if (badge) badge.remove();
            // Also clear floating-shortcuts badges
            var floatBadge = document.getElementById('kkg-chat-float-badge');
            if (floatBadge) floatBadge.classList.remove('show');
            var fabBadge = document.getElementById('kkg-fab-badge');
            if (fabBadge) fabBadge.classList.remove('show');
            setTimeout(function() { input.focus(); }, 300);
        } else {
            // Stop recording/speaking when closing
            if (isRecording && recognition) recognition.stop();
            if (SpeechSynthesis) SpeechSynthesis.cancel();
        }
    }

    // Expose globally so floating-shortcuts can call it
    window.kkgToggleChat = toggleChat;

    if (toggle) toggle.addEventListener('click', toggleChat);
    closeBtn.addEventListener('click', toggleChat);

    function formatTime() {
        var d = new Date();
        return d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    /**
     * Render markdown-like text to safe HTML for chat bubbles.
     * Handles: **bold**, phone numbers → tel: links, wa.me links, newlines.
     */
    function renderMarkdown(text) {
        // Escape HTML first (XSS safety)
        var html = text
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');

        // Bold: **text**
        html = html.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');

        // Italic: *text* (but not if it's inside already-processed bold)
        html = html.replace(/(?<!\*)\*(?!\*)(.*?)(?<!\*)\*(?!\*)/g, '<em>$1</em>');

        // Inline code: `text`
        html = html.replace(/`(.*?)`/g, '<code>$1</code>');

        // Phone numbers: +91 XXXXX XXXXX or +91XXXXXXXXXX → clickable tel: link
        html = html.replace(
            /(<strong>)?(\+91[\s\d]{10,14})(<\/strong>)?/g,
            function(match, pre, phone, post) {
                var clean = phone.replace(/\s/g, '');
                var label = pre ? pre + phone + post : phone;
                return '<a href="tel:' + clean + '" style="color:inherit;text-decoration:underline;">' + label + '</a>';
            }
        );

        // WhatsApp links: wa.me/XXXXXXXXXX
        html = html.replace(
            /wa\.me\/(\d{10,15})/gi,
            '<a href="https://wa.me/$1" target="_blank" style="color:inherit;text-decoration:underline;">wa.me/$1</a>'
        );

        // URLs: https://...
        html = html.replace(
            /(https?:\/\/[^\s<]+)/g,
            '<a href="$1" target="_blank" style="color:inherit;text-decoration:underline;">$1</a>'
        );

        // Newlines → <br>
        html = html.replace(/\n/g, '<br>');

        return html;
    }

    function appendMessage(role, text) {
        var div = document.createElement('div');
        div.className = 'kkg-msg ' + (role === 'user' ? 'kkg-msg-user' : 'kkg-msg-bot');
        // User messages: plain text (escaped). Bot messages: rendered markdown.
        if (role === 'user') {
            div.textContent = text;
        } else {
            div.innerHTML = renderMarkdown(text);
        }
        var time = document.createElement('div');
        time.className = 'kkg-msg-time';
        time.textContent = formatTime();
        if (role === 'user') time.style.color = 'rgba(255,255,255,0.7)';
        div.appendChild(time);
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;

        // Speak bot responses aloud
        if (role === 'assistant') {
            lastBotMsgEl = div;
            speakOut(text);
        }
    }

    function showTyping() {
        var div = document.createElement('div');
        div.className = 'kkg-typing';
        div.id = 'kkg-typing-indicator';
        div.innerHTML = '<span></span><span></span><span></span>';
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
    }

    function hideTyping() {
        var el = document.getElementById('kkg-typing-indicator');
        if (el) el.remove();
    }

    function hideQuickReplies() {
        if (quickReplies) quickReplies.style.display = 'none';
    }

    function showQuickReplies() {
        if (quickReplies) quickReplies.style.display = '';
    }

    function sendMessage(text) {
        text = (text || '').trim();
        if (!text || isTyping) return;

        hideQuickReplies();
        appendMessage('user', text);
        conversation.push({ role: 'user', content: text });
        input.value = '';
        sendBtn.disabled = true;
        isTyping = true;

        showTyping();

        var token = document.querySelector('meta[name="csrf-token"]');
        var tokenVal = token ? token.getAttribute('content') : '';

        fetch('{{ route("chat.send") }}', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': tokenVal,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                message: text,
                history: conversation.slice(-10),
            }),
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            hideTyping();
            isTyping = false;
            sendBtn.disabled = false;
            if (data.reply) {
                appendMessage('assistant', data.reply);
                conversation.push({ role: 'assistant', content: data.reply });
                // Show quick replies again after assistant responds
                showQuickReplies();
            } else {
                appendMessage('assistant', 'Sorry, I could not understand. Please try again.');
                showQuickReplies();
            }
        })
        .catch(function() {
            hideTyping();
            isTyping = false;
            sendBtn.disabled = false;
            appendMessage('assistant', 'Connection error. Please try again or call our centre.');
            showQuickReplies();
        });
    }

    // Send button
    sendBtn.addEventListener('click', function() {
        sendMessage(input.value);
    });

    // Enter key to send
    input.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage(input.value);
        }
    });

    // Quick reply chips
    if (quickReplies) {
        quickReplies.querySelectorAll('.kkg-quick-chip').forEach(function(chip) {
            chip.addEventListener('click', function() {
                sendMessage(chip.getAttribute('data-msg'));
            });
        });
    }

    // Cancel speech when leaving the page
    window.addEventListener('beforeunload', function() {
        if (SpeechSynthesis) SpeechSynthesis.cancel();
        if (isRecording && recognition) recognition.stop();
    });
})();
</script>
