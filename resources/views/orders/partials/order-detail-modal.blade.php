<!-- ================= ORDER DETAIL & DELIVERY MODAL ================= -->
<div id="order-modal" class="hidden fixed inset-0 bg-slate-950/70 z-50 flex items-center justify-center p-4" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
    <div class="bg-slate-800 border border-slate-700 rounded-2xl w-[600px] max-h-[85vh] flex flex-col shadow-2xl overflow-hidden transform scale-100 transition-all">
        <!-- Header -->
        <div class="px-6 py-4 bg-slate-800 border-b border-slate-700 flex justify-between items-center">
            <div>
                <h3 class="text-base font-bold text-white font-display">Ticket N° <span id="modal-ticket-no" class="font-mono">081916</span></h3>
                <p class="text-xs text-slate-400">Client : <span id="modal-client-name" class="font-bold">Merad</span></p>
            </div>
            <div class="flex items-center space-x-3">
                @if(auth()->user()->role === 'admin')
                    <a id="modal-edit-order-link" href="#" 
                       class="hidden text-amber-500 hover:text-amber-400 p-1.5 bg-slate-700/50 hover:bg-slate-700 rounded-lg border border-slate-600 cursor-pointer" title="Modifier la commande">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </a>
                    <button onclick="deleteOrder(currentOrder.id, currentOrder.ticket_number, true)" 
                            class="text-rose-500 hover:text-rose-400 p-1.5 bg-slate-700/50 hover:bg-slate-700 rounded-lg border border-slate-600 cursor-pointer" title="Supprimer la commande">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                @endif
                <button type="button" 
                        onclick="event.stopPropagation(); openTicketPreview(currentOrder ? currentOrder.id : null, currentOrder ? currentOrder.ticket_number : '')" 
                        class="text-sky-400 hover:text-sky-300 p-1.5 bg-slate-700/50 hover:bg-slate-700 rounded-lg border border-slate-600 cursor-pointer transition-all shadow-sm" title="Aperçu du Ticket (Reçu / Cintre)">
                    <svg class="h-4 w-4 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </button>
                <button onclick="printOrder(currentOrder.id, 'ticket')" 
                        class="text-indigo-400 hover:text-indigo-300 p-1.5 bg-slate-700/50 hover:bg-slate-700 rounded-lg border border-slate-600 cursor-pointer" title="Imprimer Reçu Client">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                </button>
                <button onclick="printOrder(currentOrder.id, 'tags')" 
                        class="text-amber-500 hover:text-amber-400 p-1.5 bg-slate-700/50 hover:bg-slate-700 rounded-lg border border-slate-600 cursor-pointer" title="Imprimer Étiquettes Cintres">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M6 20h12a2 2 0 002-2V9a2 2 0 00-2-2H6a2 2 0 00-2 2v9a2 2 0 002 2z" />
                    </svg>
                </button>
                {{-- Bouton WhatsApp modal temporairement commenté --}}
                {{-- <button id="modal-whatsapp-btn" onclick="triggerModalWhatsApp()" 
                        class="hidden text-emerald-400 hover:text-emerald-300 p-1.5 bg-slate-700/50 hover:bg-slate-700 rounded-lg border border-slate-600 cursor-pointer" title="Notifier via WhatsApp">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.012 2c-5.506 0-9.988 4.482-9.988 9.988 0 1.761.458 3.414 1.258 4.86L2.001 22l5.342-1.401a9.92 9.92 0 0 0 4.669 1.178h.005c5.506 0 9.988-4.482 9.988-9.988C22 6.482 17.518 2 12.012 2zm6.208 14.194c-.273.766-1.579 1.482-2.164 1.554-.5.06-1.157.087-2.735-.536-2.022-.797-3.324-2.859-3.425-2.993-.102-.134-.817-1.084-.817-2.069 0-.985.518-1.468.702-1.661.184-.193.4-.241.533-.241H11c.102 0 .239-.038.375.292.136.33.461 1.127.502 1.21.041.083.068.179.014.288-.055.109-.082.179-.164.275-.082.096-.172.215-.246.29-.089.09-.181.187-.078.363.102.176.452.747.969 1.206.666.592 1.229.776 1.405.864.177.088.279.073.383-.046.104-.12.443-.514.562-.69.119-.176.239-.147.4-.087.162.06 1.025.483 1.222.581.197.098.328.147.376.228.048.081.048.468-.225 1.234z"/>
                    </svg>
                </button> --}}
                <button onclick="closeOrderDetailModal()" class="text-slate-400 hover:text-white">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Content -->
        <div class="p-6 overflow-y-auto space-y-6 flex-1">
            <!-- Items list with checkboxes -->
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Articles déposés (À marquer prêts)</span>
                    <span id="modal-articles-total-count" class="text-[10px] font-bold font-mono bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 px-2 py-0.5 rounded-full">0 article</span>
                </div>
                <div class="space-y-3" id="modal-items-container">
                    <!-- Populated by JS -->
                </div>
            </div>

            <!-- Order Total Weight Banner (If applicable) -->
            <div id="modal-order-weight-banner" class="hidden p-2.5 bg-amber-500/10 border border-amber-500/20 rounded-xl flex items-center justify-between text-amber-400">
                <span class="text-xs font-bold uppercase tracking-wider flex items-center space-x-1.5">
                    <span>⚖️</span>
                    <span>Poids Total Commande (Au Kilo)</span>
                </span>
                <span id="modal-order-weight-value" class="text-xs font-mono font-black">0.00 kg</span>
            </div>

            <!-- Total billing summary -->
            <div class="p-4 bg-slate-900/60 rounded-xl border border-slate-700/50 grid grid-cols-3 gap-4 text-center font-mono">
                <div>
                    <p class="text-[10px] text-slate-500 uppercase">Montant Net</p>
                    <p id="modal-total-amount" class="text-base font-bold text-white mt-1">1910 DA</p>
                </div>
                <div>
                    <p class="text-[10px] text-slate-500 uppercase">Acompte versé</p>
                    <p id="modal-paid-amount" class="text-base font-bold text-emerald-500 mt-1">0 DA</p>
                </div>
                <div>
                    <p class="text-[10px] text-slate-500 uppercase">Solde restant</p>
                    <p id="modal-balance-amount" class="text-base font-bold text-amber-500 mt-1">1910 DA</p>
                </div>
            </div>

            <!-- Delivery panel (Visible if not already delivered) -->
            <div id="modal-delivery-section" class="p-4 bg-indigo-600/10 border border-indigo-500/20 rounded-xl space-y-3">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-bold text-indigo-400 uppercase tracking-wider">Finaliser le Retrait & Livraison</h4>
                    <span class="text-[11px] text-slate-400">Préparez les articles puis cliquez sur Livrer</span>
                </div>

                <!-- Action buttons: Modifier (Sauvegarder) & Livraison -->
                <div class="grid grid-cols-2 gap-3 pt-1">
                    <button type="button" id="modal-save-changes-btn" onclick="saveOrderModalChanges()" 
                            class="w-full bg-amber-600 hover:bg-amber-500 active:translate-y-0.5 text-white font-display font-bold py-2.5 px-4 rounded-xl shadow-lg shadow-amber-600/10 transition-all flex items-center justify-center space-x-2 cursor-pointer">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span>Modifier</span>
                    </button>

                    <button type="button" id="modal-submit-delivery-btn" onclick="openDeliveryPaymentModal()" 
                            class="w-full bg-emerald-600 hover:bg-emerald-500 active:translate-y-0.5 text-white font-display font-bold py-2.5 px-4 rounded-xl shadow-lg shadow-emerald-600/10 transition-all flex items-center justify-center space-x-2 cursor-pointer">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                        <span id="modal-delivery-btn-text">Livrer articles prêts</span>
                    </button>
                </div>
            </div>

            <!-- Settle Credit section (Visible if completely delivered with remaining balance) -->
            <div id="modal-credit-settle-section" class="hidden p-4 bg-amber-500/10 border border-amber-500/25 rounded-xl space-y-3">
                <div>
                    <h4 class="text-xs font-bold text-amber-400 uppercase tracking-wider flex items-center space-x-1.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>Règlement du Solde Restant (Crédit)</span>
                    </h4>
                    <p class="text-[11px] text-slate-300 mt-1">Ce ticket a été remis au client avec un crédit. Solde restant impayé : <span id="credit-settle-balance" class="font-bold text-amber-400 font-mono">0 DA</span>.</p>
                </div>

                <div class="flex items-center justify-between gap-4 pt-1">
                    <div class="flex items-center space-x-2">
                        <span class="text-xs text-slate-400">Montant Reçu (DA):</span>
                        <input type="number" id="credit-settle-input" value="0" min="1" 
                               class="w-32 bg-slate-900 border border-slate-700 rounded-md px-2.5 py-1 text-sm font-bold text-right text-white focus:outline-none focus:border-amber-500">
                    </div>

                    <button type="button" id="credit-settle-btn" onclick="submitCreditSettlement()" 
                            class="bg-amber-600 hover:bg-amber-500 active:translate-y-0.5 text-white font-display font-bold py-2 px-4 rounded-xl shadow-lg shadow-amber-600/10 transition-all flex items-center space-x-2 cursor-pointer text-xs">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Encaisser & Solder</span>
                    </button>
                </div>
            </div>

            <!-- Already delivered label -->
            <div id="modal-delivered-alert" class="hidden p-4 bg-blue-500/10 border border-blue-500/20 rounded-xl text-center text-xs font-bold text-blue-400 uppercase">
                Ce ticket a été totalement retiré et clôturé le <span id="modal-delivered-date" class="font-mono">29/09/2021 à 12:00</span>.
            </div>
        </div>
    </div>
</div>
