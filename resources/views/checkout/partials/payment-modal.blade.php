<!-- 4. Modal Encaissement & Pavé Numérique Tactile (Calculatrice Compacte - Étape 2/2) -->
<div id="checkout-payment-modal" class="hidden fixed inset-0" style="display: none; position: fixed; inset: 0; z-index: 999999; background-color: rgba(2, 6, 23, 0.75); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); align-items: center; justify-content: center; padding: 12px;" onclick="if(event.target === this) closeCheckoutPaymentModal()">
    <div class="bg-slate-900 border border-slate-700/80 rounded-2xl shadow-2xl overflow-hidden transform transition-all animate-in fade-in zoom-in-95 duration-150" style="width: 100%; max-width: 415px; max-height: 94vh; display: flex; flex-direction: column; margin: auto;" onclick="event.stopPropagation()">
        
        <!-- Header -->
        <div class="px-4 py-2.5 bg-slate-800/90 border-b border-slate-700/80 flex justify-between items-center shrink-0">
            <div class="flex items-center space-x-2.5">
                <div class="h-8 w-8 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 flex items-center justify-center text-base shadow-inner">
                    💰
                </div>
                <div>
                    <div class="flex items-center gap-1.5">
                        <h3 class="text-xs font-extrabold text-white font-display flex items-center space-x-1.5">
                            <span>Règlement & Acompte</span>
                            <span id="cpay-ticket-badge" class="text-sky-400 font-mono text-[11px] px-1.5 py-0.2 rounded bg-sky-950/80 border border-sky-500/30">#...</span>
                        </h3>
                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 uppercase">Étape 2/2</span>
                    </div>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <p class="text-[10px] text-slate-400">Client : <span id="cpay-client-name" class="font-bold text-slate-200">Client Passage</span></p>
                        <button type="button" onclick="changeClientFromPaymentModal()" class="text-[10px] text-indigo-400 hover:text-indigo-300 underline font-semibold cursor-pointer" title="Changer de client (Retour à l'étape 1)">
                            (Changer)
                        </button>
                    </div>
                </div>
            </div>
            <button type="button" onclick="closeCheckoutPaymentModal()" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-700/60 transition-colors cursor-pointer" title="Fermer">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Body -->
        <div class="p-3.5 space-y-2.5 overflow-y-auto">
            <!-- Financial Recap Strip (Net, Versé, Solde) -->
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 6px;" class="p-2 bg-slate-950/70 border border-slate-800 rounded-xl text-center font-mono">
                <div class="bg-slate-900/70 p-1.5 rounded-lg border border-slate-800/90 flex flex-col justify-center">
                    <span class="text-[9px] uppercase font-sans font-bold text-slate-400 block mb-0.5 whitespace-nowrap">Net à Payer</span>
                    <span id="cpay-total-net" class="text-xs sm:text-sm font-black text-indigo-400 font-mono">0 DA</span>
                </div>
                <div class="bg-slate-900/70 p-1.5 rounded-lg border border-slate-800/90 flex flex-col justify-center">
                    <span class="text-[9px] uppercase font-sans font-bold text-slate-400 block mb-0.5 whitespace-nowrap">Acompte Perçu</span>
                    <span id="cpay-paid-display" class="text-xs sm:text-sm font-black text-emerald-400 font-mono">0 DA</span>
                </div>
                <div class="bg-slate-900/70 p-1.5 rounded-lg border border-slate-800/90 flex flex-col justify-center">
                    <span class="text-[9px] uppercase font-sans font-bold text-slate-400 block mb-0.5 whitespace-nowrap">Reste Solde</span>
                    <span id="cpay-balance-display" class="text-xs sm:text-sm font-black text-amber-400 font-mono">0 DA</span>
                </div>
            </div>

            <!-- Interactive Calculator Display Screen (Number cleanly inside) -->
            <div class="bg-slate-950 border-2 border-slate-700/80 focus-within:border-emerald-500/80 rounded-xl p-2.5 px-3.5 transition-all shadow-inner flex items-center justify-between overflow-hidden">
                <div class="shrink-0 pr-2">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Versement / Acompte :</span>
                    <span class="text-[9px] text-slate-500 font-sans">Pavé tactile</span>
                </div>
                <div class="flex items-baseline justify-end space-x-1.5 flex-1 min-w-0 pr-1">
                    <input type="text" id="cpay-input-value" value="0" readonly
                           style="background: transparent; border: none; outline: none; font-size: 1.65rem; font-weight: 900; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; text-align: right; color: #34d399; width: 100%; max-width: 140px; cursor: default; padding: 0 4px;"
                           class="select-all">
                    <span class="text-xs font-bold text-emerald-500 font-mono shrink-0">DA</span>
                </div>
            </div>

            <!-- Dynamic Feedback (Monnaie à rendre OU Solde différé OU Payé en totalité) -->
            <div id="cpay-feedback-container">
                <!-- Change box (if input > net) -->
                <div id="cpay-change-box" class="hidden p-2 rounded-xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-between text-xs">
                    <span class="text-emerald-300 font-bold flex items-center space-x-1.5">
                        <span>💵</span>
                        <span>Monnaie à rendre au client :</span>
                    </span>
                    <span id="cpay-change-val" class="font-mono font-black text-emerald-300 text-xs">0 DA</span>
                </div>
                <!-- Balance box (if input < net) -->
                <div id="cpay-partial-box" class="p-2 rounded-xl bg-amber-500/15 border border-amber-500/30 flex items-center justify-between text-xs">
                    <span class="text-amber-300 font-bold flex items-center space-x-1.5">
                        <span>📝</span>
                        <span>Reste à payer au retrait (Solde) :</span>
                    </span>
                    <span id="cpay-partial-val" class="font-mono font-black text-amber-300 text-xs">0 DA</span>
                </div>
                <!-- Fully paid box (if input == net) -->
                <div id="cpay-full-box" class="hidden p-2 rounded-xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-between text-xs">
                    <span class="text-emerald-300 font-bold flex items-center space-x-1.5">
                        <span>✅</span>
                        <span>Commande réglée en totalité</span>
                    </span>
                    <span class="font-mono font-bold text-emerald-300 text-xs">Solde 0 DA</span>
                </div>
            </div>

            <!-- Quick Preset: Totalité seule sur la ligne -->
            <div>
                <button type="button" onclick="cpaySetPreset('exact')" 
                        class="w-full py-2 px-3 bg-indigo-600/25 hover:bg-indigo-600 text-indigo-300 hover:text-white rounded-xl text-xs font-bold border border-indigo-500/40 transition-all cursor-pointer text-center active:scale-98 shadow-sm flex items-center justify-center space-x-2">
                    <svg class="h-4 w-4 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <span>Payer la totalité (Net)</span>
                </button>
            </div>

            <!-- Tactile Numeric Keypad (4x3 Grid) -->
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px;" class="pt-0.5">
                <button type="button" onclick="cpayPressKey('7')" class="cpay-key">7</button>
                <button type="button" onclick="cpayPressKey('8')" class="cpay-key">8</button>
                <button type="button" onclick="cpayPressKey('9')" class="cpay-key">9</button>

                <button type="button" onclick="cpayPressKey('4')" class="cpay-key">4</button>
                <button type="button" onclick="cpayPressKey('5')" class="cpay-key">5</button>
                <button type="button" onclick="cpayPressKey('6')" class="cpay-key">6</button>

                <button type="button" onclick="cpayPressKey('1')" class="cpay-key">1</button>
                <button type="button" onclick="cpayPressKey('2')" class="cpay-key">2</button>
                <button type="button" onclick="cpayPressKey('3')" class="cpay-key">3</button>

                <button type="button" onclick="cpayClear()" class="cpay-key-action bg-rose-500/20 hover:bg-rose-500/30 text-rose-400 border border-rose-500/40 font-black">
                    C
                </button>
                <button type="button" onclick="cpayPressKey('0')" class="cpay-key">0</button>
                <button type="button" onclick="cpayPressKey('00')" class="cpay-key text-base font-bold">00</button>
            </div>
            
            <!-- Backspace button (full-width) -->
            <div class="pt-0.5">
                <button type="button" onclick="cpayBackspace()" class="w-full py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white font-bold text-xs border border-slate-700 flex items-center justify-center space-x-2 transition-all active:scale-95 cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2M3 12l6.414-6.414a2 2 0 011.414-.586H19a2 2 0 012 2v10a2 2 0 01-2 2h-9.172a2 2 0 01-1.414-.586L3 12z" />
                    </svg>
                    <span>Effacer (⌫)</span>
                </button>
            </div>
        </div>

        <!-- Footer / Confirm Validation & Print -->
        <div class="p-3 bg-slate-800/90 border-t border-slate-700/80 space-y-2 shrink-0">
            <button type="button" onclick="cpayConfirmAndSubmit()" 
                    class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-500 text-white font-display font-extrabold text-xs sm:text-sm rounded-xl shadow-lg shadow-emerald-600/30 active:scale-98 transition-all flex items-center justify-center space-x-2 cursor-pointer">
                <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
                <span id="cpay-submit-btn-label">Valider sans acompte</span>
            </button>
            <div class="flex items-center gap-2">
                <button type="button" onclick="changeClientFromPaymentModal()" 
                        class="flex-1 py-1.5 text-xs font-semibold text-indigo-300 hover:text-white bg-slate-800 hover:bg-slate-750 border border-slate-700 rounded-lg transition-colors text-center cursor-pointer flex items-center justify-center gap-1 shadow-xs">
                    <span>←</span>
                    <span>Étape 1 : Client</span>
                </button>
                <button type="button" onclick="closeCheckoutPaymentModal()" 
                        class="flex-1 py-1.5 text-xs font-semibold text-slate-400 hover:text-white hover:bg-slate-700/40 rounded-lg transition-colors text-center cursor-pointer">
                    Annuler
                </button>
            </div>
        </div>
    </div>
</div>
