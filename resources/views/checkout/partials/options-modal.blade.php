<div id="options-modal" class="hidden fixed inset-0 bg-slate-950/80 backdrop-blur-sm z-50 flex items-center justify-center p-2 sm:p-4">
    <div id="options-modal-box" class="bg-slate-800 border border-slate-700 rounded-2xl flex flex-col shadow-2xl overflow-hidden transform scale-95 transition-all">
        <!-- Modal Header -->
        <div class="px-5 py-2.5 bg-slate-800 border-b border-slate-700 flex justify-between items-center shrink-0">
            <div class="flex items-center space-x-3">
                <div id="options-modal-img-container" class="h-10 w-10 rounded-xl bg-white p-1 flex items-center justify-center border border-slate-600/50 shrink-0 shadow-xs">
                    <img id="options-modal-img" src="" class="h-full w-full object-contain" alt="">
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm font-bold text-white font-display">Options de l'article</h3>
                        <span id="opt-step-indicator-tag" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">Étape 1/5</span>
                    </div>
                    <p id="options-modal-item-name" class="text-xs text-slate-400 truncate max-w-[320px] sm:max-w-[500px]">Article</p>
                </div>
            </div>
            <button onclick="closeOptionsModal()" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-slate-700/50 transition-colors" title="Fermer">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Stepper Navigation Bar (Tabs) -->
        <div class="px-3 py-1.5 bg-slate-900/70 border-b border-slate-700/80 flex items-center justify-between gap-1 shrink-0 overflow-x-auto no-scrollbar">
            <!-- Step 1 Button -->
            <button type="button" onclick="goToOptionsStep(1)" id="opt-step-btn-1" class="opt-step-tab flex-1 flex items-center justify-center gap-1 py-1 px-1.5 rounded-lg text-xs font-semibold transition-all">
                <span class="step-num w-4 h-4 rounded-full flex items-center justify-center text-[9px] font-bold">1</span>
                <span class="step-label truncate">Couleur</span>
            </button>
            <span class="text-slate-600 text-[9px]">➔</span>
            <!-- Step 2 Button -->
            <button type="button" onclick="goToOptionsStep(2)" id="opt-step-btn-2" class="opt-step-tab flex-1 flex items-center justify-center gap-1 py-1 px-1.5 rounded-lg text-xs font-semibold transition-all">
                <span class="step-num w-4 h-4 rounded-full flex items-center justify-center text-[9px] font-bold">2</span>
                <span class="step-label truncate">Motifs</span>
            </button>
            <span class="text-slate-600 text-[9px]">➔</span>
            <!-- Step 3 Button -->
            <button type="button" onclick="goToOptionsStep(3)" id="opt-step-btn-3" class="opt-step-tab flex-1 flex items-center justify-center gap-1 py-1 px-1.5 rounded-lg text-xs font-semibold transition-all">
                <span class="step-num w-4 h-4 rounded-full flex items-center justify-center text-[9px] font-bold">3</span>
                <span class="step-label truncate">Défauts</span>
            </button>
            <span class="text-slate-600 text-[9px]">➔</span>
            <!-- Step 4 Button -->
            <button type="button" onclick="goToOptionsStep(4)" id="opt-step-btn-4" class="opt-step-tab flex-1 flex items-center justify-center gap-1 py-1 px-1.5 rounded-lg text-xs font-semibold transition-all">
                <span class="step-num w-4 h-4 rounded-full flex items-center justify-center text-[9px] font-bold">4</span>
                <span class="step-label truncate">Taches</span>
            </button>
            <span class="text-slate-600 text-[9px]">➔</span>
            <!-- Step 5 Button -->
            <button type="button" onclick="goToOptionsStep(5)" id="opt-step-btn-5" class="opt-step-tab flex-1 flex items-center justify-center gap-1 py-1 px-1.5 rounded-lg text-xs font-semibold transition-all">
                <span class="step-num w-4 h-4 rounded-full flex items-center justify-center text-[9px] font-bold">5</span>
                <span class="step-label truncate">Validation</span>
            </button>
        </div>

        @php
            $getOptionImg = function ($type, $name) use ($optionImagePaths) {
                $relPath = $optionImagePaths[$type][$name] ?? '';
                return $relPath !== '' ? asset($relPath) : '';
            };
        @endphp

        <!-- Content Wizard Panes -->
        <div class="p-3 sm:p-4 overflow-hidden flex-1 min-h-0 flex flex-col">
            <!-- ================= STEP 1: COULEURS ================= -->
            <div id="opt-step-1" class="opt-step-pane flex-1 min-h-0 flex flex-col space-y-2">
                <div class="flex items-center justify-between pb-1.5 border-b border-slate-700/60 shrink-0">
                    <div>
                        <h4 class="text-xs sm:text-sm font-bold text-white flex items-center gap-1.5">
                            <span class="text-indigo-400">🎨</span> Étape 1 : Couleur(s) de l'article
                        </h4>
                        <p class="text-[11px] text-slate-400">Sélectionnez la ou les teintes dominantes du vêtement.</p>
                    </div>
                    <span id="opt-step-1-counter" class="text-[10px] font-medium px-2 py-0.5 rounded-md bg-slate-700 text-slate-300">0 choisie</span>
                </div>

                @php
                    $colorMap = [
                        'argent' => ['bg' => '#c0c0c0', 'text' => '#000000', 'border' => '#a9a9a9'],
                        'azur' => ['bg' => '#007fff', 'text' => '#ffffff', 'border' => '#005fcf'],
                        'beige' => ['bg' => '#f5f5dc', 'text' => '#000000', 'border' => '#d2b48c'],
                        'blanc' => ['bg' => '#ffffff', 'text' => '#000000', 'border' => '#cbd5e1'],
                        'blanc cassé' => ['bg' => '#fcf6eb', 'text' => '#000000', 'border' => '#cbd5e1'],
                        'bleu' => ['bg' => '#2563eb', 'text' => '#ffffff', 'border' => '#1d4ed8'],
                        'bleu ciel' => ['bg' => '#bae6fd', 'text' => '#000000', 'border' => '#7dd3fc'],
                        'bleu marine' => ['bg' => '#0f172a', 'text' => '#ffffff', 'border' => '#334155'],
                        'bleu turquoise' => ['bg' => '#2dd4bf', 'text' => '#000000', 'border' => '#14b8a6'],
                        'blond' => ['bg' => '#fef08a', 'text' => '#000000', 'border' => '#fde047'],
                        'blond vénitien' => ['bg' => '#fda4af', 'text' => '#000000', 'border' => '#f43f5e'],
                        'bordeaux' => ['bg' => '#991b1b', 'text' => '#ffffff', 'border' => '#7f1d1d'],
                        'brun' => ['bg' => '#78350f', 'text' => '#ffffff', 'border' => '#451a03'],
                        'châtain' => ['bg' => '#a16207', 'text' => '#ffffff', 'border' => '#78350f'],
                        'écru' => ['bg' => '#f5f5f5', 'text' => '#000000', 'border' => '#e5e5e5'],
                        'fauve' => ['bg' => '#c2410c', 'text' => '#ffffff', 'border' => '#9a3412'],
                        'grenat' => ['bg' => '#881337', 'text' => '#ffffff', 'border' => '#4c0519'],
                        'gris' => ['bg' => '#4b5563', 'text' => '#ffffff', 'border' => '#374151'],
                        'indigo' => ['bg' => '#4338ca', 'text' => '#ffffff', 'border' => '#3730a3'],
                        'ivoire' => ['bg' => '#fffff0', 'text' => '#000000', 'border' => '#fde047'],
                        'jaune' => ['bg' => '#eab308', 'text' => '#000000', 'border' => '#ca8a04'],
                        'kaki' => ['bg' => '#854d0e', 'text' => '#ffffff', 'border' => '#a16207'],
                        'marron' => ['bg' => '#451a03', 'text' => '#ffffff', 'border' => '#291002'],
                        'mauve' => ['bg' => '#c084fc', 'text' => '#000000', 'border' => '#a855f7'],
                        'or' => ['bg' => '#ffd700', 'text' => '#000000', 'border' => '#b5a642'],
                        'orange' => ['bg' => '#ea580c', 'text' => '#ffffff', 'border' => '#c2410c'],
                        'rose' => ['bg' => '#f472b6', 'text' => '#ffffff', 'border' => '#ec4899'],
                        'rouge' => ['bg' => '#dc2626', 'text' => '#ffffff', 'border' => '#b91c1c'],
                        'saumon' => ['bg' => '#fca5a5', 'text' => '#000000', 'border' => '#f87171'],
                        'saumon clair' => ['bg' => '#fed7cd', 'text' => '#000000', 'border' => '#fca898'],
                        'saumon fonce' => ['bg' => '#e97e68', 'text' => '#ffffff', 'border' => '#c85a44'],
                        'saumon foncé' => ['bg' => '#e97e68', 'text' => '#ffffff', 'border' => '#c85a44'],
                        'sépia' => ['bg' => '#78350f', 'text' => '#ffffff', 'border' => '#451a03'],
                        'vert' => ['bg' => '#16a34a', 'text' => '#ffffff', 'border' => '#15803d'],
                        'vert émeraude' => ['bg' => '#059669', 'text' => '#ffffff', 'border' => '#047857'],
                        'vert eau' => ['bg' => '#a7f3d0', 'text' => '#065f46', 'border' => '#6ee7b7'],
                        'vert pistache' => ['bg' => '#bef264', 'text' => '#3f6212', 'border' => '#a3e635'],
                        'vert olive' => ['bg' => '#65a30d', 'text' => '#ffffff', 'border' => '#4d7c0f'],
                        'violet' => ['bg' => '#7c3aed', 'text' => '#ffffff', 'border' => '#6d28d9'],
                        'noir' => ['bg' => '#09090b', 'text' => '#ffffff', 'border' => '#3f3f46'],
                        'fushia' => ['bg' => '#d946ef', 'text' => '#ffffff', 'border' => '#c026d3']
                    ];
                @endphp
                <div class="options-grid flex-1 min-h-0" id="modal-colors-container">
                    @foreach($colors as $color)
                        @php
                            $normalizedColor = strtolower(trim($color));
                            $c = $colorMap[$normalizedColor] ?? ['bg' => '#0f172a', 'text' => '#94a3b8', 'border' => '#334155'];
                            $isMapped = isset($colorMap[$normalizedColor]);
                            $imgSrc = $getOptionImg('colors', $color);
                        @endphp
                        <button type="button" onclick="toggleItemOption('colors', '{{ $color }}', this)" 
                                data-option-type="colors"
                                data-option-value="{{ $color }}"
                                data-color-btn="true"
                                data-bg="{{ $c['bg'] }}"
                                data-text="{{ $c['text'] }}"
                                data-border="{{ $c['border'] }}"
                                class="option-badge option-card-item group relative bg-slate-850 hover:bg-slate-800 active:scale-95 border border-slate-700/80 hover:border-indigo-500/60 p-1.5 rounded-xl text-left transition-all duration-150 shadow-sm cursor-pointer overflow-hidden">
                            
                            <!-- Selection Checkmark Badge -->
                            <span class="badge-check hidden absolute top-1 right-1 z-10 w-4 h-4 rounded-full bg-emerald-500 text-white items-center justify-center shadow-xs ring-1 ring-white">
                                <svg class="w-2.5 h-2.5 stroke-[3]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>

                            <!-- Photo without white frame -->
                            <div class="option-card-img-box rounded-lg flex items-center justify-center overflow-hidden group-hover:scale-[1.03] transition-transform">
                                <img src="{{ $imgSrc }}" alt="{{ $color }}" class="w-full h-full object-contain" loading="lazy" />
                            </div>

                            <!-- Title & Color Pip -->
                            <div class="mt-auto w-full flex items-center justify-center gap-1 px-0.5">
                                <span class="w-2 h-2 rounded-full shrink-0 border border-black/20" style="background-color: {{ $c['bg'] }};"></span>
                                <span class="badge-text text-[10px] font-bold text-slate-200 group-hover:text-indigo-300 uppercase leading-tight line-clamp-1 truncate font-display">
                                    {{ $color }}
                                </span>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- ================= STEP 2: MOTIFS ================= -->
            <div id="opt-step-2" class="opt-step-pane hidden flex-1 min-h-0 flex flex-col space-y-2">
                <div class="flex items-center justify-between pb-1.5 border-b border-slate-700/60 shrink-0">
                    <div>
                        <h4 class="text-xs sm:text-sm font-bold text-white flex items-center gap-1.5">
                            <span class="text-indigo-400">✨</span> Étape 2 : Motif(s) & Textures
                        </h4>
                        <p class="text-[11px] text-slate-400">Rayures, carreaux, pois, motifs géométriques... (Optionnel)</p>
                    </div>
                    <span id="opt-step-2-counter" class="text-[10px] font-medium px-2 py-0.5 rounded-md bg-slate-700 text-slate-300">0 choisi</span>
                </div>

                <div class="options-grid flex-1 min-h-0" id="modal-patterns-container">
                    @foreach($patterns as $pattern)
                        @php
                            $imgSrc = $getOptionImg('patterns', $pattern);
                        @endphp
                        <button type="button" onclick="toggleItemOption('patterns', '{{ $pattern }}', this)" 
                                data-option-type="patterns"
                                data-option-value="{{ $pattern }}"
                                data-pattern-btn="true"
                                class="option-badge option-card-item group relative bg-slate-850 hover:bg-slate-800 active:scale-95 border border-slate-700/80 hover:border-indigo-500/60 p-1.5 rounded-xl text-left transition-all duration-150 shadow-sm cursor-pointer overflow-hidden">
                            
                            <!-- Selection Checkmark Badge -->
                            <span class="badge-check hidden absolute top-1 right-1 z-10 w-4 h-4 rounded-full bg-emerald-500 text-white items-center justify-center shadow-xs ring-1 ring-white">
                                <svg class="w-2.5 h-2.5 stroke-[3]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>

                            <!-- Photo without white frame -->
                            <div class="option-card-img-box rounded-lg flex items-center justify-center overflow-hidden group-hover:scale-[1.03] transition-transform">
                                <img src="{{ $imgSrc }}" alt="{{ $pattern }}" class="w-full h-full object-cover rounded-lg" loading="lazy" />
                            </div>

                            <!-- Title -->
                            <div class="mt-auto w-full text-center px-0.5">
                                <span class="badge-text text-[10px] font-bold text-slate-200 group-hover:text-indigo-300 uppercase leading-tight line-clamp-1 truncate font-display">
                                    {{ $pattern }}
                                </span>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- ================= STEP 3: DEFAUTS ================= -->
            <div id="opt-step-3" class="opt-step-pane hidden flex-1 min-h-0 flex flex-col space-y-2">
                <div class="flex items-center justify-between pb-1.5 border-b border-slate-700/60 shrink-0">
                    <div>
                        <h4 class="text-xs sm:text-sm font-bold text-white flex items-center gap-1.5">
                            <span class="text-rose-400">⚠️</span> Étape 3 : Défaut(s) constaté(s)
                        </h4>
                        <p class="text-[11px] text-slate-400">Indiquez les accrocs, déchirures, usures ou décolorations existants (Optionnel).</p>
                    </div>
                    <span id="opt-step-3-counter" class="text-[10px] font-medium px-2 py-0.5 rounded-md bg-slate-700 text-slate-300">0 défaut</span>
                </div>

                <div class="options-grid flex-1 min-h-0" id="modal-defects-container">
                    @foreach($defects as $defect)
                        @php
                            $imgSrc = $getOptionImg('defects', $defect);
                        @endphp
                        <button type="button" onclick="toggleItemOption('defects', '{{ $defect }}', this)" 
                                data-option-type="defects"
                                data-option-value="{{ $defect }}"
                                class="option-badge option-card-item group relative bg-slate-850 hover:bg-slate-800 active:scale-95 border border-slate-700/80 hover:border-rose-500/60 p-1.5 rounded-xl text-left transition-all duration-150 shadow-sm cursor-pointer overflow-hidden">
                            
                            <!-- Selection Checkmark Badge -->
                            <span class="badge-check hidden absolute top-1 right-1 z-10 w-4 h-4 rounded-full bg-emerald-500 text-white items-center justify-center shadow-xs ring-1 ring-white">
                                <svg class="w-2.5 h-2.5 stroke-[3]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>

                            <!-- Photo without white frame -->
                            <div class="option-card-img-box rounded-lg flex items-center justify-center overflow-hidden group-hover:scale-[1.03] transition-transform">
                                <img src="{{ $imgSrc }}" alt="{{ $defect }}" class="w-full h-full object-cover rounded-lg" loading="lazy" />
                            </div>

                            <!-- Title -->
                            <div class="mt-auto w-full text-center px-0.5">
                                <span class="badge-text text-[10px] font-bold text-slate-200 group-hover:text-rose-300 uppercase leading-tight line-clamp-1 truncate font-display">
                                    {{ $defect }}
                                </span>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- ================= STEP 4: TACHES & NOTES ================= -->
            <div id="opt-step-4" class="opt-step-pane hidden flex-1 min-h-0 flex flex-col space-y-2">
                <div class="flex items-center justify-between pb-1.5 border-b border-slate-700/60 shrink-0">
                    <div>
                        <h4 class="text-xs sm:text-sm font-bold text-white flex items-center gap-1.5">
                            <span class="text-amber-400">💧</span> Étape 4 : Tache(s) & Notes spécifiques
                        </h4>
                        <p class="text-[11px] text-slate-400">Indiquez les taches à traiter et les consignes spéciales (Optionnel).</p>
                    </div>
                    <span id="opt-step-4-counter" class="text-[10px] font-medium px-2 py-0.5 rounded-md bg-slate-700 text-slate-300">0 tache</span>
                </div>

                <div class="options-grid flex-1 min-h-0" id="modal-stains-container">
                    @foreach($stains as $stain)
                        @php
                            $imgSrc = $getOptionImg('stains', $stain);
                        @endphp
                        <button type="button" onclick="toggleItemOption('stains', '{{ $stain }}', this)" 
                                data-option-type="stains"
                                data-option-value="{{ $stain }}"
                                class="option-badge option-card-item group relative bg-slate-850 hover:bg-slate-800 active:scale-95 border border-slate-700/80 hover:border-amber-500/60 p-1.5 rounded-xl text-left transition-all duration-150 shadow-sm cursor-pointer overflow-hidden">
                            
                            <!-- Selection Checkmark Badge -->
                            <span class="badge-check hidden absolute top-1 right-1 z-10 w-4 h-4 rounded-full bg-emerald-500 text-white items-center justify-center shadow-xs ring-1 ring-white">
                                <svg class="w-2.5 h-2.5 stroke-[3]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>

                            <!-- Photo without white frame -->
                            <div class="option-card-img-box rounded-lg flex items-center justify-center overflow-hidden group-hover:scale-[1.03] transition-transform">
                                <img src="{{ $imgSrc }}" alt="{{ $stain }}" class="w-full h-full object-cover rounded-lg" loading="lazy" />
                            </div>

                            <!-- Title -->
                            <div class="mt-auto w-full text-center px-0.5">
                                <span class="badge-text text-[10px] font-bold text-slate-200 group-hover:text-amber-300 uppercase leading-tight line-clamp-1 truncate font-display">
                                    {{ $stain }}
                                </span>
                            </div>
                        </button>
                    @endforeach
                </div>

                <!-- Custom notes -->
                <div class="pt-2 border-t border-slate-700/60 shrink-0">
                    <label class="block text-[11px] font-semibold text-slate-300 uppercase tracking-wider mb-1">Notes & Instructions spécifiques</label>
                    <input type="text" id="modal-notes-input" placeholder="Ex: à recoudre bouton, repasser à part, col fragile..." 
                           class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-1.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500 placeholder-slate-500">
                </div>
            </div>

            <!-- ================= STEP 5: RECAPITULATIF & VALIDATION ================= -->
            <div id="opt-step-5" class="opt-step-pane hidden space-y-4">
                <div class="pb-2 border-b border-slate-700/60">
                    <h4 class="text-sm font-bold text-white flex items-center gap-2">
                        <span class="text-emerald-400">📋</span> Étape 5 : Récapitulatif avant validation
                    </h4>
                    <p class="text-xs text-slate-400 mt-0.5">Vérifiez toutes les options choisies avant de confirmer l'ajout au panier.</p>
                </div>

                <!-- Summary Card -->
                <div class="bg-slate-900/80 border border-slate-700 rounded-xl p-4 space-y-3.5">
                    <!-- Couleurs recap -->
                    <div class="flex items-start justify-between gap-2 pb-2.5 border-b border-slate-800">
                        <div>
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">🎨 Couleur(s) :</span>
                            <div id="recap-colors-list" class="flex flex-wrap gap-1.5 mt-1">
                                <span class="text-xs text-slate-500 italic">Aucune</span>
                            </div>
                        </div>
                        <button type="button" onclick="goToOptionsStep(1)" class="text-[11px] font-medium text-indigo-400 hover:text-indigo-300 underline shrink-0 mt-0.5">Modifier</button>
                    </div>

                    <!-- Motifs recap -->
                    <div class="flex items-start justify-between gap-2 pb-2.5 border-b border-slate-800">
                        <div>
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">✨ Motif(s) :</span>
                            <div id="recap-patterns-list" class="flex flex-wrap gap-1.5 mt-1">
                                <span class="text-xs text-slate-500 italic">Uni / Aucun</span>
                            </div>
                        </div>
                        <button type="button" onclick="goToOptionsStep(2)" class="text-[11px] font-medium text-indigo-400 hover:text-indigo-300 underline shrink-0 mt-0.5">Modifier</button>
                    </div>

                    <!-- Défauts recap -->
                    <div class="flex items-start justify-between gap-2 pb-2.5 border-b border-slate-800">
                        <div>
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">⚠️ Défaut(s) :</span>
                            <div id="recap-defects-list" class="flex flex-wrap gap-1.5 mt-1">
                                <span class="text-xs text-emerald-400 flex items-center gap-1">✓ Aucun défaut signalé</span>
                            </div>
                        </div>
                        <button type="button" onclick="goToOptionsStep(3)" class="text-[11px] font-medium text-indigo-400 hover:text-indigo-300 underline shrink-0 mt-0.5">Modifier</button>
                    </div>

                    <!-- Taches recap -->
                    <div class="flex items-start justify-between gap-2 pb-2.5 border-b border-slate-800">
                        <div>
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">💧 Tache(s) :</span>
                            <div id="recap-stains-list" class="flex flex-wrap gap-1.5 mt-1">
                                <span class="text-xs text-emerald-400 flex items-center gap-1">✓ Aucune tache signalée</span>
                            </div>
                        </div>
                        <button type="button" onclick="goToOptionsStep(4)" class="text-[11px] font-medium text-indigo-400 hover:text-indigo-300 underline shrink-0 mt-0.5">Modifier</button>
                    </div>

                    <!-- Notes recap -->
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">📝 Note particulière :</span>
                            <p id="recap-notes-text" class="text-xs text-slate-300 mt-1 italic">Aucune note</p>
                        </div>
                        <button type="button" onclick="goToOptionsStep(4)" class="text-[11px] font-medium text-indigo-400 hover:text-indigo-300 underline shrink-0 mt-0.5">Modifier</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Footer Navigation -->
        <div class="px-5 py-3.5 bg-slate-900 border-t border-slate-700 flex items-center justify-between gap-2 shrink-0">
            <!-- Left: Cancel or Previous -->
            <div>
                <button type="button" id="opt-btn-prev" onclick="handleOptionsPrev()" class="px-3.5 py-2 text-xs font-bold text-slate-300 bg-slate-800 hover:bg-slate-700 border border-slate-600 rounded-lg transition-colors flex items-center gap-1.5">
                    <span id="opt-btn-prev-icon">✕</span>
                    <span id="opt-btn-prev-text">Annuler</span>
                </button>
            </div>

            <!-- Middle: Quick Validate shortcut -->
            <div>
                <button type="button" id="opt-btn-quick-add" onclick="saveItemOptions()" class="px-3 py-2 text-xs font-semibold text-indigo-300 bg-indigo-950/70 hover:bg-indigo-900/80 border border-indigo-700/60 rounded-lg transition-colors flex items-center gap-1.5" title="Valider immédiatement sans passer par les autres étapes">
                    <span>⚡</span>
                    <span id="opt-btn-quick-text">Ajouter directement</span>
                </button>
            </div>

            <!-- Right: Next or Validate -->
            <div>
                <button type="button" id="opt-btn-next" onclick="handleOptionsNext()" class="px-4 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-500 rounded-lg transition-all flex items-center gap-1.5 shadow-md shadow-indigo-600/30">
                    <span id="opt-btn-next-text">Suivant</span>
                    <span id="opt-btn-next-icon">➔</span>
                </button>
            </div>
        </div>
    </div>
</div>
