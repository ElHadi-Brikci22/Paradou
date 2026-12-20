<!-- 2. New Client Modal -->
<div id="new-client-modal" class="hidden fixed inset-0 bg-slate-950/70 z-50 flex items-center justify-center p-4" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
    <div class="bg-slate-800 border border-slate-700 rounded-2xl w-96 flex flex-col shadow-2xl overflow-hidden transform scale-100 transition-all">
        <!-- Header -->
        <div class="px-6 py-4 bg-slate-800 border-b border-slate-700 flex justify-between items-center">
            <h3 class="text-base font-bold text-white font-display">Nouveau Client</h3>
            <button onclick="closeNewClientModal()" class="text-slate-400 hover:text-white">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Content -->
        <form id="new-client-form" onsubmit="submitNewClient(event)" class="p-6 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Nom Complet *</label>
                <input type="text" id="new-client-name" required placeholder="Ex: Karim Benali"
                       class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-sm text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1 flex items-center justify-between">
                    <span>Numéro de Téléphone *</span>
                    <span class="text-[10px] text-indigo-400 font-normal">Obligatoire pour enregistrer</span>
                </label>
                <input type="text" id="new-client-phone" placeholder="Ex: 0550 12 34 56 (Laisser vide pour Passager)"
                       class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-sm text-slate-200 focus:outline-none focus:border-indigo-500">
                <p class="text-[11px] text-amber-400/90 mt-1.5 flex items-center gap-1.5 bg-amber-950/40 border border-amber-500/20 px-2.5 py-1.5 rounded-lg">
                    <span>💡</span>
                    <span>Si le numéro n'est pas renseigné, le client passe directement comme <strong>Passager</strong>.</span>
                </p>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Remise par défaut (%)</label>
                <input type="number" id="new-client-discount" min="0" max="100" value="0"
                       class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-sm text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Adresse</label>
                <input type="text" id="new-client-address" placeholder="Ex: 12 Rue Didouche Mourad"
                       class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-sm text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Remarques</label>
                <input type="text" id="new-client-remarks" placeholder="Ex: Client régulier..."
                       class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-sm text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>

            <!-- Error message container -->
            <div id="new-client-error" class="hidden text-xs text-rose-400 font-medium"></div>

            <!-- Form buttons -->
            <div class="pt-2 flex justify-end space-x-3">
                <button type="button" onclick="closeNewClientModal()" class="px-4 py-2 text-xs font-bold text-slate-400 hover:text-white transition-colors">Annuler</button>
                <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-500 rounded-lg transition-colors">Valider</button>
            </div>
        </form>
    </div>
</div>
