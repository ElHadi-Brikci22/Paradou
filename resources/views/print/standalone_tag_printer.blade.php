<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impression Autonome d'Étiquettes Cintres</title>
    <!-- Google Fonts & Tailwind CDN -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                        }
                    }
                }
            }
        }
    </script>
    <style id="dynamic-print-style">
        /* Print Styling: Exact fit for physical sticker rolls (Height: 20mm), Zero Margins */
        @media print {
            .no-print {
                display: none !important;
            }
            @page {
                margin: 0mm !important;
                size: auto;
            }
            html, body {
                width: 100% !important;
                height: auto !important;
                margin: 0 !important;
                padding: 0 !important;
                overflow: hidden !important;
                background: #ffffff !important;
                color: #000000 !important;
                font-family: Arial, Helvetica, sans-serif !important;
            }
            #print-mount {
                display: block !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .print-tag-wrapper {
                width: 48mm !important;
                max-width: 48mm !important;
                height: 20mm !important;
                max-height: 20mm !important;
                margin-left: 1mm !important;
                margin-right: 0 !important;
                margin-top: 0 !important;
                margin-bottom: 0 !important;
                padding: 0 !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                box-sizing: border-box !important;
                overflow: hidden !important;
            }
            .print-tag-wrapper:not(:last-child) {
                page-break-after: always !important;
                break-after: page !important;
            }
            .print-tag-wrapper:last-child {
                page-break-after: avoid !important;
                break-after: avoid !important;
                page-break-before: avoid !important;
                break-before: avoid !important;
                margin-bottom: 0 !important;
                padding-bottom: 0 !important;
            }
            .print-tag-card {
                width: 100% !important;
                height: 20mm !important;
                max-height: 20mm !important;
                margin: 0 !important;
                border: none !important;
                padding: 0 !important;
                background: #ffffff !important;
                color: #000000 !important;
                border-radius: 0 !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: center !important;
                justify-content: space-between !important;
                text-align: center !important;
                box-sizing: border-box !important;
                overflow: hidden !important;
            }
            .print-ticket-no-container {
                flex: 1 !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                text-align: center !important;
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
                box-sizing: border-box !important;
            }
            .print-ticket-no {
                font-size: 58px !important;
                font-weight: 900 !important;
                text-align: center !important;
                line-height: 0.8 !important;
                letter-spacing: -1px !important;
                font-family: Arial, Helvetica, sans-serif !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                white-space: nowrap !important;
                transform: scaleY(1.15) !important;
                transform-origin: center center !important;
            }
            .print-footer-row {
                font-size: 8px !important;
                font-weight: 900 !important;
                display: flex !important;
                justify-content: space-between !important;
                align-items: center !important;
                width: 100% !important;
                border-top: 1px dashed #000000 !important;
                padding-top: 0.5mm !important;
                padding-left: 1mm !important;
                padding-right: 1mm !important;
                margin-top: 0 !important;
                box-sizing: border-box !important;
            }
            .print-cut-space, .print-tag-wrapper:last-child .print-cut-space {
                display: none !important;
                height: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen font-sans flex flex-col justify-center items-center p-4 antialiased selection:bg-brand-500 selection:text-white">

    <!-- Standalone Container Card -->
    <div class="no-print max-w-md w-full bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl space-y-6">
        
        <!-- Header -->
        <div class="text-center space-y-1.5">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-brand-600 to-indigo-400 mx-auto flex items-center justify-center shadow-lg shadow-brand-500/25 mb-3">
                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h10M7 11h10M7 15h10M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z" />
                </svg>
            </div>
            <h1 class="text-xl font-extrabold text-white tracking-tight">Impression Étiquette Cintre</h1>
            <p class="text-xs text-brand-400 font-bold bg-brand-500/10 py-1 px-3 rounded-full inline-block border border-brand-500/20">Configuration Application Officielle</p>
        </div>

        <!-- Main Form -->
        <div class="space-y-5">
            
            <!-- Number Input Box -->
            <div class="space-y-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 text-center">Numéro de Ticket</label>
                <div class="relative">
                    <input type="text" id="input-number" value="42" autofocus
                        class="w-full bg-slate-950 border-2 border-brand-500/50 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/20 rounded-2xl px-4 py-4 text-center text-4xl font-mono font-black text-white placeholder-slate-700 transition-all outline-none tracking-widest"
                        placeholder="42" oninput="updatePreview()" onkeydown="handleKeyDown(event)">
                </div>
            </div>

            <!-- Quantity Selector Widget -->
            <div class="space-y-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 text-center">Nombre d'Étiquettes à Imprimer</label>

                <div class="flex items-center justify-center gap-3">
                    <button type="button" onclick="adjustCount(-1)" 
                        class="w-12 h-12 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-black text-2xl flex items-center justify-center transition-all cursor-pointer active:scale-95 border border-slate-700">
                        -
                    </button>
                    <input type="number" id="input-count" value="1" min="1" max="99"
                        class="w-24 text-center bg-slate-950 border border-slate-700 rounded-xl py-2 text-3xl font-mono font-black text-white outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                        oninput="updatePreview()">
                    <button type="button" onclick="adjustCount(1)" 
                        class="w-12 h-12 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-black text-2xl flex items-center justify-center transition-all cursor-pointer active:scale-95 border border-slate-700">
                        +
                    </button>
                </div>

                <!-- Presets -->
                <div class="flex items-center justify-center gap-2 pt-1 flex-wrap">
                    <button type="button" onclick="setCount(1)" class="px-3 py-1.5 rounded-lg border border-slate-700 bg-slate-800/80 hover:bg-brand-600 text-slate-200 hover:text-white font-bold text-xs transition-all cursor-pointer">1</button>
                    <button type="button" onclick="setCount(2)" class="px-3 py-1.5 rounded-lg border border-slate-700 bg-slate-800/80 hover:bg-brand-600 text-slate-200 hover:text-white font-bold text-xs transition-all cursor-pointer">2</button>
                    <button type="button" onclick="setCount(3)" class="px-3 py-1.5 rounded-lg border border-slate-700 bg-slate-800/80 hover:bg-brand-600 text-slate-200 hover:text-white font-bold text-xs transition-all cursor-pointer">3</button>
                    <button type="button" onclick="setCount(4)" class="px-3 py-1.5 rounded-lg border border-slate-700 bg-slate-800/80 hover:bg-brand-600 text-slate-200 hover:text-white font-bold text-xs transition-all cursor-pointer">4</button>
                    <button type="button" onclick="setCount(5)" class="px-3 py-1.5 rounded-lg border border-slate-700 bg-slate-800/80 hover:bg-brand-600 text-slate-200 hover:text-white font-bold text-xs transition-all cursor-pointer">5</button>
                    <button type="button" onclick="setCount(10)" class="px-3.5 py-1.5 rounded-lg border border-slate-700 bg-slate-800/80 hover:bg-brand-600 text-slate-200 hover:text-white font-bold text-xs transition-all cursor-pointer">10</button>
                </div>
            </div>

            <!-- Format Chooser -->
            <div class="space-y-1.5">
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 text-center">Format Imprimante</label>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" id="format-btn-app" onclick="setFormat('app')" class="px-2 py-2 rounded-xl border-2 border-brand-500 bg-brand-500/20 text-white font-bold text-[11px] text-center transition-all cursor-pointer">
                        App (45×34)
                    </button>
                    <button type="button" id="format-btn-compact" onclick="setFormat('compact')" class="px-2 py-2 rounded-xl border border-slate-700 bg-slate-800 text-slate-300 font-bold text-[11px] text-center transition-all cursor-pointer">
                        30×20 mm
                    </button>
                    <button type="button" id="format-btn-roll" onclick="setFormat('roll')" class="px-2 py-2 rounded-xl border border-slate-700 bg-slate-800 text-slate-300 font-bold text-[11px] text-center transition-all cursor-pointer">
                        POS (80mm)
                    </button>
                </div>
            </div>

            <!-- Graphical Tuning Panel -->
            <details class="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden group">
                <summary class="px-4 py-3 bg-slate-900/80 hover:bg-slate-800 flex items-center justify-between cursor-pointer select-none border-b border-slate-800/50 transition-all">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                        <span class="text-xs font-bold text-slate-200 uppercase tracking-wider">🎛️ Personnalisation & Alignement</span>
                    </div>
                    <span class="text-xs text-brand-400 font-bold group-open:rotate-180 transition-transform">▼</span>
                </summary>
                
                <div class="p-4 space-y-3.5 bg-slate-950/60 text-xs">
                    <!-- Font Size Slider -->
                    <div class="space-y-1">
                        <div class="flex justify-between items-center text-slate-300 font-semibold">
                            <span>Taille de la police (Hauteur)</span>
                            <span id="val-font-size" class="font-mono text-brand-400 font-bold">58px</span>
                        </div>
                        <input type="range" id="cfg-font-size" min="30" max="80" value="58" step="1" oninput="updateConfig()"
                            class="w-full accent-brand-500 bg-slate-800 h-1.5 rounded-lg appearance-none cursor-pointer">
                    </div>

                    <!-- Vertical Scale Y -->
                    <div class="space-y-1">
                        <div class="flex justify-between items-center text-slate-300 font-semibold">
                            <span>Échelle Étirement Vertical (scaleY)</span>
                            <span id="val-scale-y" class="font-mono text-brand-400 font-bold">1.15x</span>
                        </div>
                        <input type="range" id="cfg-scale-y" min="80" max="160" value="115" step="5" oninput="updateConfig()"
                            class="w-full accent-brand-500 bg-slate-800 h-1.5 rounded-lg appearance-none cursor-pointer">
                    </div>

                    <!-- Margin Left (X Offset) -->
                    <div class="space-y-1">
                        <div class="flex justify-between items-center text-slate-300 font-semibold">
                            <span>Position Horizontale (Décalage Gauche)</span>
                            <span id="val-margin-left" class="font-mono text-brand-400 font-bold">1mm</span>
                        </div>
                        <input type="range" id="cfg-margin-left" min="0" max="15" value="1" step="0.5" oninput="updateConfig()"
                            class="w-full accent-brand-500 bg-slate-800 h-1.5 rounded-lg appearance-none cursor-pointer">
                    </div>

                    <!-- Margin Top (Y Offset) -->
                    <div class="space-y-1">
                        <div class="flex justify-between items-center text-slate-300 font-semibold">
                            <span>Position Verticale (Décalage Haut/Bas)</span>
                            <span id="val-margin-top" class="font-mono text-brand-400 font-bold">0mm</span>
                        </div>
                        <input type="range" id="cfg-margin-top" min="-5" max="10" value="0" step="0.5" oninput="updateConfig()"
                            class="w-full accent-brand-500 bg-slate-800 h-1.5 rounded-lg appearance-none cursor-pointer">
                    </div>

                    <!-- Letter Spacing -->
                    <div class="space-y-1">
                        <div class="flex justify-between items-center text-slate-300 font-semibold">
                            <span>Espacement entre les chiffres</span>
                            <span id="val-letter-spacing" class="font-mono text-brand-400 font-bold">-1px</span>
                        </div>
                        <input type="range" id="cfg-letter-spacing" min="-4" max="5" value="-1" step="0.5" oninput="updateConfig()"
                            class="w-full accent-brand-500 bg-slate-800 h-1.5 rounded-lg appearance-none cursor-pointer">
                    </div>

                    <!-- Ticket Width -->
                    <div class="space-y-1">
                        <div class="flex justify-between items-center text-slate-300 font-semibold">
                            <span>Largeur Utile de l'Équiquette</span>
                            <span id="val-ticket-width" class="font-mono text-brand-400 font-bold">48mm</span>
                        </div>
                        <input type="range" id="cfg-ticket-width" min="35" max="50" value="48" step="1" oninput="updateConfig()"
                            class="w-full accent-brand-500 bg-slate-800 h-1.5 rounded-lg appearance-none cursor-pointer">
                    </div>

                    <!-- Reset Button -->
                    <button type="button" onclick="resetConfig()" class="w-full py-1.5 mt-2 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold rounded-xl transition-all cursor-pointer border border-slate-700">
                        🔄 Réinitialiser les réglages par défaut
                    </button>
                </div>
            </details>

            <!-- Real-time Ticket Preview Mockup -->
            <div class="bg-slate-950 border border-slate-800 rounded-2xl p-4 flex flex-col items-center justify-center">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Aperçu Réel Ticket</span>
                <div id="preview-card-box" class="w-[220px] bg-white text-black p-2.5 rounded border-none flex flex-col justify-between items-center text-center shadow-xl space-y-2">
                    <div class="flex-1 flex items-center justify-center w-full py-2 px-1 overflow-hidden">
                        <div id="prev-num" class="text-6xl font-black font-sans text-black leading-none w-full text-center transition-all">42</div>
                    </div>
                    <div class="w-full flex items-center justify-between text-[10px] font-black border-t border-dashed border-black pt-1.5">
                        <span id="prev-qty-badge" class="bg-black text-white text-[9px] font-bold px-1.5 py-0.5 rounded">1/1</span>
                        <span id="prev-date">09/10/2026</span>
                    </div>
                </div>
            </div>

            <!-- Print Button -->
            <button type="button" onclick="triggerPrint()" 
                class="w-full bg-gradient-to-r from-brand-600 to-indigo-600 hover:from-brand-500 hover:to-indigo-500 text-white font-black text-lg py-4 px-6 rounded-2xl shadow-xl shadow-brand-600/35 hover:shadow-brand-500/50 transition-all flex items-center justify-center gap-3 cursor-pointer active:scale-98">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 012-2H9a2 2 0 01-2 2v4h10z" />
                </svg>
                <span>⚡ IMPRIMER LES ÉTIQUETTES</span>
            </button>
        </div>

        <p class="text-[11px] text-slate-500 text-center font-medium">Touche <kbd class="px-1.5 py-0.5 bg-slate-800 border border-slate-700 rounded text-slate-300 font-mono">Entrée</kbd> pour imprimer et incrémenter le numéro.</p>
    </div>

    <!-- Hidden Print Mount Container -->
    <div id="print-mount" class="hidden"></div>

    <!-- JavaScript Logic -->
    <script>
        let currentFormat = 'app';

        document.addEventListener("DOMContentLoaded", () => {
            loadSavedConfig();
            updateConfig();
        });

        function getConfig() {
            return {
                fontSize: parseFloat(document.getElementById('cfg-font-size')?.value || 58),
                scaleY: parseFloat(document.getElementById('cfg-scale-y')?.value || 115) / 100,
                marginLeft: parseFloat(document.getElementById('cfg-margin-left')?.value || 1),
                marginTop: parseFloat(document.getElementById('cfg-margin-top')?.value || 0),
                letterSpacing: parseFloat(document.getElementById('cfg-letter-spacing')?.value || -1),
                ticketWidth: parseFloat(document.getElementById('cfg-ticket-width')?.value || 48)
            };
        }

        function loadSavedConfig() {
            const saved = localStorage.getItem('tag_printer_custom_cfg');
            if (saved) {
                try {
                    const data = JSON.parse(saved);
                    if (data.fontSize !== undefined) document.getElementById('cfg-font-size').value = data.fontSize;
                    if (data.scaleY !== undefined) document.getElementById('cfg-scale-y').value = data.scaleY;
                    if (data.marginLeft !== undefined) document.getElementById('cfg-margin-left').value = data.marginLeft;
                    if (data.marginTop !== undefined) document.getElementById('cfg-margin-top').value = data.marginTop;
                    if (data.letterSpacing !== undefined) document.getElementById('cfg-letter-spacing').value = data.letterSpacing;
                    if (data.ticketWidth !== undefined) document.getElementById('cfg-ticket-width').value = data.ticketWidth;
                } catch(e) {}
            }
        }

        function updateConfig() {
            const cfg = getConfig();

            // Update badge labels
            if (document.getElementById('val-font-size')) document.getElementById('val-font-size').innerText = `${cfg.fontSize}px`;
            if (document.getElementById('val-scale-y')) document.getElementById('val-scale-y').innerText = `${cfg.scaleY.toFixed(2)}x`;
            if (document.getElementById('val-margin-left')) document.getElementById('val-margin-left').innerText = `${cfg.marginLeft}mm`;
            if (document.getElementById('val-margin-top')) document.getElementById('val-margin-top').innerText = `${cfg.marginTop}mm`;
            if (document.getElementById('val-letter-spacing')) document.getElementById('val-letter-spacing').innerText = `${cfg.letterSpacing}px`;
            if (document.getElementById('val-ticket-width')) document.getElementById('val-ticket-width').innerText = `${cfg.ticketWidth}mm`;

            // Save to LocalStorage
            localStorage.setItem('tag_printer_custom_cfg', JSON.stringify({
                fontSize: cfg.fontSize,
                scaleY: Math.round(cfg.scaleY * 100),
                marginLeft: cfg.marginLeft,
                marginTop: cfg.marginTop,
                letterSpacing: cfg.letterSpacing,
                ticketWidth: cfg.ticketWidth
            }));

            // Update real-time screen preview box
            const prevNum = document.getElementById('prev-num');
            if (prevNum) {
                prevNum.style.fontSize = `${Math.min(56, cfg.fontSize)}px`;
                prevNum.style.transform = `scaleY(${cfg.scaleY}) translateY(${cfg.marginTop}px)`;
                prevNum.style.letterSpacing = `${cfg.letterSpacing}px`;
            }

            // Update dynamic print stylesheet
            setFormat(currentFormat);
            updatePreview();
        }

        function resetConfig() {
            if (document.getElementById('cfg-font-size')) document.getElementById('cfg-font-size').value = 58;
            if (document.getElementById('cfg-scale-y')) document.getElementById('cfg-scale-y').value = 115;
            if (document.getElementById('cfg-margin-left')) document.getElementById('cfg-margin-left').value = 1;
            if (document.getElementById('cfg-margin-top')) document.getElementById('cfg-margin-top').value = 0;
            if (document.getElementById('cfg-letter-spacing')) document.getElementById('cfg-letter-spacing').value = -1;
            if (document.getElementById('cfg-ticket-width')) document.getElementById('cfg-ticket-width').value = 48;
            updateConfig();
        }

        function adjustCount(delta) {
            const input = document.getElementById('input-count');
            let val = parseInt(input.value) || 1;
            val = Math.max(1, Math.min(99, val + delta));
            input.value = val;
            updatePreview();
        }

        function setCount(val) {
            document.getElementById('input-count').value = val;
            updatePreview();
        }

        function setFormat(format) {
            currentFormat = format;
            const btnApp = document.getElementById('format-btn-app');
            const btnCompact = document.getElementById('format-btn-compact');
            const btnRoll = document.getElementById('format-btn-roll');
            const printStyle = document.getElementById('dynamic-print-style');

            btnApp.className = "px-2 py-2 rounded-xl border border-slate-700 bg-slate-800 text-slate-300 font-bold text-[11px] text-center transition-all cursor-pointer";
            btnCompact.className = "px-2 py-2 rounded-xl border border-slate-700 bg-slate-800 text-slate-300 font-bold text-[11px] text-center transition-all cursor-pointer";
            btnRoll.className = "px-2 py-2 rounded-xl border border-slate-700 bg-slate-800 text-slate-300 font-bold text-[11px] text-center transition-all cursor-pointer";

            const cfg = getConfig();

            if (format === 'app' || format === '37x20') {
                btnApp.className = "px-2 py-2 rounded-xl border-2 border-brand-500 bg-brand-500/20 text-white font-bold text-[11px] text-center transition-all cursor-pointer";

                printStyle.innerHTML = `
                    @media print {
                        .no-print { display: none !important; }
                        @page { margin: 0mm !important; size: auto; }
                        html, body { width: 100% !important; height: auto !important; margin: 0 !important; padding: 0 !important; overflow: hidden !important; background: #ffffff !important; color: #000000 !important; font-family: Arial, sans-serif !important; }
                        #print-mount { display: block !important; width: 100% !important; margin: 0 !important; padding: 0 !important; }
                        .print-tag-wrapper { width: ${cfg.ticketWidth}mm !important; max-width: ${cfg.ticketWidth}mm !important; height: 20mm !important; max-height: 20mm !important; margin-left: ${cfg.marginLeft}mm !important; margin-top: ${cfg.marginTop}mm !important; margin-right: 0 !important; margin-bottom: 0 !important; padding: 0 !important; page-break-inside: avoid !important; break-inside: avoid !important; box-sizing: border-box !important; overflow: hidden !important; }
                        .print-tag-wrapper:not(:last-child) { page-break-after: always !important; break-after: page !important; }
                        .print-tag-wrapper:last-child { page-break-after: avoid !important; break-after: avoid !important; page-break-before: avoid !important; break-before: avoid !important; margin-bottom: 0 !important; padding-bottom: 0 !important; }
                        .print-tag-card { width: 100% !important; height: 20mm !important; max-height: 20mm !important; margin: 0 !important; border: none !important; padding: 0 !important; background: #ffffff !important; color: #000000 !important; border-radius: 0 !important; display: flex !important; flex-direction: column !important; align-items: center !important; justify-content: space-between !important; text-align: center !important; box-sizing: border-box !important; overflow: hidden !important; }
                        .print-ticket-no-container { flex: 1 !important; display: flex !important; align-items: center !important; justify-content: center !important; text-align: center !important; width: 100% !important; padding: 0 !important; margin: 0 !important; box-sizing: border-box !important; }
                        .print-ticket-no { font-size: ${cfg.fontSize}px !important; font-weight: 900 !important; text-align: center !important; line-height: 0.8 !important; letter-spacing: ${cfg.letterSpacing}px !important; font-family: Arial, sans-serif !important; margin: 0 !important; padding: 0 !important; width: 100% !important; white-space: nowrap !important; transform: scaleY(${cfg.scaleY}) !important; transform-origin: center center !important; }
                        .print-footer-row { font-size: 8px !important; font-weight: 900 !important; display: flex !important; justify-content: space-between !important; align-items: center !important; width: 100% !important; border-top: 1px dashed #000000 !important; padding-top: 0.5mm !important; padding-left: 1mm !important; padding-right: 1mm !important; margin-top: 0 !important; box-sizing: border-box !important; }
                        .print-cut-space, .print-tag-wrapper:last-child .print-cut-space { display: none !important; height: 0 !important; margin: 0 !important; padding: 0 !important; }
                    }
                `;
            } else if (format === 'compact') {
                btnCompact.className = "px-2 py-2 rounded-xl border-2 border-brand-500 bg-brand-500/20 text-white font-bold text-[11px] text-center transition-all cursor-pointer";

                printStyle.innerHTML = `
                    @media print {
                        .no-print { display: none !important; }
                        @page { margin: 0mm !important; size: 30mm 20mm; }
                        html, body { width: 30mm !important; max-width: 30mm !important; height: auto !important; max-height: 100% !important; margin: 0 !important; padding: 0 !important; overflow: hidden !important; background: #ffffff !important; color: #000000 !important; font-family: Arial, sans-serif !important; }
                        .print-tag-wrapper { width: 29mm !important; max-width: 29mm !important; height: 19mm !important; margin: 0 auto !important; padding-top: 0.5mm !important; padding-left: 0.5mm !important; padding-right: 0.5mm !important; page-break-after: always !important; break-after: page !important; page-break-inside: avoid !important; break-inside: avoid !important; box-sizing: border-box !important; overflow: hidden !important; }
                        .print-tag-wrapper:last-child { page-break-after: avoid !important; break-after: avoid !important; page-break-before: avoid !important; break-before: avoid !important; }
                        .print-tag-card { width: 100% !important; height: 18mm !important; border: 2px solid #000000 !important; padding: 0.5mm 0.5mm !important; background: #ffffff !important; color: #000000 !important; border-radius: 3px !important; display: flex !important; flex-direction: column !important; align-items: center !important; justify-content: space-between !important; text-align: center !important; box-sizing: border-box !important; overflow: hidden !important; }
                        .print-ticket-no-container { flex: 1 !important; display: flex !important; align-items: center !important; justify-content: center !important; text-align: center !important; width: 100% !important; padding: 0 !important; box-sizing: border-box !important; }
                        .print-ticket-no { font-size: 22px !important; font-weight: 900 !important; text-align: center !important; line-height: 1 !important; letter-spacing: 0.5px !important; font-family: Arial, sans-serif !important; margin: 0 !important; padding: 0 !important; width: 100% !important; word-break: break-all !important; }
                        .print-footer-row { font-size: 7.5px !important; font-weight: 900 !important; display: flex !important; justify-content: space-between !important; align-items: center !important; width: 100% !important; border-top: 1px dashed #000000 !important; padding-top: 0.5mm !important; }
                        .print-cut-space, .print-tag-wrapper:last-child .print-cut-space { display: none !important; height: 0 !important; margin: 0 !important; padding: 0 !important; }
                    }
                `;
            } else {
                btnRoll.className = "px-2 py-2 rounded-xl border-2 border-brand-500 bg-brand-500/20 text-white font-bold text-[11px] text-center transition-all cursor-pointer";

                printStyle.innerHTML = `
                    @media print {
                        .no-print { display: none !important; }
                        @page { margin: 0mm !important; size: 80mm auto; }
                        html, body { width: 100% !important; max-width: 80mm !important; height: auto !important; margin: 0 !important; padding: 0 !important; overflow: visible !important; background: #ffffff !important; color: #000000 !important; font-family: Arial, sans-serif !important; }
                        .print-tag-wrapper { width: 100% !important; max-width: 76mm !important; margin: 0 auto !important; padding-top: 2mm !important; page-break-after: always !important; break-after: page !important; page-break-inside: avoid !important; break-inside: avoid !important; box-sizing: border-box !important; }
                        .print-tag-wrapper:last-child { page-break-after: avoid !important; break-after: avoid !important; page-break-before: avoid !important; break-before: avoid !important; }
                        .print-tag-card { width: 100% !important; height: auto !important; min-height: 28mm !important; border: 2px solid #000000 !important; padding: 3mm 2mm !important; background: #ffffff !important; color: #000000 !important; border-radius: 4px !important; display: flex !important; flex-direction: column !important; align-items: center !important; justify-content: space-between !important; text-align: center !important; box-sizing: border-box !important; }
                        .print-ticket-no-container { flex: 1 !important; display: flex !important; align-items: center !important; justify-content: center !important; text-align: center !important; width: 100% !important; padding: 0 1mm !important; box-sizing: border-box !important; }
                        .print-ticket-no { font-size: 36px !important; font-weight: 900 !important; text-align: center !important; line-height: 1 !important; letter-spacing: 1px !important; font-family: Arial, sans-serif !important; margin: 2mm 0 !important; width: 100% !important; }
                        .print-footer-row { font-size: 10px !important; font-weight: 900 !important; display: flex !important; justify-content: space-between !important; align-items: center !important; width: 100% !important; border-top: 1px dashed #000000 !important; padding-top: 1.5mm !important; margin-top: 2mm !important; }
                        .print-cut-space { height: 12mm !important; width: 100% !important; clear: both !important; }
                        .print-tag-wrapper:last-child .print-cut-space { display: none !important; height: 0 !important; }
                    }
                `;
            }
        }

        function updatePreview() {
            const num = document.getElementById('input-number').value || '0';
            const count = parseInt(document.getElementById('input-count').value) || 1;
            const today = new Date();
            const dateStr = `${String(today.getDate()).padStart(2, '0')}/${String(today.getMonth() + 1).padStart(2, '0')}/${today.getFullYear()}`;

            document.getElementById('prev-num').innerText = num;
            document.getElementById('prev-qty-badge').innerText = count > 1 ? `1/${count}` : `1/1`;
            document.getElementById('prev-date').innerText = dateStr;
        }

        function handleKeyDown(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                triggerPrint();
            }
        }

        function triggerPrint() {
            const num = document.getElementById('input-number').value || '0';
            const count = Math.max(1, parseInt(document.getElementById('input-count').value) || 1);
            const today = new Date();
            const dateStr = `${String(today.getDate()).padStart(2, '0')}/${String(today.getMonth() + 1).padStart(2, '0')}/${today.getFullYear()}`;

            const mount = document.getElementById('print-mount');
            mount.innerHTML = '';

            for (let i = 0; i < count; i++) {
                const tagWrapper = document.createElement('div');
                tagWrapper.className = 'print-tag-wrapper';
                
                let qtyBadge = count > 1 ? `<span style="background:#000;color:#fff;padding:0 3px;border-radius:2px;font-size:9px;">${i + 1}/${count}</span>` : '';
                let cutSpaceHtml = (i < count - 1 && currentFormat === 'roll') ? `<div class="print-cut-space"></div>` : '';

                tagWrapper.innerHTML = `
                    <div class="print-tag-card">
                        <div class="print-ticket-no-container">
                            <div class="print-ticket-no">${num}</div>
                        </div>
                        <div class="print-footer-row">
                            ${qtyBadge}
                            <span>${dateStr}</span>
                        </div>
                    </div>
                    ${cutSpaceHtml}
                `;
                mount.appendChild(tagWrapper);
            }

            mount.classList.remove('hidden');
            window.print();
            mount.classList.add('hidden');

            // Auto-increment number if numeric
            if (!isNaN(num)) {
                const nextNum = String(parseInt(num, 10) + 1).padStart(num.length, '0');
                document.getElementById('input-number').value = nextNum;
                updatePreview();
            }
        }
    </script>
</body>
</html>
