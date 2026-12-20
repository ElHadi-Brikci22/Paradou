<!-- 3. Client Selection Modal (Étape 1/2 de la commande) -->
<div id="client-select-modal" class="hidden fixed inset-0 bg-slate-950/75 z-50 flex items-center justify-center p-3 sm:p-4" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);" onclick="if(event.target === this) closeClientSelectionModal()">
    <div class="bg-slate-900 border border-slate-700/80 rounded-2xl w-full max-w-lg flex flex-col shadow-2xl overflow-hidden transform scale-100 transition-all" onclick="event.stopPropagation()">
        <!-- Header -->
        <div class="px-5 py-3.5 bg-slate-800/95 border-b border-slate-700/80 flex justify-between items-center shrink-0">
            <div class="flex items-center space-x-3">
                <div class="h-9 w-9 rounded-xl bg-indigo-500/15 border border-indigo-500/30 text-indigo-400 flex items-center justify-center text-lg shadow-inner">
                    👤
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm sm:text-base font-bold text-white font-display" id="client-modal-title">Choix du Client</h3>
                        <span id="client-modal-step-badge" class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 uppercase tracking-wider">Étape 1/2</span>
                    </div>
                    <p id="client-modal-subtitle" class="text-[11px] text-slate-400">Sélectionnez un client existant, créez-en un nouveau ou passez en passager</p>
                </div>
            </div>
            <button onclick="closeClientSelectionModal()" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-slate-800 transition-colors cursor-pointer" title="Fermer">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Content -->
        <div class="p-5 space-y-4 max-h-[80vh] overflow-y-auto">
            <!-- Current Client Quick Continue Banner -->
            <div id="client-modal-current-box" class="p-3 bg-slate-800/80 border border-slate-700/80 rounded-xl flex items-center justify-between gap-3 shadow-xs">
                <div class="min-w-0 flex items-center gap-2.5">
                    <div class="h-8 w-8 rounded-lg bg-emerald-500/20 border border-emerald-500/40 text-emerald-400 flex items-center justify-center text-xs shrink-0 font-bold">
                        ✓
                    </div>
                    <div class="min-w-0">
                        <span class="text-[9px] uppercase font-bold text-emerald-400 tracking-wider block">Sélection en cours</span>
                        <span id="client-modal-current-name" class="font-extrabold text-xs sm:text-sm text-white truncate block">Client Passage</span>
                        <span id="client-modal-current-meta" class="text-[10px] text-slate-400 block truncate">Client comptoir sans fiche</span>
                    </div>
                </div>
                <button type="button" onclick="confirmCurrentClientAndProceed()" 
                        class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-lg shadow-md hover:shadow-emerald-500/20 active:scale-98 transition-all shrink-0 flex items-center gap-1.5 cursor-pointer">
                    <span id="client-modal-current-btn-text">Continuer ➜</span>
                </button>
            </div>

            <!-- 2 Direct Action Cards (Nouveau Client & Client Passager) -->
            <div class="grid grid-cols-2 gap-2.5">
                <!-- Option: Nouveau Client -->
                <button type="button" onclick="triggerNewClientFromSelect()" 
                        class="p-3 bg-gradient-to-br from-indigo-950/60 to-slate-800/80 hover:from-indigo-900/80 hover:to-slate-700/80 border border-indigo-500/30 hover:border-indigo-400 rounded-xl text-left transition-all cursor-pointer group shadow-sm flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="h-7 w-7 rounded-lg bg-indigo-500/20 text-indigo-300 flex items-center justify-center text-xs font-black">➕</span>
                        <span class="text-[9px] font-bold text-indigo-400 uppercase tracking-wider">Création</span>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white group-hover:text-indigo-200 transition-colors">Nouveau Client</div>
                        <div class="text-[10px] text-slate-400 leading-tight mt-0.5">Enregistrer nom & tél</div>
                    </div>
                </button>

                <!-- Option: Client Passager -->
                <button type="button" onclick="selectGuestAndProceed()" 
                        class="p-3 bg-slate-800/80 hover:bg-slate-750 border border-slate-700 hover:border-slate-500 rounded-xl text-left transition-all cursor-pointer group shadow-sm flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="h-7 w-7 rounded-lg bg-amber-500/20 text-amber-300 flex items-center justify-center text-xs">🚶</span>
                        <span class="text-[9px] font-bold text-amber-400 uppercase tracking-wider">Comptoir</span>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white group-hover:text-amber-200 transition-colors">Client Passager</div>
                        <div class="text-[10px] text-slate-400 leading-tight mt-0.5">Sans fiche / Vente directe</div>
                    </div>
                </button>
            </div>

            <!-- Option: Search Existing Client -->
            <div class="space-y-2 pt-1">
                <div class="flex items-center justify-between">
                    <label class="block text-[11px] font-bold text-slate-300 uppercase tracking-wider flex items-center gap-1.5">
                        <span>🔍</span>
                        <span>Rechercher un client existant</span>
                    </label>
                    <span class="text-[10px] text-slate-500">Nom, code ou n° tél</span>
                </div>

                <div class="relative">
                    <input type="text" id="client-search-input" oninput="searchClients(this.value)" 
                           placeholder="Taper un nom, un code ou un numéro..." 
                           class="w-full bg-slate-950 border border-slate-700 focus:border-indigo-500 rounded-xl pl-10 pr-9 py-2.5 text-xs sm:text-sm text-slate-100 placeholder-slate-500 focus:outline-none transition-colors">
                    <div class="absolute left-3.5 top-3 text-slate-500 pointer-events-none">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <button type="button" onclick="document.getElementById('client-search-input').value=''; searchClients('');" 
                            class="absolute right-3 top-2.5 text-slate-500 hover:text-slate-300 p-0.5 cursor-pointer">
                        ✕
                    </button>
                </div>

                <!-- Results list -->
                <div id="client-select-results" class="bg-slate-950/80 border border-slate-800 rounded-xl max-h-52 overflow-y-auto divide-y divide-slate-800/80 hidden">
                    <!-- Populated by JS -->
                </div>

                <div id="client-select-empty" class="text-center py-5 text-slate-500 text-xs bg-slate-950/40 border border-dashed border-slate-800 rounded-xl">
                    Saisissez au moins 2 caractères pour rechercher parmi vos clients.
                </div>
            </div>
        </div>
    </div>
</div>
