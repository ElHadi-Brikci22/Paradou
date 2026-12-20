<!-- Fiche Synthèse 360° de l'Acteur Sélectionné -->
<div class="kpi-card rounded-2xl p-5 border-l-4 border-l-indigo-500 bg-gradient-to-br from-slate-900/90 via-indigo-950/20 to-slate-900/90">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 mb-4 border-b border-slate-700/50">
        <div class="flex items-center space-x-3">
            <div class="h-11 w-11 rounded-2xl bg-indigo-600/20 border border-indigo-500/40 text-indigo-300 flex items-center justify-center font-black font-display text-lg uppercase">
                {{ mb_substr($actorDossier['user']->name, 0, 1) }}
            </div>
            <div>
                <div class="flex items-center space-x-2">
                    <h2 class="text-base font-black font-display text-white">Dossier Acteur : {{ $actorDossier['user']->name }}</h2>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $actorDossier['user']->role === 'admin' ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-slate-700 text-slate-300' }}">
                        {{ $actorDossier['user']->role === 'admin' ? 'Admin' : 'Caissier' }}
                    </span>
                </div>
                <p class="text-[11px] text-slate-400">
                    Vue complète : ventes, encaissements, remises, crédits, avances sur salaire, salaires, charges et congés/absences
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" onclick="openExpenseModal({{ $actorDossier['user']->id }}, 'Avance sur salaire')"
                    class="inline-flex items-center space-x-1 px-3 py-1.5 rounded-lg bg-rose-600/20 hover:bg-rose-600/30 text-rose-300 border border-rose-500/30 text-xs font-bold transition-colors cursor-pointer">
                <span>+ Avance / Salaire</span>
            </button>
            <button type="button" onclick="openLeaveModal({{ $actorDossier['user']->id }})"
                    class="inline-flex items-center space-x-1 px-3 py-1.5 rounded-lg bg-purple-600/20 hover:bg-purple-600/30 text-purple-300 border border-purple-500/30 text-xs font-bold transition-colors cursor-pointer">
                <span>+ Congé / Absence</span>
            </button>
            <a href="{{ route('admin.dashboard', array_merge(request()->query(), ['user_id' => 'all'])) }}"
               class="inline-flex items-center space-x-1 px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700 text-xs font-semibold transition-colors">
                <span>← Tous les acteurs</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-3">
        <!-- 1. Avances sur salaire -->
        <div class="bg-slate-950/60 border border-rose-500/20 rounded-xl p-3.5">
            <span class="text-[10px] font-bold text-rose-300 uppercase tracking-wider block">Avances sur Salaire</span>
            <span class="text-lg font-black text-rose-400 font-mono mt-1 block">{{ number_format($actorDossier['advances_amount'], 0, '.', ' ') }} DA</span>
            <span class="text-[10px] text-slate-500 mt-0.5 block">{{ $actorDossier['advances_count'] }} avance(s) sur la période</span>
        </div>

        <!-- 2. Salaires & Primes -->
        <div class="bg-slate-950/60 border border-blue-500/20 rounded-xl p-3.5">
            <span class="text-[10px] font-bold text-blue-300 uppercase tracking-wider block">Salaires & Primes</span>
            <span class="text-lg font-black text-blue-400 font-mono mt-1 block">{{ number_format($actorDossier['salaries_amount'] + $actorDossier['other_beneficiary_amount'], 0, '.', ' ') }} DA</span>
            <span class="text-[10px] text-slate-500 mt-0.5 block">Total personnel tout temps : {{ number_format($actorDossier['all_time_advances_salaries'], 0, '.', ' ') }} DA</span>
        </div>

        <!-- 3. Sorties caisse magasin saisies -->
        <div class="bg-slate-950/60 border border-slate-700/50 rounded-xl p-3.5">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Sorties Caisse Saisies</span>
            <span class="text-lg font-black text-slate-200 font-mono mt-1 block">{{ number_format($actorDossier['recorded_store_amount'], 0, '.', ' ') }} DA</span>
            <span class="text-[10px] text-slate-500 mt-0.5 block">{{ $actorDossier['recorded_store_count'] }} dépense(s) boutique</span>
        </div>

        <!-- 4. Congés & Absences -->
        <div class="bg-slate-950/60 border border-purple-500/20 rounded-xl p-3.5">
            <span class="text-[10px] font-bold text-purple-300 uppercase tracking-wider block">Congés & Absences</span>
            <span class="text-lg font-black text-purple-400 font-mono mt-1 block">{{ number_format($totalLeaveDays, 1, '.', ' ') }} j</span>
            <span class="text-[10px] text-slate-500 mt-0.5 block">{{ $leavesCount }} période(s) • Tout temps : {{ number_format($actorDossier['all_time_leave_days'], 1, '.', ' ') }} j</span>
        </div>

        <!-- 5. Encaissements & Règlements -->
        <div class="bg-slate-950/60 border border-emerald-500/20 rounded-xl p-3.5">
            <span class="text-[10px] font-bold text-emerald-300 uppercase tracking-wider block">Paiements Encaissés</span>
            <span class="text-lg font-black text-emerald-400 font-mono mt-1 block">{{ $actorDossier['payments_count'] }} op.</span>
            <span class="text-[10px] text-slate-500 mt-0.5 block">Dont règlements crédit : {{ number_format($actorDossier['credit_settlements_amount'], 0, '.', ' ') }} DA ({{ $actorDossier['credit_settlements_count'] }})</span>
        </div>

        <!-- 6. Remises accordées -->
        <div class="bg-slate-950/60 border border-amber-500/20 rounded-xl p-3.5">
            <span class="text-[10px] font-bold text-amber-300 uppercase tracking-wider block">Remises Accordées</span>
            <span class="text-lg font-black text-amber-400 font-mono mt-1 block">{{ number_format($totalDiscountAmount, 0, '.', ' ') }} DA</span>
            <span class="text-[10px] text-slate-500 mt-0.5 block">{{ $totalDiscountedTickets }} ticket(s) remisé(s)</span>
        </div>
    </div>
</div>
