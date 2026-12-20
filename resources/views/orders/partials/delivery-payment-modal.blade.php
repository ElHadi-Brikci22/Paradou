<!-- ================= DELIVERY PAYMENT & CREDIT MODAL ================= -->
<div id="delivery-payment-modal" class="hidden fixed inset-0 bg-slate-950/85 flex items-center justify-center p-4" style="backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); z-index: 60;">
    <div class="bg-slate-800 border border-slate-700 rounded-2xl w-full max-w-md p-6 shadow-2xl overflow-hidden flex flex-col space-y-5 animate-in fade-in zoom-in duration-150">
        
        <!-- Header -->
        <div class="flex items-start justify-between border-b border-slate-700/80 pb-4">
            <div class="flex items-center space-x-3">
                <div class="p-2.5 rounded-xl bg-emerald-500/15 border border-emerald-500/25 text-emerald-400 text-xl flex items-center justify-center">
                    💰
                </div>
                <div>
                    <div class="flex items-center space-x-2">
                        <h3 class="text-base font-bold text-white font-display">Paiement & Livraison</h3>
                        <span id="pay-modal-ticket-badge" class="px-2 py-0.5 rounded-md text-[11px] font-mono font-black bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">N° 000000</span>
                    </div>
                    <div class="flex items-center space-x-2 mt-1">
                        <span class="text-xs text-slate-400">Client :</span>
                        <span id="pay-modal-client-name" class="text-xs font-bold text-slate-200">Nom du client</span>
                        <span id="pay-modal-client-type-badge" class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-700 text-slate-300">Enregistré</span>
                    </div>
                </div>
            </div>
            <button onclick="closeDeliveryPaymentModal()" class="text-slate-400 hover:text-white p-1 rounded-lg transition-colors cursor-pointer">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Financial Breakdown Strip -->
        <div class="p-3.5 bg-slate-900/70 border border-slate-700/60 rounded-xl grid grid-cols-3 gap-2 text-center font-mono">
            <div>
                <p class="text-[10px] text-slate-400 uppercase font-sans font-medium">Montant Net</p>
                <p id="pay-modal-total-amount" class="text-sm font-bold text-white mt-0.5">0 DA</p>
            </div>
            <div>
                <p class="text-[10px] text-slate-400 uppercase font-sans font-medium">Acompte Versé</p>
                <p id="pay-modal-paid-amount" class="text-sm font-bold text-emerald-400 mt-0.5">0 DA</p>
            </div>
            <div>
                <p class="text-[10px] text-slate-400 uppercase font-sans font-medium">Solde Restant</p>
                <p id="pay-modal-balance-amount" class="text-sm font-bold text-amber-400 mt-0.5">0 DA</p>
            </div>
        </div>

        <!-- Cash input container (if balance > 0) -->
        <div id="pay-modal-cash-container" class="space-y-3">
            <div>
                <label for="pay-modal-cash-input" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5 flex items-center justify-between">
                    <span>Montant Reçu du Client</span>
                    <span class="text-[11px] font-normal text-slate-400">en Dinars (DA)</span>
                </label>
                <div class="relative">
                    <input type="number" id="pay-modal-cash-input" min="0" step="any"
                           oninput="onPayModalCashInput()"
                           onkeydown="if(event.key === 'Enter') { event.preventDefault(); submitDeliveryWithPayment(); }"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-xl font-bold font-mono text-right text-emerald-400 focus:outline-none focus:border-emerald-500 transition-colors"
                           placeholder="0">
                    <span class="absolute left-4 top-3.5 text-sm font-bold text-slate-500">DA</span>
                </div>
            </div>

            <!-- Quick shortcut buttons -->
            <div class="flex items-center space-x-2 pt-0.5" id="pay-modal-quick-buttons">
                <button type="button" onclick="setPayModalAmount('exact')" 
                        class="flex-1 py-1.5 px-2 bg-slate-700/60 hover:bg-slate-700 border border-slate-600 rounded-lg text-xs font-bold text-slate-200 transition-all cursor-pointer text-center">
                    Solde Exact (<span id="pay-modal-quick-exact">0</span> DA)
                </button>
                <button type="button" onclick="setPayModalAmount(500)" 
                        class="py-1.5 px-3 bg-slate-700/60 hover:bg-slate-700 border border-slate-600 rounded-lg text-xs font-bold text-slate-200 transition-all cursor-pointer">
                    500 DA
                </button>
                <button type="button" onclick="setPayModalAmount(1000)" 
                        class="py-1.5 px-3 bg-slate-700/60 hover:bg-slate-700 border border-slate-600 rounded-lg text-xs font-bold text-slate-200 transition-all cursor-pointer">
                    1000 DA
                </button>
                <button type="button" onclick="setPayModalAmount(2000)" 
                        class="py-1.5 px-3 bg-slate-700/60 hover:bg-slate-700 border border-slate-600 rounded-lg text-xs font-bold text-slate-200 transition-all cursor-pointer">
                    2000 DA
                </button>
            </div>

            <!-- Real-time calculation feedback (Change to return / Credit report / Warning) -->
            <div id="pay-modal-change-box" class="hidden p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-between text-xs">
                <span class="text-emerald-300 font-semibold flex items-center space-x-1.5">
                    <span>💵</span>
                    <span>Monnaie à rendre au client :</span>
                </span>
                <span id="pay-modal-change-val" class="font-mono font-bold text-emerald-300 text-sm">0 DA</span>
            </div>

            <div id="pay-modal-partial-box" class="hidden p-3 rounded-xl bg-amber-500/15 border border-amber-500/30 flex items-center justify-between text-xs">
                <span class="text-amber-300 font-semibold flex items-center space-x-1.5">
                    <span>📝</span>
                    <span>Reste différé en crédit :</span>
                </span>
                <span id="pay-modal-partial-val" class="font-mono font-bold text-amber-300 text-sm">0 DA</span>
            </div>

            <div id="pay-modal-guest-warning" class="hidden p-3 rounded-xl bg-rose-500/15 border border-rose-500/30 flex items-start space-x-2 text-xs text-rose-300">
                <span class="text-rose-400 mt-0.5">⚠️</span>
                <span><strong>Client Passager :</strong> Crédit refusé. Le solde intégral doit être payé pour pouvoir retirer la commande.</span>
            </div>
        </div>

        <!-- Zero balance notice (when order is already fully paid) -->
        <div id="pay-modal-zero-balance-box" class="hidden p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/25 text-center text-xs text-emerald-400 font-bold space-y-1">
            <p class="text-base">✅ Solde Intégralement Réglé</p>
            <p class="text-slate-300 font-normal">Aucun paiement restant. Cliquez ci-dessous pour confirmer la remise et finaliser la livraison.</p>
        </div>

        <!-- Action Buttons -->
        <div class="border-t border-slate-700/80 pt-4 space-y-2.5">
            <div class="grid grid-cols-2 gap-3" id="pay-modal-buttons-grid">
                <!-- Button Credit (ONLY visible for registered clients!) -->
                <button type="button" id="pay-modal-credit-btn" onclick="submitDeliveryAsCredit()"
                        class="w-full py-3 px-4 rounded-xl bg-amber-600 hover:bg-amber-500 active:translate-y-0.5 text-white font-bold font-display text-xs shadow-lg shadow-amber-600/10 transition-all flex items-center justify-center space-x-2 cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Crédit (0 DA perçu)</span>
                </button>

                <!-- Button Encaisser & Livrer -->
                <button type="button" id="pay-modal-submit-btn" onclick="submitDeliveryWithPayment()"
                        class="w-full py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 active:translate-y-0.5 text-white font-bold font-display text-xs shadow-lg shadow-emerald-600/10 transition-all flex items-center justify-center space-x-2 cursor-pointer col-span-1">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                    <span id="pay-modal-submit-btn-text">Encaisser & Livrer</span>
                </button>
            </div>

            <!-- Cancel / Back Button -->
            <button type="button" onclick="closeDeliveryPaymentModal()"
                    class="w-full py-2 px-4 rounded-xl text-xs font-semibold text-slate-400 hover:text-white hover:bg-slate-700/40 transition-colors text-center cursor-pointer">
                Retour
            </button>
        </div>

    </div>
</div>
