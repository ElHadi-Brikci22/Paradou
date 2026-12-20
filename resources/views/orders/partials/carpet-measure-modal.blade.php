<!-- ================= CARPET MEASUREMENT MODAL ================= -->
<div id="carpet-measure-modal" class="hidden fixed inset-0 bg-slate-950/80 flex items-center justify-center p-4" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); z-index: 100;">
    <div class="bg-slate-800 border border-slate-700 rounded-2xl w-full max-w-md p-6 shadow-2xl overflow-hidden flex flex-col space-y-4">
        <!-- Header -->
        <div class="flex items-center justify-between border-b border-slate-700/80 pb-3">
            <div class="flex items-center space-x-2.5">
                <div class="p-2 rounded-xl bg-amber-500/15 border border-amber-500/25 text-amber-400 text-lg">
                    📏
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wide font-display">Métrage du Tapis</h3>
                    <p id="carpet-modal-item-name" class="text-xs text-indigo-400 font-semibold">Tapis</p>
                </div>
            </div>
            <button onclick="closeCarpetMeasureModal()" class="text-slate-400 hover:text-white p-1 rounded-lg">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Form fields -->
        <div class="space-y-4">
            <input type="hidden" id="carpet-measure-item-id">
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Longueur (mètres)</label>
                    <div class="relative">
                        <input type="number" id="carpet-length-input" step="0.01" min="0.1" placeholder="Ex: 3.00" oninput="calculateCarpetAreaAndPrice()"
                               class="w-full bg-slate-900 border border-slate-700 focus:border-indigo-500 rounded-xl px-3.5 py-2.5 text-sm font-mono font-bold text-slate-100 focus:outline-none pr-8">
                        <span class="absolute right-3 top-2.5 text-xs text-slate-500 font-mono">m</span>
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Largeur (mètres)</label>
                    <div class="relative">
                        <input type="number" id="carpet-width-input" step="0.01" min="0.1" placeholder="Ex: 2.00" oninput="calculateCarpetAreaAndPrice()"
                               class="w-full bg-slate-900 border border-slate-700 focus:border-indigo-500 rounded-xl px-3.5 py-2.5 text-sm font-mono font-bold text-slate-100 focus:outline-none pr-8">
                        <span class="absolute right-3 top-2.5 text-xs text-slate-500 font-mono">m</span>
                    </div>
                </div>
            </div>

            <!-- Calculated Area & Price Summary Box -->
            <div class="bg-slate-900/80 border border-indigo-500/20 rounded-xl p-4 space-y-2.5">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-400 font-medium">Surface calculée :</span>
                    <span id="carpet-area-display" class="font-mono font-black text-indigo-300 text-sm">0.00 m²</span>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-400 font-medium">Prix unitaire au m² :</span>
                    <span id="carpet-unit-price-display" class="font-mono font-bold text-slate-200">0 DA/m²</span>
                </div>
                <div class="border-t border-slate-800 pt-2 flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-300 uppercase tracking-wide">Montant Total du Tapis :</span>
                    <span id="carpet-total-price-display" class="font-mono font-black text-emerald-400 text-base">0 DA</span>
                </div>
            </div>

            <p class="text-[11px] text-slate-400 leading-relaxed italic">
                ℹ️ La validation enregistrera ces dimensions, mettra à jour le montant exact de la commande et marquera ce tapis comme <strong>Prêt</strong> pour retrait.
            </p>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-end space-x-3 pt-2">
            <button type="button" onclick="closeCarpetMeasureModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-400 hover:text-white bg-slate-700/50 hover:bg-slate-700 transition-colors">
                Annuler
            </button>
            <button type="button" id="save-carpet-dimensions-btn" onclick="submitCarpetDimensions()" 
                    class="px-5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/20 active:translate-y-0.5 transition-all flex items-center space-x-2 cursor-pointer">
                <span>✓ Enregistrer & Marquer Prêt</span>
            </button>
        </div>
    </div>
</div>
