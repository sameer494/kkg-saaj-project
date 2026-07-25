{{-- ===== Floating Shortcuts: Call + WhatsApp + Chatbot ===== --}}
{{-- Desktop: 3 stacked circular buttons. Mobile: single FAB expanding upward. --}}
<style>
/* ===== DESKTOP: stacked floating buttons (unchanged) ===== */
.kkg-float-stack {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 12px;
    align-items: center;
}
.kkg-float-btn {
    width: 56px; height: 56px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem;
    cursor: pointer;
    border: 3px solid #fff;
    box-shadow: 0 4px 16px rgba(0,0,0,0.25);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    text-decoration: none;
}
.kkg-float-btn:hover { transform: scale(1.12); box-shadow: 0 6px 24px rgba(0,0,0,0.35); }
.kkg-call-btn {
    background: linear-gradient(135deg, #1a8754, #146c41);
    color: #fff;
    animation: kkg-call-pulse 2.5s ease-in-out infinite;
}
@keyframes kkg-call-pulse {
    0%,100% { box-shadow: 0 4px 16px rgba(0,0,0,0.25), 0 0 0 0 rgba(26,135,84,0.4); }
    50%     { box-shadow: 0 4px 16px rgba(0,0,0,0.25), 0 0 0 12px rgba(26,135,84,0); }
}
.kkg-wa-btn {
    background: linear-gradient(135deg, #25d366, #128c46);
    color: #fff;
    animation: kkg-wa-pulse 2.5s ease-in-out infinite 0.5s;
}
@keyframes kkg-wa-pulse {
    0%,100% { box-shadow: 0 4px 16px rgba(0,0,0,0.25), 0 0 0 0 rgba(37,211,102,0.4); }
    50%     { box-shadow: 0 4px 16px rgba(0,0,0,0.25), 0 0 0 12px rgba(37,211,102,0); }
}
.kkg-float-stack .kkg-chat-float {
    background: linear-gradient(135deg, var(--kkg-green, #2d5016), var(--kkg-green-light, #4a7c2e));
    color: #fff;
    border: 3px solid var(--kkg-gold, #d4a017);
}
.kkg-float-label {
    position: absolute;
    right: 68px;
    white-space: nowrap;
    background: rgba(0,0,0,0.75);
    color: #fff;
    padding: 4px 12px;
    border-radius: 6px;
    font-size: 0.75rem;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s;
}
.kkg-float-btn:hover .kkg-float-label { opacity: 1; }

/* WhatsApp quick menu (desktop) */
.kkg-wa-quick-menu {
    display: none;
    position: absolute;
    bottom: 0; right: 65px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    padding: 8px;
    min-width: 220px;
    z-index: 999;
}

/* ===== MOBILE FAB (≤768px) ===== */
.kkg-mobile-fab {
    display: none;
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9999;
}
.kkg-mobile-fab-toggle {
    width: 52px; height: 52px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--kkg-green, #2d5016), var(--kkg-green-light, #4a7c2e));
    color: #fff;
    border: 2px solid var(--kkg-gold, #d4a017);
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem;
    cursor: pointer;
    transition: transform 0.3s ease;
    position: relative;
}
.kkg-mobile-fab-toggle:active { transform: scale(0.92); }
.kkg-mobile-fab-toggle i { transition: transform 0.3s ease; }
.kkg-mobile-fab.open .kkg-mobile-fab-toggle i { transform: rotate(135deg); }

/* Pulse ring on FAB */
.kkg-mobile-fab-toggle::after {
    content: '';
    position: absolute;
    inset: -2px;
    border-radius: 50%;
    border: 2px solid var(--kkg-gold, #d4a017);
    opacity: 0;
    animation: kkgFabPulse 2.5s ease-in-out infinite;
}
@keyframes kkgFabPulse {
    0%,100% { opacity: 0; transform: scale(1); }
    50%     { opacity: 0.4; transform: scale(1.15); }
}

/* Expanded mini-buttons */
.kkg-mobile-fab-items {
    display: none;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 10px;
    align-items: center;
}
.kkg-mobile-fab.open .kkg-mobile-fab-items {
    display: flex;
    animation: kkgFabSlideUp 0.3s ease-out;
}
@keyframes kkgFabSlideUp {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}
.kkg-mobile-fab-item {
    width: 44px; height: 44px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
    color: #fff;
    text-decoration: none;
    box-shadow: 0 3px 12px rgba(0,0,0,0.2);
    transition: transform 0.2s;
}
.kkg-mobile-fab-item:active { transform: scale(0.92); }
.kkg-mobile-fab-item.call   { background: linear-gradient(135deg, #1a8754, #146c41); }
.kkg-mobile-fab-item.wa     { background: linear-gradient(135deg, #25d366, #128c46); }
.kkg-mobile-fab-item.chat   { background: linear-gradient(135deg, var(--kkg-green, #2d5016), var(--kkg-green-light, #4a7c2e)); border: 2px solid var(--kkg-gold, #d4a017); }

/* FAB badge for chat notifications */
.kkg-fab-badge {
    position: absolute;
    top: -4px; right: -4px;
    background: var(--kkg-gold, #d4a017);
    color: var(--kkg-dark, #1a3009);
    font-size: 0.65rem;
    font-weight: 700;
    width: 18px; height: 18px;
    border-radius: 50%;
    display: none;
    align-items: center; justify-content: center;
    border: 1px solid #fff;
}
.kkg-fab-badge.show { display: flex; }

/* ===== RESPONSIVE SWITCH ===== */
@media (max-width: 768px) {
    .kkg-float-stack { display: none !important; }
    .kkg-mobile-fab { display: block !important; }
    /* Prevent content from being hidden behind FAB */
    body { padding-bottom: 85px !important; }
    /* Hide FAB when mobile menu is open */
    body.nav-open .kkg-mobile-fab { display: none !important; }
}
@media (min-width: 769px) {
    .kkg-mobile-fab { display: none !important; }
}
</style>

<!-- ===== DESKTOP: 3 stacked floating buttons ===== -->
<div class="kkg-float-stack">
    {{-- Call --}}
    <a href="tel:{{ preg_replace('/\s+/', '', $settings['contact_phone1'] ?? '+917006596673') }}" class="kkg-float-btn kkg-call-btn" aria-label="Call us" title="Call KKG Saaj">
        <i class="bi bi-telephone-fill"></i>
        <span class="kkg-float-label" data-i18n-match>Call Us</span>
    </a>
    {{-- WhatsApp --}}
    <div class="kkg-float-btn kkg-wa-btn" style="cursor:pointer;" id="kkgWaDesktopBtn" aria-label="WhatsApp us" title="WhatsApp">
        <i class="bi bi-whatsapp"></i>
        <span class="kkg-float-label" data-i18n-match>WhatsApp</span>
    </div>
    {{-- Chatbot --}}
    <div class="kkg-float-btn kkg-chat-float" id="kkg-chat-float-btn" aria-label="Open chatbot" title="Ask the Assistant">
        <i class="bi bi-chat-dots-fill"></i>
        <span class="kkg-float-label" data-i18n-match>Ask Assistant</span>
        <span class="kkg-fab-badge" id="kkg-chat-float-badge">!</span>
    </div>
</div>

<!-- WhatsApp quick menu (desktop) -->
<div id="kkg-wa-menu" class="kkg-wa-quick-menu">
    <a href="https://wa.me/{{ $settings['contact_whatsapp'] ?? '917006596673' }}?text=I%20want%20to%20register%20for%20PM-KISAN%20scheme" target="_blank" class="d-block text-decoration-none px-2 py-1 small rounded hover-bg-light">📋 PM-KISAN Registration</a>
    <a href="https://wa.me/{{ $settings['contact_whatsapp'] ?? '917006596673' }}?text=I%20want%20to%20apply%20for%20KCC%20loan" target="_blank" class="d-block text-decoration-none px-2 py-1 small rounded hover-bg-light">💰 KCC Loan</a>
    <a href="https://wa.me/{{ $settings['contact_whatsapp'] ?? '917006596673' }}?text=What%20seeds%20are%20available%20and%20at%20what%20price" target="_blank" class="d-block text-decoration-none px-2 py-1 small rounded hover-bg-light">🌱 Seed Availability</a>
    <a href="https://wa.me/{{ $settings['contact_whatsapp'] ?? '917006596673' }}?text=I%20need%20technical%20advice%20about%20my%20crop" target="_blank" class="d-block text-decoration-none px-2 py-1 small rounded hover-bg-light">🧑‍🌾 Technical Advice</a>
    <a href="https://wa.me/{{ $settings['contact_whatsapp'] ?? '917006596673' }}?text=I%20want%20to%20buy%20fertilizers%20on%20subsidy" target="_blank" class="d-block text-decoration-none px-2 py-1 small rounded hover-bg-light">🧪 Fertilizers</a>
    <a href="https://wa.me/{{ $settings['contact_whatsapp'] ?? '917006596673' }}?text=Hello%2C%20I%20have%20a%20question" target="_blank" class="d-block text-decoration-none px-2 py-1 small rounded hover-bg-light" style="color:var(--kkg-green); font-weight:600;">💬 General Query</a>
</div>

<!-- ===== MOBILE: single FAB ===== -->
<div class="kkg-mobile-fab" id="kkgMobileFab">
    <!-- Expanded items (appear above toggle) -->
    <div class="kkg-mobile-fab-items">
        <a href="tel:{{ preg_replace('/\s+/', '', $settings['contact_phone1'] ?? '+917006596673') }}" class="kkg-mobile-fab-item call" aria-label="Call us">
            <i class="bi bi-telephone-fill"></i>
        </a>
        <a href="https://wa.me/{{ $settings['contact_whatsapp'] ?? '917006596673' }}?text=Hello%2C%20I%20have%20a%20question" target="_blank" class="kkg-mobile-fab-item wa" aria-label="WhatsApp us">
            <i class="bi bi-whatsapp"></i>
        </a>
        <div class="kkg-mobile-fab-item chat" id="kkg-mobile-chat-btn" aria-label="Open chatbot">
            <i class="bi bi-chat-dots-fill"></i>
        </div>
    </div>
    <!-- Toggle button -->
    <button class="kkg-mobile-fab-toggle" id="kkgFabToggle" aria-label="Quick actions" aria-expanded="false">
        <i class="bi bi-plus-lg"></i>
        <span class="kkg-fab-badge" id="kkg-fab-badge">!</span>
    </button>
</div>

<script>
(function() {
    try {
        // ===== Desktop WhatsApp quick menu =====
        var waBtn = document.getElementById('kkgWaDesktopBtn');
        var waMenu = document.getElementById('kkg-wa-menu');
        if (waBtn && waMenu) {
            waBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                waMenu.style.display = (waMenu.style.display === 'block') ? 'none' : 'block';
            });
            document.addEventListener('click', function(e) {
                if (!e.target.closest('#kkgWaDesktopBtn') && !e.target.closest('#kkg-wa-menu')) {
                    waMenu.style.display = 'none';
                }
            });
        }

        // ===== Desktop chatbot toggle =====
        var chatDesktop = document.getElementById('kkg-chat-float-btn');
        var chatWindow = document.getElementById('kkg-chat-window');
        if (chatDesktop) {
            chatDesktop.addEventListener('click', function() {
                if (typeof window.kkgToggleChat === 'function') {
                    window.kkgToggleChat();
                } else if (chatWindow) {
                    chatWindow.classList.toggle('open');
                }
                var badge = document.getElementById('kkg-chat-float-badge');
                if (badge) badge.classList.remove('show');
            });
        }

        // ===== Mobile FAB toggle =====
        var fab = document.getElementById('kkgMobileFab');
        var fabToggle = document.getElementById('kkgFabToggle');
        if (fab && fabToggle) {
            fabToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                var isOpen = fab.classList.toggle('open');
                fabToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                // Collapse when clicking outside
                if (isOpen) {
                    setTimeout(function() {
                        document.addEventListener('click', closeFabOnOutside);
                    }, 10);
                }
            });
        }
        function closeFabOnOutside(e) {
            if (fab && !fab.contains(e.target)) {
                fab.classList.remove('open');
                if (fabToggle) fabToggle.setAttribute('aria-expanded', 'false');
                document.removeEventListener('click', closeFabOnOutside);
            }
        }

        // ===== Mobile chatbot button inside FAB =====
        var mobileChat = document.getElementById('kkg-mobile-chat-btn');
        if (mobileChat) {
            mobileChat.addEventListener('click', function() {
                if (typeof window.kkgToggleChat === 'function') {
                    window.kkgToggleChat();
                } else if (chatWindow) {
                    chatWindow.classList.toggle('open');
                }
                if (fab) { fab.classList.remove('open'); if (fabToggle) fabToggle.setAttribute('aria-expanded','false'); }
            });
        }

        // ===== Sync chat badge to FAB badge =====
        var chatBadge = document.getElementById('kkg-chat-float-badge');
        var fabBadge = document.getElementById('kkg-fab-badge');
        if (chatBadge && fabBadge) {
            var observer = new MutationObserver(function() {
                if (chatBadge.classList.contains('show')) {
                    fabBadge.classList.add('show');
                } else {
                    fabBadge.classList.remove('show');
                }
            });
            observer.observe(chatBadge, { attributes: true, attributeFilter: ['class'] });
        }

        // ===== Hide FAB when mobile menu opens =====
        var navCollapse = document.getElementById('navMain');
        if (navCollapse) {
            var observer2 = new MutationObserver(function() {
                if (navCollapse.classList.contains('show')) {
                    document.body.classList.add('nav-open');
                    if (fab) fab.classList.remove('open');
                } else {
                    document.body.classList.remove('nav-open');
                }
            });
            observer2.observe(navCollapse, { attributes: true, attributeFilter: ['class'] });
        }
    } catch(err) {
        console.warn('Floating shortcuts JS error (non-fatal):', err.message);
    }
})();
</script>
