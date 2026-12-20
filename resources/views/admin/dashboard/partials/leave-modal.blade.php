<!-- Modal Saisie d'un Congé / Absence -->
<div id="leaveModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="relative w-full max-w-md bg-slate-900 border border-slate-700/80 rounded-2xl shadow-2xl overflow-hidden">
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-purple-950/50 via-slate-800/60 to-slate-800/40 p-5 border-b border-slate-700/60 flex items-center justify-between">
            <div class="flex items-center space-x-2.5">
                <div class="h-9 w-9 rounded-xl bg-purple-500/10 border border-purple-500/20 text-purple-400 flex items-center justify-center">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-white font-display">Enregistrer un Congé / Absence</h3>
                    <p class="text-[11px] text-slate-400">Suivi du personnel et des jours d'absence</p>
                </div>
            </div>
            <button type="button" onclick="closeLeaveModal()" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800 transition-colors">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('admin.leaves.store') }}" class="p-5 space-y-4">
            @csrf

            <!-- Employé -->
            <div>
                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">
                    Employé concerné <span class="text-rose-400">*</span>
                </label>
                <select name="user_id" id="leave_user_select" required
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-purple-500">
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ (!empty($selectedActor) && $selectedActor->id === $u->id) ? 'selected' : '' }}>
                            {{ $u->name }} ({{ $u->role === 'admin' ? 'Admin' : 'Caissier' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Type de congé -->
            <div>
                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">
                    Type de congé / absence <span class="text-rose-400">*</span>
                </label>
                <select name="type" id="leave_type_select" onchange="toggleCustomLeaveType(this)"
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-purple-500">
                    <option value="Congé payé">🌴 Congé payé</option>
                    <option value="Congé sans solde">📅 Congé sans solde</option>
                    <option value="Absence">⚠️ Absence</option>
                    <option value="Maladie">🏥 Arrêt maladie</option>
                    <option value="Repos">🛋️ Jour de repos</option>
                    <option value="__custom__">📝 Autre motif...</option>
                </select>
                <input type="text" id="custom_leave_type_input" name="custom_type" placeholder="Précisez le type..."
                       class="hidden mt-2 w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-purple-500">
            </div>

            <!-- Dates & Durée -->
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-slate-300 uppercase tracking-wider mb-1">
                        Du <span class="text-rose-400">*</span>
                    </label>
                    <input type="date" name="start_date" id="leave_start_date" value="{{ date('Y-m-d') }}" required onchange="recalcLeaveDays()"
                           class="w-full bg-slate-950 border border-slate-700 rounded-xl px-2.5 py-2 text-xs text-slate-200 font-mono focus:outline-none focus:border-purple-500">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-300 uppercase tracking-wider mb-1">
                        Au <span class="text-rose-400">*</span>
                    </label>
                    <input type="date" name="end_date" id="leave_end_date" value="{{ date('Y-m-d') }}" required onchange="recalcLeaveDays()"
                           class="w-full bg-slate-950 border border-slate-700 rounded-xl px-2.5 py-2 text-xs text-slate-200 font-mono focus:outline-none focus:border-purple-500">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-300 uppercase tracking-wider mb-1">
                        Jours
                    </label>
                    <input type="number" step="0.5" min="0.5" name="days_count" id="leave_days_count" value="1" required
                           class="w-full bg-slate-950 border border-slate-700 rounded-xl px-2.5 py-2 text-xs text-purple-300 font-bold font-mono text-center focus:outline-none focus:border-purple-500">
                </div>
            </div>

            <!-- Notes -->
            <div>
                <label class="block text-[11px] font-bold text-slate-300 uppercase tracking-wider mb-1">
                    Motif / Commentaire (Optionnel)
                </label>
                <input type="text" name="notes" placeholder="Ex: Congé annuel ou absence justifiée"
                       class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-purple-500">
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end space-x-3 pt-3 border-t border-slate-800">
                <button type="button" onclick="closeLeaveModal()"
                        class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-400 hover:text-white bg-slate-800 hover:bg-slate-700 transition-colors">
                    Annuler
                </button>
                <button type="submit"
                        class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 shadow-lg shadow-purple-950/40 transition-all transform active:scale-95">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
