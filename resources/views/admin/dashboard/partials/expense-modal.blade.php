<!-- Modal Saisie d'une charge -->
<div id="expenseModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="relative w-full max-w-md bg-slate-900 border border-slate-700/80 rounded-2xl shadow-2xl overflow-hidden">
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-rose-950/50 via-slate-800/60 to-slate-800/40 p-5 border-b border-slate-700/60 flex items-center justify-between">
            <div class="flex items-center space-x-2.5">
                <div class="h-9 w-9 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 flex items-center justify-center">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-white font-display">Enregistrer une Charge</h3>
                    <p class="text-[11px] text-slate-400">Sortie de caisse ou dépense de la boutique</p>
                </div>
            </div>
            <button type="button" onclick="closeExpenseModal()" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800 transition-colors">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('admin.expenses.store') }}" class="p-5 space-y-4">
            @csrf

            <!-- Montant -->
            <div>
                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">
                    Montant de la charge (DA) <span class="text-rose-400">*</span>
                </label>
                <div class="relative">
                    <input type="number" step="any" min="1" name="amount" id="expense_amount" required placeholder="0" 
                           class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-2xl font-black font-mono text-rose-400 text-center focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-500 font-mono">DA</span>
                </div>
            </div>

            <!-- Catégorie / Motif -->
            <div>
                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">
                    Motif / Catégorie <span class="text-rose-400">*</span>
                </label>
                <select name="category" id="expense_category_select" onchange="toggleCustomCategory(this)" 
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-rose-500">
                    <option value="Salaire employé">💼 Salaire employé</option>
                    <option value="Avance sur salaire">💵 Avance sur salaire</option>
                    <option value="Prime / Bonus">🎁 Prime / Bonus employé</option>
                    <option value="Loyer du local">🏢 Loyer du local</option>
                    <option value="Électricité, Eau & Gaz">⚡ Facture Sonelgaz / Eau</option>
                    <option value="Produits & Lessive">🧴 Produits de nettoyage & Lessive</option>
                    <option value="Maintenance & Réparations">🛠️ Maintenance & Réparation machine</option>
                    <option value="Fournitures & Emballage">📦 Cintres, Housses, Papier & Bobines</option>
                    <option value="Carburant & Transport">🚚 Carburant & Transport</option>
                    <option value="__custom__">📝 Autre motif personnalisé...</option>
                </select>
                <input type="text" id="custom_category_input" name="custom_category" placeholder="Précisez le motif..." 
                       class="hidden mt-2 w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-rose-500">
            </div>

            <!-- Employé / Acteur concerné (Optionnel) -->
            <div>
                <label class="block text-[11px] font-bold text-indigo-300 uppercase tracking-wider mb-1">
                    Employé / Acteur concerné (Pour salaire, avance, prime...)
                </label>
                <select name="beneficiary_user_id" id="expense_beneficiary_select"
                        class="w-full bg-slate-950 border border-indigo-500/40 rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                    <option value="">— Aucun (Charge générale du magasin) —</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ (!empty($selectedActor) && $selectedActor->id === $u->id) ? 'selected' : '' }}>
                            👤 {{ $u->name }} ({{ $u->role === 'admin' ? 'Admin' : 'Caissier' }})
                        </option>
                    @endforeach
                </select>
                <p class="text-[10px] text-slate-500 mt-1">Si sélectionné, cette charge apparaîtra directement dans les statistiques de cet employé.</p>
            </div>

            <!-- Date & Enregistré par -->
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-slate-300 uppercase tracking-wider mb-1">
                        Date <span class="text-rose-400">*</span>
                    </label>
                    <input type="date" name="expense_date" value="{{ date('Y-m-d') }}" required 
                           class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-slate-200 font-mono focus:outline-none focus:border-rose-500">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-300 uppercase tracking-wider mb-1">
                        Enregistré par
                    </label>
                    <select name="user_id" 
                            class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-slate-200 focus:outline-none focus:border-rose-500">
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" {{ Auth::id() === $u->id ? 'selected' : '' }}>
                                {{ $u->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Bénéficiaire / Notes -->
            <div>
                <label class="block text-[11px] font-bold text-slate-300 uppercase tracking-wider mb-1">
                    Bénéficiaire / Description (Optionnel)
                </label>
                <input type="text" name="notes" placeholder="Ex: Paiement salaire Karim (septembre)" 
                       class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-rose-500">
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end space-x-3 pt-3 border-t border-slate-800">
                <button type="button" onclick="closeExpenseModal()" 
                        class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-400 hover:text-white bg-slate-800 hover:bg-slate-700 transition-colors">
                    Annuler
                </button>
                <button type="submit" 
                        class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-rose-600 to-rose-700 hover:from-rose-500 hover:to-rose-600 shadow-lg shadow-rose-950/40 transition-all transform active:scale-95">
                    Enregistrer la charge
                </button>
            </div>
        </form>
    </div>
</div>
