{{-- Fitur Aksesibilitas Disabilitas Suara (Text-to-Speech per Elemen) --}}
<div id="rstn-voice-widget" data-voice-ignore="true" class="fixed bottom-20 right-4 md:bottom-6 md:right-6 z-50">
    <button
        id="rstn-voice-toggle"
        type="button"
        aria-pressed="false"
        aria-label="Aktifkan Mode Suara Disabilitas"
        title="Mode Suara Disabilitas (OFF)"
        data-voice-ignore="true"
        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-[#0f2942] hover:bg-[#0b1e32] text-white text-sm font-bold shadow-lg shadow-slate-900/25 border border-white/15 transition-all duration-200 cursor-pointer select-none focus:outline-none focus:ring-4 focus:ring-teal-500/40"
    >
        {{-- Indikator aktif halus saat ON --}}
        <span id="rstn-voice-dot" class="relative hidden h-2 w-2 shrink-0" aria-hidden="true">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-300 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-300"></span>
        </span>

        {{-- Icon Speaker OFF --}}
        <svg id="rstn-voice-icon-off" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
            <line x1="23" y1="9" x2="17" y2="15"></line>
            <line x1="17" y1="9" x2="23" y2="15"></line>
        </svg>

        {{-- Icon Speaker ON --}}
        <svg id="rstn-voice-icon-on" class="w-4 h-4 shrink-0 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
            <path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path>
            <path d="M19.07 4.93a10 10 0 0 1 0 14.14"></path>
        </svg>

        <span id="rstn-voice-label" class="tracking-wide leading-none">OFF</span>
    </button>
</div>

<script>
    (function () {
        if (window.__rstnVoiceReaderInitialized) return;
        window.__rstnVoiceReaderInitialized = true;

        const STORAGE_KEY = 'rstn_voice_reader';
        const synth = 'speechSynthesis' in window ? window.speechSynthesis : null;

        const toggleBtn = document.getElementById('rstn-voice-toggle');
        const labelEl = document.getElementById('rstn-voice-label');
        const iconOn = document.getElementById('rstn-voice-icon-on');
        const iconOff = document.getElementById('rstn-voice-icon-off');
        const dotEl = document.getElementById('rstn-voice-dot');

        if (!toggleBtn) return;

        let enabled = localStorage.getItem(STORAGE_KEY) === '1';
        let activeEl = null;
        let hoverTimer = null;
        let speakDelayTimer = null;
        let preferredVoice = null;
        let currentUtterance = null;
        let pendingBlockedText = '';

        const BLOCK_TEXT_SELECTOR = 'h1, h2, h3, h4, h5, h6, p, li, label, td, th, dt, dd, figcaption, blockquote, summary';
        const INTERACTIVE_SELECTOR = 'a, button, [role="button"], input, textarea, select';
        const LEAF_SELECTOR = BLOCK_TEXT_SELECTOR + ', ' + INTERACTIVE_SELECTOR + ', img[alt], [aria-label]';

        function pickIndonesianVoice() {
            if (!synth) return null;
            const voices = synth.getVoices() || [];
            if (!voices.length) return null;

            const idVoices = voices.filter(
                (v) =>
                    (v.lang && v.lang.toLowerCase().startsWith('id')) ||
                    (v.name && v.name.toLowerCase().includes('indonesia'))
            );

            if (!idVoices.length) return null;

            // Utamakan suara lokal agar stabil dan tidak gagal saat jaringan lambat, lalu fallback ke suara Indonesia lainnya
            return (
                idVoices.find((v) => v.localService && v.lang.toLowerCase() === 'id-id') ||
                idVoices.find((v) => v.localService) ||
                idVoices.find((v) => v.lang.toLowerCase() === 'id-id') ||
                idVoices[0]
            );
        }

        if (synth) {
            preferredVoice = pickIndonesianVoice();
            synth.addEventListener?.('voiceschanged', function () {
                preferredVoice = pickIndonesianVoice();
            });
        }

        function updateButtonUI() {
            toggleBtn.setAttribute('aria-pressed', enabled ? 'true' : 'false');
            toggleBtn.setAttribute(
                'aria-label',
                enabled ? 'Matikan Mode Suara Disabilitas' : 'Aktifkan Mode Suara Disabilitas'
            );
            toggleBtn.setAttribute(
                'title',
                enabled ? 'Mode Suara Disabilitas (ON) — Klik untuk mematikan' : 'Mode Suara Disabilitas (OFF) — Klik untuk mengaktifkan'
            );
            labelEl.textContent = enabled ? 'ON' : 'OFF';

            if (enabled) {
                toggleBtn.classList.remove('bg-[#0f2942]', 'hover:bg-[#0b1e32]', 'shadow-slate-900/25');
                toggleBtn.classList.add('bg-[#007b83]', 'hover:bg-[#00646b]', 'shadow-[#007b83]/35');
                iconOn.classList.remove('hidden');
                iconOff.classList.add('hidden');
                dotEl?.classList.remove('hidden');
                dotEl?.classList.add('flex');
            } else {
                toggleBtn.classList.remove('bg-[#007b83]', 'hover:bg-[#00646b]', 'shadow-[#007b83]/35');
                toggleBtn.classList.add('bg-[#0f2942]', 'hover:bg-[#0b1e32]', 'shadow-slate-900/25');
                iconOn.classList.add('hidden');
                iconOff.classList.remove('hidden');
                dotEl?.classList.add('hidden');
                dotEl?.classList.remove('flex');
            }
        }

        function stopSpeaking() {
            if (hoverTimer) {
                clearTimeout(hoverTimer);
                hoverTimer = null;
            }
            if (speakDelayTimer) {
                clearTimeout(speakDelayTimer);
                speakDelayTimer = null;
            }
            pendingBlockedText = '';
            currentUtterance = null;
            if (synth) {
                try {
                    synth.cancel();
                } catch (_) {}
            }
        }

        function speakText(text, useDefaultVoiceFallback) {
            if (!synth || !text) return;
            const cleaned = text.replace(/\s+/g, ' ').trim();
            if (!cleaned) return;

            if (speakDelayTimer) {
                clearTimeout(speakDelayTimer);
                speakDelayTimer = null;
            }

            try {
                if (synth.speaking || synth.pending) {
                    synth.cancel();
                }
                if (synth.paused) {
                    synth.resume();
                }
            } catch (_) {}

            // Jeda singkat setelah cancel() untuk menghindari bug Chromium/Edge yang menelan utterance
            speakDelayTimer = setTimeout(function () {
                if (!enabled && !useDefaultVoiceFallback) return;

                try {
                    const utterance = new SpeechSynthesisUtterance(cleaned);
                    utterance.lang = 'id-ID';
                    utterance.rate = 1;
                    utterance.pitch = 1;
                    utterance.volume = 1;

                    if (!useDefaultVoiceFallback) {
                        if (!preferredVoice) {
                            preferredVoice = pickIndonesianVoice();
                        }
                        if (preferredVoice) {
                            utterance.voice = preferredVoice;
                        }
                    }

                    utterance.onerror = function (event) {
                        const err = event && event.error;
                        if (err === 'canceled' || err === 'interrupted') return;

                        if (err === 'not-allowed') {
                            // Browser memblokir audio sebelum ada interaksi klik setelah refresh halaman
                            pendingBlockedText = cleaned;
                            return;
                        }

                        if (!useDefaultVoiceFallback) {
                            speakText(cleaned, true);
                        }
                    };

                    utterance.onend = function () {
                        if (currentUtterance === utterance) {
                            currentUtterance = null;
                        }
                    };

                    currentUtterance = utterance;
                    if (synth.paused) {
                        synth.resume();
                    }
                    synth.speak(utterance);
                } catch (_) {}
            }, 40);
        }

        function isIgnored(el) {
            if (!el || el.nodeType !== 1) return true;
            if (el.closest('[data-voice-ignore="true"]')) return true;
            const tag = el.tagName;
            return tag === 'HTML' || tag === 'BODY' || tag === 'SCRIPT' || tag === 'STYLE' || tag === 'NOSCRIPT';
        }

        function hasDirectText(el) {
            for (let i = 0; i < el.childNodes.length; i++) {
                const node = el.childNodes[i];
                if (node.nodeType === 3 && node.nodeValue && node.nodeValue.trim().length > 0) {
                    return true;
                }
            }
            return false;
        }

        function extractReadableText(el) {
            if (!el) return '';
            const tag = el.tagName;

            if (tag === 'IMG') {
                return (el.getAttribute('alt') || '').trim();
            }

            if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') {
                const ariaLabel = el.getAttribute('aria-label');
                if (ariaLabel) return ariaLabel.trim();

                if (el.id) {
                    const assocLabel = document.querySelector('label[for="' + CSS.escape(el.id) + '"]');
                    if (assocLabel && assocLabel.innerText) {
                        return assocLabel.innerText.trim();
                    }
                }

                if (tag === 'SELECT') {
                    const selected = el.options?.[el.selectedIndex];
                    if (selected && selected.text) return selected.text.trim();
                }

                return (el.getAttribute('placeholder') || el.value || '').trim();
            }

            const ariaLabel = el.getAttribute('aria-label');
            const text = (el.innerText || el.textContent || '').replace(/\s+/g, ' ').trim();

            if (!text && ariaLabel) {
                return ariaLabel.trim();
            }

            return text;
        }

        function findReadableElement(startNode) {
            if (!startNode) return null;
            let el = startNode.nodeType === 1 ? startNode : startNode.parentElement;
            if (!el || isIgnored(el)) return null;

            if (el.closest('svg')) {
                el = el.closest('svg').parentElement;
                if (!el || isIgnored(el)) return null;
            }

            const blockEl = el.closest(BLOCK_TEXT_SELECTOR);
            const interactiveEl = el.closest(INTERACTIVE_SELECTOR);

            let candidate = null;

            if (interactiveEl && !isIgnored(interactiveEl)) {
                const isCardLink =
                    interactiveEl.tagName === 'A' &&
                    interactiveEl.querySelector('h1, h2, h3, h4, h5, h6, p');

                if (isCardLink && blockEl && interactiveEl.contains(blockEl)) {
                    candidate = blockEl;
                } else {
                    candidate = interactiveEl;
                }
            } else if (blockEl && !isIgnored(blockEl)) {
                candidate = blockEl;
            } else {
                const leaf = el.closest(LEAF_SELECTOR);
                if (leaf && !isIgnored(leaf)) {
                    candidate = leaf;
                } else if (
                    el.tagName === 'SPAN' ||
                    el.tagName === 'STRONG' ||
                    el.tagName === 'EM' ||
                    el.tagName === 'SMALL' ||
                    (el.tagName === 'DIV' && hasDirectText(el))
                ) {
                    candidate = el;
                }
            }

            if (!candidate || isIgnored(candidate)) return null;

            const text = extractReadableText(candidate);
            if (!text || text.length > 800) return null;

            return { element: candidate, text: text };
        }

        function handleTarget(targetNode) {
            if (!enabled) return;

            const found = findReadableElement(targetNode);
            if (!found) return;

            if (activeEl === found.element) return;
            activeEl = found.element;

            if (hoverTimer) {
                clearTimeout(hoverTimer);
            }

            const textToRead = found.text;
            const targetEl = found.element;
            hoverTimer = setTimeout(function () {
                if (enabled && activeEl === targetEl) {
                    speakText(textToRead, false);
                }
            }, 90);
        }

        // Jika halaman baru di-refresh dalam kondisi ON, buka kunci audio otomatis pada klik/interaksi pertama
        function unlockAudioOnGesture() {
            if (!enabled || !pendingBlockedText) return;
            const toSpeak = pendingBlockedText;
            pendingBlockedText = '';
            speakText(toSpeak, false);
        }

        document.addEventListener('pointerdown', unlockAudioOnGesture, true);
        document.addEventListener('keydown', unlockAudioOnGesture, true);

        document.addEventListener('mouseover', function (e) {
            if (!enabled) return;
            handleTarget(e.target);
        }, true);

        document.addEventListener('focusin', function (e) {
            if (!enabled) return;
            handleTarget(e.target);
        }, true);

        document.addEventListener('mouseout', function (e) {
            if (!enabled || !activeEl) return;
            if (!e.relatedTarget || !activeEl.contains(e.relatedTarget)) {
                activeEl = null;
                if (hoverTimer) {
                    clearTimeout(hoverTimer);
                    hoverTimer = null;
                }
            }
        }, true);

        toggleBtn.addEventListener('click', function () {
            if (!synth) {
                alert('Browser Anda belum mendukung fitur pembaca suara (Text-to-Speech).');
                return;
            }

            enabled = !enabled;
            localStorage.setItem(STORAGE_KEY, enabled ? '1' : '0');
            updateButtonUI();

            if (enabled) {
                activeEl = null;
            } else {
                activeEl = null;
                stopSpeaking();
            }
        });

        window.addEventListener('beforeunload', function () {
            stopSpeaking();
        });

        updateButtonUI();
    })();
</script>
