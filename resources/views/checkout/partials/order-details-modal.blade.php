<!-- Modal Détails de la Commande (Au centre de l'écran avec scroll) -->
<div id="billing-expanded-view" class="hidden fixed inset-0 bg-slate-950/75 z-50 flex items-center justify-center p-3 sm:p-4" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);" onclick="if(event.target === this) closePaymentView()">
    <div class="bg-slate-900 border border-slate-700/80 rounded-2xl w-full max-w-lg flex flex-col shadow-2xl overflow-hidden transform scale-100 transition-all max-h-[90vh]" onclick="event.stopPropagation()">
        
        <!-- Header -->
        <div class="px-5 py-3.5 bg-slate-800/95 border-b border-slate-700/80 flex justify-between items-center shrink-0">
            <div class="flex items-center space-x-3">
                <div class="h-9 w-9 rounded-xl bg-indigo-500/15 border border-indigo-500/30 text-indigo-400 flex items-center justify-center text-lg shadow-inner">
                    ⚙️
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-white font-display">Détails de la Commande</h3>
                    <p class="text-[11px] text-slate-400">N° Ticket, date de livraison, remise, mode express et remarques</p>
                </div>
            </div>
            <button type="button" onclick="closePaymentView()" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-slate-800 transition-colors cursor-pointer" title="Fermer">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Scrollable Modal Body -->
        <div class="p-5 space-y-4 overflow-y-auto max-h-[68vh] flex-1">
            <!-- TOP ROW: Ticket N° & Delivery Date & Express Mode -->
            <div class="bg-slate-850/90 p-3 rounded-xl border border-slate-700/80 space-y-3 shadow-inner">
                @php
                    $activeTicketNo = (isset($editingOrder) && $editingOrder) ? $editingOrder->ticket_number : ($nextTicketNumber ?? '000001');
                    $isAdmin = Auth::check() && Auth::user()->role === 'admin';
                @endphp
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[10px] font-bold text-amber-400 uppercase tracking-wider mb-1 flex items-center justify-between">
                            <span>Caisse Ticket N°</span>
                            @if($isAdmin)
                                <span class="text-[8px] text-amber-400/80 font-normal lowercase">(modifiable admin)</span>
                            @else
                                <span class="text-[8px] text-slate-400/80 font-normal lowercase">(fixe)</span>
                            @endif
                        </label>
                        @if($isAdmin)
                            <input type="text" id="ticket-number-input" value="{{ $activeTicketNo }}"
                                   oninput="updateCollapsedTicketBadge(this.value)"
                                   class="w-full bg-slate-900 border border-amber-500/60 focus:border-amber-400 rounded-lg px-2.5 py-2 text-xs text-amber-300 font-mono font-bold text-center focus:outline-none focus:ring-1 focus:ring-amber-500"
                                   title="Administrateur : vous pouvez modifier le numéro de ce ticket">
                        @else
                            <input type="text" id="ticket-number-input" value="{{ $activeTicketNo }}" readonly
                                   class="w-full bg-slate-900 border border-slate-700/80 rounded-lg px-2.5 py-2 text-xs text-amber-400 font-mono font-bold text-center cursor-not-allowed"
                                   title="Numéro de ticket généré pour cette commande">
                        @endif
                    </div>

                    <div>
                        <label class="block text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Livraison Prévue</label>
                        <input type="date" id="delivery-date-input" 
                               onchange="updateCollapsedDateBadge(this.value)"
                               class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500 font-mono">
                    </div>
                </div>

                <!-- Express Mode Toggle Switch -->
                <div class="flex items-center justify-between p-2.5 rounded-lg bg-red-500/10 border border-red-500/20 hover:bg-red-500/20 transition-all select-none">
                    <div class="flex items-center space-x-2">
                        <span class="flex h-2.5 w-2.5 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-500"></span>
                        </span>
                        <div>
                            <span class="text-xs font-black text-red-400 uppercase tracking-wider block">Commande Express</span>
                            <span class="text-[10px] text-red-300/70">Tarif doublé pour traitement prioritaire</span>
                        </div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="express-toggle-input" onchange="toggleExpressMode()" class="sr-only peer">
                        <div class="w-9 h-5 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-red-600"></div>
                    </label>
                </div>
            </div>

            <!-- Billing Recap -->
            <div class="bg-slate-850/60 p-3 rounded-xl border border-slate-800 space-y-2.5 text-xs">
                <!-- Sous-total brut -->
                <div class="flex justify-between items-center text-slate-400">
                    <span>Sous-total brut</span>
                    <span id="total-brut" class="font-bold font-mono text-slate-200 text-sm">0.00 DA</span>
                </div>

                <!-- Total weight for kilo service -->
                <div id="cart-kilo-weight-badge-expanded" class="hidden flex items-center justify-between bg-amber-500/10 border border-amber-500/20 px-2.5 py-1.5 rounded-lg text-amber-400">
                    <span class="text-[10px] font-bold uppercase tracking-wider flex items-center space-x-1">
                        <span>⚖️ Poids Total (Au Kilo)</span>
                    </span>
                    <span id="total-weight-expanded" class="text-xs font-mono font-black">0.00 kg (0 g)</span>
                </div>

                <!-- Discount Input & Type -->
                <div class="flex items-center justify-between gap-2 pt-1 border-t border-slate-800/80">
                    <div class="flex items-center space-x-1.5 shrink-0">
                        <span class="font-semibold text-indigo-400 uppercase tracking-wider text-[10px]">Remise</span>
                        <select id="discount-type-select" onchange="changeDiscountType()" 
                                class="bg-slate-900 border border-slate-700 rounded text-[10px] font-bold text-indigo-300 py-1 px-1.5 focus:outline-none">
                            @if(auth()->user()->role === 'admin')
                                <option value="percent">%</option>
                                <option value="fixed">DA</option>
                            @else
                                <option value="fixed" selected>DA</option>
                            @endif
                        </select>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-[10px] text-slate-500">(<span id="discount-display-percent">0</span>%)</span>
                        <input type="number" id="discount-percent-input" oninput="updateCustomDiscount()" value="0" min="0" step="1"
                               class="w-24 bg-slate-900 border border-slate-700 text-indigo-400 rounded-lg px-2 py-1 text-xs text-right font-bold focus:outline-none focus:border-indigo-500 font-mono">
                        <span id="total-discount" class="text-indigo-400 font-bold font-mono w-20 text-right">- 0 DA</span>
                    </div>
                </div>

                <!-- Deposit amount paid -->
                <div class="flex items-center justify-between pt-1 border-t border-slate-800/80">
                    <span class="font-semibold text-slate-400 uppercase tracking-wider text-[10px]">Acompte payé</span>
                    <div class="flex items-center space-x-1.5">
                        <input type="number" id="paid-amount-input" oninput="updateCartCalculations()" onclick="startCheckoutValidationFlow()" value="0" min="0" step="10"
                               class="w-24 bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs text-right font-bold text-white focus:outline-none focus:border-indigo-500 font-mono cursor-pointer" title="Cliquer pour ouvrir le pavé tactile">
                        <button type="button" onclick="startCheckoutValidationFlow()" 
                                class="px-2.5 py-1 bg-indigo-600/30 hover:bg-indigo-600 border border-indigo-500/40 text-indigo-300 hover:text-white rounded-lg text-[11px] font-bold transition-all cursor-pointer" title="Ouvrir le pavé tactile">
                            🔢 Pavé
                        </button>
                    </div>
                </div>

                <!-- Net à Payer (Grand Total Box) -->
                <div class="flex items-center justify-between bg-indigo-500/10 p-2.5 rounded-xl border border-indigo-500/20 my-1">
                    <span class="text-xs font-bold text-indigo-400 uppercase tracking-wider">Net à Payer</span>
                    <span id="total-net-expanded" class="text-base font-black text-indigo-400 font-mono">0.00 DA</span>
                </div>

                <!-- Remaining balance (Solde Box) -->
                <div class="flex items-center justify-between bg-amber-500/10 p-2.5 rounded-xl border border-amber-500/20 my-1">
                    <span class="text-xs font-bold text-amber-500 uppercase tracking-wider">Reste à payer (Solde)</span>
                    <span id="remaining-balance" class="text-base font-black text-amber-500 font-mono">0.00 DA</span>
                </div>
            </div>

            <!-- Notes & Print settings -->
            <div class="space-y-3 pt-1">
                <div>
                    <label class="block text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Remarques / Notes du ticket</label>
                    <input type="text" id="remarks-input" placeholder="Ex: suspendu, urgent, client fidèle..."
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-slate-200 placeholder-slate-600 focus:outline-none focus:border-indigo-500">
                </div>

                <!-- No Print Checkbox -->
                <div class="flex items-center space-x-2 py-1 select-none">
                    <input type="checkbox" id="no-print-toggle" class="rounded border-slate-700 bg-slate-900 text-indigo-600 focus:ring-indigo-500 cursor-pointer h-4 w-4">
                    <label for="no-print-toggle" class="text-xs font-semibold text-slate-300 cursor-pointer">Ne pas imprimer de ticket</label>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="p-4 bg-slate-800/95 border-t border-slate-700/80 flex items-center justify-between gap-3 shrink-0">
            <button type="button" onclick="closePaymentView()" 
                    class="flex-1 py-2.5 px-4 bg-slate-800 hover:bg-slate-750 border border-slate-700 text-slate-300 hover:text-white rounded-xl text-xs font-bold transition-colors cursor-pointer text-center">
                ✓ Enregistrer & Fermer
            </button>
            <button type="button" onclick="closePaymentView(); startCheckoutValidationFlow();" 
                    class="flex-1 py-2.5 px-4 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-bold shadow-lg shadow-indigo-600/20 active:translate-y-0.5 transition-all cursor-pointer flex items-center justify-center space-x-1.5">
                <span>Valider la Commande ➜</span>
            </button>
        </div>
    </div>
</div>
