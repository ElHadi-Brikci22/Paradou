@extends('layouts.app')

@section('title', 'Gestion des Tarifs')

@section('styles')
<style>
    .prices-card {
        background-color: rgba(30, 41, 59, 0.4);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(71, 85, 105, 0.2);
    }
    .tab-btn-active {
        background-color: #4f46e5 !important;
        color: #ffffff !important;
        box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.2);
    }
    .row-dirty {
        background-color: rgba(245, 158, 11, 0.08) !important;
        border-left: 3px solid #f59e0b !important;
    }
    .row-saved {
        background-color: rgba(16, 185, 129, 0.12) !important;
        border-left: 3px solid #10b981 !important;
        transition: background-color 0.8s ease;
    }
</style>
@endsection

@section('content')
<div class="flex-1 flex flex-col min-w-0 bg-slate-900 overflow-hidden">
    <!-- Header panel -->
    <div class="bg-slate-800/40 p-4 sm:p-5 border-b border-slate-700/50 shrink-0 flex flex-col sm:flex-row gap-4 items-center justify-between">
        <div>
            <div class="flex items-center space-x-2">
                <h2 class="text-xl font-bold font-display text-white">Gestion des Tarifs</h2>
                <span class="text-[10px] bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 font-bold px-2 py-0.5 rounded-full uppercase">Matrice tarifaire</span>
            </div>
            <p class="text-xs text-slate-400 mt-0.5">Appuyez sur <kbd class="px-1.5 py-0.5 bg-slate-800 border border-slate-700 rounded text-[10px] text-amber-300 font-mono">Entrée</kbd> pour valider un tarif et passer à la ligne suivante</p>
        </div>
        
        <!-- Controls: Save All Button + Search bar -->
        <div class="flex items-center space-x-3 w-full sm:w-auto">
            <button id="btn-save-all" onclick="saveAllPendingPrices()" 
                    class="hidden bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-2 px-4 rounded-xl text-xs shadow-lg shadow-emerald-600/30 transition-all flex items-center space-x-2 cursor-pointer active:scale-95 shrink-0">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span id="save-all-label">Enregistrer tout (0)</span>
            </button>

            <!-- Search bar -->
            <div class="w-full sm:w-72 relative">
                <input type="text" id="search-item" oninput="filterItems()" placeholder="Rechercher un article..." 
                       class="w-full bg-slate-900 border border-slate-700 rounded-xl pl-10 pr-4 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500 transition-colors">
                <div class="absolute left-3 top-2.5 text-slate-500">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Service Tabs Navigation -->
    <div class="bg-slate-900 border-b border-slate-800 px-6 py-3 shrink-0 flex items-center space-x-2 overflow-x-auto no-scrollbar">
        @foreach($services as $idx => $service)
            @php
                $isKilo = ($service->code === 'au_kilo' || str_contains(strtolower($service->name), 'kilo') || $service->id === 4);
            @endphp
            <button onclick="switchServiceTab('{{ $service->id }}')" id="service-tab-btn-{{ $service->id }}"
                    class="service-tab-btn px-4 py-1.5 rounded-full text-xs font-semibold text-slate-300 hover:text-white bg-slate-800 border border-slate-700/50 transition-all cursor-pointer {{ $idx === 0 ? 'tab-btn-active' : '' }}">
                @if($isKilo) ⚖️ @endif {{ $service->name }}
            </button>
        @endforeach
    </div>

    <!-- Main Workspace -->
    <div class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-4">
        <!-- Target Categories Filter (Pills) -->
        <div class="flex items-center space-x-2 overflow-x-auto pb-2 border-b border-slate-800 no-scrollbar">
            <button onclick="filterTarget('all')" id="target-tab-all"
                    class="target-tab px-3 py-1 rounded-lg text-xs font-semibold text-slate-300 hover:text-white bg-slate-800 border border-slate-700/50 transition-all cursor-pointer tab-btn-active">
                Tous
            </button>
            @foreach($targets as $target)
                <button onclick="filterTarget('{{ $target->id }}')" id="target-tab-{{ $target->id }}"
                        class="target-tab px-3 py-1 rounded-lg text-xs font-semibold text-slate-300 hover:text-white bg-slate-800 border border-slate-700/50 transition-all cursor-pointer">
                    {{ $target->name }}
                </button>
            @endforeach
        </div>

        <!-- Prices Tables for Each Service -->
        @foreach($services as $idx => $service)
            @php
                $isKiloService = ($service->code === 'au_kilo' || str_contains(strtolower($service->name), 'kilo') || $service->id === 4);
            @endphp
            <div id="service-table-content-{{ $service->id }}" class="service-table-content space-y-4 {{ $idx === 0 ? '' : 'hidden' }}">
                
                @if($isKiloService)
                    <!-- Top Control Banner for Au Kilo Uniform Pricing -->
                    <div class="bg-gradient-to-r from-amber-950/40 via-slate-800/80 to-slate-900 border border-amber-500/30 rounded-2xl p-5 shadow-xl flex flex-col lg:flex-row items-start lg:items-center justify-between gap-5">
                        <div class="space-y-1.5 max-w-xl">
                            <div class="flex items-center space-x-2">
                                <span class="text-2xl">⚖️</span>
                                <h3 class="text-sm font-extrabold text-amber-300 uppercase tracking-wide">Tarif Unique du Service Au Kilo</h3>
                                <span class="text-[10px] bg-amber-500/20 text-amber-300 border border-amber-500/30 px-2.5 py-0.5 rounded-full font-bold uppercase">Prix unique par kg</span>
                            </div>
                            <p class="text-xs text-slate-300 leading-relaxed">
                                Dans le service <strong>Au Kilo</strong>, tous les articles appliquent le même tarif au kilo. Définissez ce tarif unique une seule fois ci-contre. Renseignez ensuite le poids standard (en grammes) de chaque article dans le tableau ci-dessous.
                            </p>
                        </div>
                        <div class="flex items-center flex-wrap gap-3 bg-slate-900/90 p-3.5 rounded-xl border border-slate-700 shrink-0">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Tarif / Kg Détail (DA)</label>
                                <div class="relative">
                                    <input type="number" step="any" id="global-kilo-price-{{ $service->id }}" 
                                           value="{{ $service->price !== null ? floatval($service->price) : '' }}" min="0" placeholder="ex: 250"
                                           class="bg-slate-800 border border-slate-700 rounded-lg pl-3 pr-8 py-2 text-xs font-bold text-amber-300 font-mono w-32 focus:outline-none focus:border-amber-500 transition-colors">
                                    <span class="absolute right-2.5 top-2 text-[10px] font-bold text-slate-500 select-none">DA</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Tarif / Kg Gros (DA)</label>
                                <div class="relative">
                                    <input type="number" step="any" id="global-kilo-wholesale-{{ $service->id }}" 
                                           value="{{ $service->wholesale_price !== null ? floatval($service->wholesale_price) : '' }}" min="0" placeholder="ex: 200"
                                           class="bg-slate-800 border border-slate-700 rounded-lg pl-3 pr-8 py-2 text-xs font-bold text-indigo-300 font-mono w-32 focus:outline-none focus:border-indigo-500 transition-colors">
                                    <span class="absolute right-2.5 top-2 text-[10px] font-bold text-slate-500 select-none">DA</span>
                                </div>
                            </div>
                            <div class="self-end">
                                <button onclick="saveServicePrice('{{ $service->id }}', this)"
                                        class="bg-amber-600 hover:bg-amber-500 text-slate-950 font-bold py-2 px-4 rounded-lg text-xs shadow-lg shadow-amber-600/20 transition-all cursor-pointer flex items-center space-x-1.5 active:scale-95">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Enregistrer le tarif / kg</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="prices-card rounded-2xl overflow-hidden shadow-xl">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[750px]">
                            <thead>
                                <tr class="border-b border-slate-800 text-[10px] font-bold text-slate-400 uppercase tracking-wider bg-slate-800/20">
                                    <th class="py-3.5 px-6">Nom de l'article</th>
                                    <th class="py-3.5 px-4">Catégorie</th>
                                    
                                    @if($isKiloService)
                                        <th class="py-3.5 px-4 text-center">
                                            <span class="text-amber-400 font-bold">Poids standard (g)</span>
                                        </th>
                                        <th class="py-3.5 px-6 text-center">Tarif / Kg appliqué</th>
                                        <th class="py-3.5 px-6 text-center">Prix estimé / pièce</th>
                                        <th class="py-3.5 px-6 text-right">Actions</th>
                                    @else
                                        <th class="py-3.5 px-4 text-center">
                                            <span class="text-amber-400 font-bold">Poids standard (g)</span>
                                        </th>
                                        <th class="py-3.5 px-6 text-center">Tarif Détail (DA)</th>
                                        <th class="py-3.5 px-6 text-center">Tarif Gros (DA)</th>
                                        <th class="py-3.5 px-6 text-right">Actions</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody id="prices-tbody-{{ $service->id }}" data-rendered="{{ $idx === 0 ? '1' : '0' }}" class="divide-y divide-slate-800/50 text-xs text-slate-300">
                                @if($idx === 0)
                                @foreach($items as $item)
                                    @php
                                        $servicePrice = $item->servicePrices->firstWhere('service_id', $service->id);
                                        $rawDetailPrice = $servicePrice ? $servicePrice->price : null;
                                        $rawWholesalePrice = $servicePrice ? $servicePrice->wholesale_price : null;
                                        
                                        // Display clean numbers: if null or 0 with no positive price, treat as empty for clear placeholder
                                        $detailPrice = ($rawDetailPrice !== null && floatval($rawDetailPrice) > 0) ? floatval($rawDetailPrice) : '';
                                        $wholesalePrice = ($rawWholesalePrice !== null && floatval($rawWholesalePrice) > 0) ? floatval($rawWholesalePrice) : '';
                                        
                                        $kiloPrice = $service->price ? floatval($service->price) : 0;
                                        $stdWKg = $item->standard_weight ? floatval($item->standard_weight) / 1000 : 0;
                                        $estPrice = round($kiloPrice * $stdWKg, 0);
                                    @endphp
                                    <tr id="price-row-{{ $item->id }}-{{ $service->id }}" 
                                        class="hover:bg-slate-800/20 transition-colors price-row" 
                                        data-item-id="{{ $item->id }}"
                                        data-service-id="{{ $service->id }}"
                                        data-target-id="{{ $item->garment_target_id }}" 
                                        data-item-name="{{ strtolower($item->name) }}">
                                        <td class="py-3.5 px-6 font-bold text-slate-100 uppercase">
                                            {{ $item->name }}
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="px-2 py-0.5 rounded text-[9px] font-bold bg-slate-800 text-slate-300 border border-slate-700/60 uppercase">
                                                {{ $item->garmentTarget ? $item->garmentTarget->name : '-' }}
                                            </span>
                                        </td>
                                        
                                        @if($isKiloService)
                                            <!-- Au Kilo Row: Weight input + Applied /kg price + Estimated line price -->
                                            <td class="py-2 px-4 text-center">
                                                <div class="inline-flex items-center justify-center space-x-1">
                                                    <input type="number" step="any" id="weight-{{ $item->id }}-{{ $service->id }}" 
                                                           value="{{ $item->standard_weight !== null ? floatval($item->standard_weight) : '' }}" min="0" placeholder="ex: 500"
                                                           oninput="updateEstimatedPrice('{{ $item->id }}', '{{ $service->id }}'); markRowDirty('{{ $item->id }}', '{{ $service->id }}')"
                                                           onkeydown="handlePriceKeydown(event, '{{ $item->id }}', '{{ $service->id }}')"
                                                           class="weight-input-{{ $item->id }} bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs font-bold text-amber-400 focus:outline-none focus:border-amber-500 font-mono w-28 text-center transition-all">
                                                    <span class="text-[10px] text-slate-500 font-bold">g</span>
                                                </div>
                                            </td>
                                            <td class="py-2 px-6 text-center">
                                                <span class="kilo-unit-badge-{{ $service->id }} px-2.5 py-1 rounded-full text-xs font-mono font-bold bg-amber-500/10 text-amber-300 border border-amber-500/20">
                                                    {{ $service->price !== null ? floatval($service->price) . ' DA/kg' : 'Non défini' }}
                                                </span>
                                            </td>
                                            <td class="py-2 px-6 text-center">
                                                <span id="est-price-{{ $item->id }}-{{ $service->id }}" class="text-xs font-mono font-bold text-slate-300">
                                                    {{ $stdWKg > 0 && $kiloPrice > 0 ? $estPrice . ' DA' : '-' }}
                                                </span>
                                            </td>
                                            <td class="py-2 px-6 text-right">
                                                <div class="inline-flex items-center space-x-1.5 justify-end">
                                                    <span id="status-badge-{{ $item->id }}-{{ $service->id }}" class="hidden text-[9px] font-bold px-1.5 py-0.5 rounded"></span>
                                                    <button id="save-btn-{{ $item->id }}-{{ $service->id }}" 
                                                            onclick="saveKiloWeight('{{ $item->id }}', '{{ $service->id }}', this)" 
                                                            class="bg-amber-600 hover:bg-amber-500 text-slate-950 font-bold py-1.5 px-3 rounded-lg text-xs shadow-md shadow-amber-600/10 transition-all cursor-pointer flex items-center space-x-1.5">
                                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                        <span>Enregistrer</span>
                                                    </button>
                                                </div>
                                            </td>
                                        @else
                                            <!-- Standard Service Row (Pressing, Blanchisserie, Repassage...) -->
                                            <td class="py-2 px-4 text-center">
                                                <div class="inline-flex items-center justify-center space-x-1">
                                                    <input type="number" step="any" id="weight-{{ $item->id }}-{{ $service->id }}" 
                                                           value="{{ $item->standard_weight !== null ? floatval($item->standard_weight) : '' }}" min="0" placeholder="ex: 500"
                                                           oninput="markRowDirty('{{ $item->id }}', '{{ $service->id }}')"
                                                           onkeydown="handlePriceKeydown(event, '{{ $item->id }}', '{{ $service->id }}')"
                                                           class="weight-input-{{ $item->id }} bg-slate-900 border border-slate-700 rounded-lg px-2 py-1.5 text-xs font-bold text-amber-400 focus:outline-none focus:border-amber-500 font-mono w-24 text-center transition-all">
                                                    <span class="text-[10px] text-slate-500 font-bold">g</span>
                                                </div>
                                            </td>
                                            <td class="py-2 px-6 text-center">
                                                <input type="number" step="any" id="detail-{{ $item->id }}-{{ $service->id }}" 
                                                       value="{{ $detailPrice }}" min="0" placeholder="Non défini"
                                                       oninput="markRowDirty('{{ $item->id }}', '{{ $service->id }}')"
                                                       onkeydown="handlePriceKeydown(event, '{{ $item->id }}', '{{ $service->id }}')"
                                                       class="bg-slate-900 border border-slate-700 rounded-lg px-3 py-1.5 text-xs font-bold text-slate-100 focus:outline-none focus:border-indigo-500 font-mono w-28 text-center transition-all">
                                            </td>
                                            <td class="py-2 px-6 text-center">
                                                <input type="number" step="any" id="wholesale-{{ $item->id }}-{{ $service->id }}" 
                                                       value="{{ $wholesalePrice }}" min="0" placeholder="Non défini"
                                                       oninput="markRowDirty('{{ $item->id }}', '{{ $service->id }}')"
                                                       onkeydown="handlePriceKeydown(event, '{{ $item->id }}', '{{ $service->id }}')"
                                                       class="bg-slate-900 border border-slate-700 rounded-lg px-3 py-1.5 text-xs font-bold text-indigo-300 focus:outline-none focus:border-indigo-500 font-mono w-28 text-center transition-all">
                                            </td>
                                            <td class="py-2 px-6 text-right">
                                                <div class="inline-flex items-center space-x-1.5 justify-end">
                                                    <span id="status-badge-{{ $item->id }}-{{ $service->id }}" class="hidden text-[9px] font-bold px-1.5 py-0.5 rounded"></span>
                                                    <button id="save-btn-{{ $item->id }}-{{ $service->id }}" 
                                                            onclick="savePrice('{{ $item->id }}', '{{ $service->id }}', this)" 
                                                            class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-1.5 px-3 rounded-lg text-xs shadow-md shadow-indigo-600/10 transition-all cursor-pointer flex items-center space-x-1.5">
                                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                        <span>Enregistrer</span>
                                                    </button>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@section('scripts')
<script>
    @php
        $compactPricesItems = [];
        $compactPricesServices = [];
        $compactPricesMatrix = [];
        $compactWeightsMap = [];
        foreach ($items as $it) {
            $compactPricesItems[] = [
                'id' => $it->id,
                'name' => $it->name,
                'target_id' => $it->garment_target_id,
                'target_name' => $it->garmentTarget ? $it->garmentTarget->name : '-',
            ];
            $compactWeightsMap[$it->id] = $it->standard_weight !== null ? floatval($it->standard_weight) : '';
            $srvMap = [];
            foreach ($it->servicePrices as $sp) {
                $srvMap[$sp->service_id] = [
                    $sp->price !== null && floatval($sp->price) > 0 ? floatval($sp->price) : '',
                    $sp->wholesale_price !== null && floatval($sp->wholesale_price) > 0 ? floatval($sp->wholesale_price) : '',
                ];
            }
            $compactPricesMatrix[$it->id] = $srvMap;
        }
        foreach ($services as $srv) {
            $compactPricesServices[$srv->id] = [
                'id' => $srv->id,
                'is_kilo' => ($srv->code === 'au_kilo' || str_contains(strtolower($srv->name), 'kilo') || $srv->id === 4),
                'price' => $srv->price !== null ? floatval($srv->price) : null,
            ];
        }
    @endphp
    const pricesCatalogItems = @json($compactPricesItems);
    const pricesServicesMeta = @json($compactPricesServices);
    const pricesMatrix = @json($compactPricesMatrix);
    const itemWeightsMap = @json($compactWeightsMap);

    function escapeHtmlPrice(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function ensureServiceRowsRendered(serviceId) {
        const tbody = document.getElementById(`prices-tbody-${serviceId}`);
        if (!tbody || tbody.dataset.rendered === '1') return;

        const meta = pricesServicesMeta[serviceId] || { is_kilo: false, price: null };
        const isKiloService = Boolean(meta.is_kilo);
        const kiloPrice = meta.price !== null ? parseFloat(meta.price) : 0;
        const kiloBadgeText = meta.price !== null ? `${meta.price} DA/kg` : 'Non défini';
        const checkSvg = `<svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>`;

        const chunks = [];
        for (let i = 0; i < pricesCatalogItems.length; i++) {
            const it = pricesCatalogItems[i];
            const id = it.id;
            const stdW = itemWeightsMap[id] ?? '';
            const sp = (pricesMatrix[id] && pricesMatrix[id][serviceId]) ? pricesMatrix[id][serviceId] : ['', ''];
            const detailPrice = sp[0];
            const wholesalePrice = sp[1];
            const lowerName = escapeHtmlPrice((it.name || '').toLowerCase());
            const upperName = escapeHtmlPrice(it.name || '');
            const targetName = escapeHtmlPrice(it.target_name || '-');

            if (isKiloService) {
                const stdWKg = stdW !== '' ? parseFloat(stdW) / 1000 : 0;
                const estPrice = (stdWKg > 0 && kiloPrice > 0) ? `${Math.round(kiloPrice * stdWKg)} DA` : '-';
                chunks.push(`<tr id="price-row-${id}-${serviceId}" class="hover:bg-slate-800/20 transition-colors price-row" data-item-id="${id}" data-service-id="${serviceId}" data-target-id="${it.target_id}" data-item-name="${lowerName}"><td class="py-3.5 px-6 font-bold text-slate-100 uppercase">${upperName}</td><td class="py-3.5 px-4"><span class="px-2 py-0.5 rounded text-[9px] font-bold bg-slate-800 text-slate-300 border border-slate-700/60 uppercase">${targetName}</span></td><td class="py-2 px-4 text-center"><div class="inline-flex items-center justify-center space-x-1"><input type="number" step="any" id="weight-${id}-${serviceId}" value="${stdW}" min="0" placeholder="ex: 500" oninput="updateEstimatedPrice('${id}', '${serviceId}'); markRowDirty('${id}', '${serviceId}')" onkeydown="handlePriceKeydown(event, '${id}', '${serviceId}')" class="weight-input-${id} bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs font-bold text-amber-400 focus:outline-none focus:border-amber-500 font-mono w-28 text-center transition-all"><span class="text-[10px] text-slate-500 font-bold">g</span></div></td><td class="py-2 px-6 text-center"><span class="kilo-unit-badge-${serviceId} px-2.5 py-1 rounded-full text-xs font-mono font-bold bg-amber-500/10 text-amber-300 border border-amber-500/20">${kiloBadgeText}</span></td><td class="py-2 px-6 text-center"><span id="est-price-${id}-${serviceId}" class="text-xs font-mono font-bold text-slate-300">${estPrice}</span></td><td class="py-2 px-6 text-right"><div class="inline-flex items-center space-x-1.5 justify-end"><span id="status-badge-${id}-${serviceId}" class="hidden text-[9px] font-bold px-1.5 py-0.5 rounded"></span><button id="save-btn-${id}-${serviceId}" onclick="saveKiloWeight('${id}', '${serviceId}', this)" class="bg-amber-600 hover:bg-amber-500 text-slate-950 font-bold py-1.5 px-3 rounded-lg text-xs shadow-md shadow-amber-600/10 transition-all cursor-pointer flex items-center space-x-1.5">${checkSvg}<span>Enregistrer</span></button></div></td></tr>`);
            } else {
                chunks.push(`<tr id="price-row-${id}-${serviceId}" class="hover:bg-slate-800/20 transition-colors price-row" data-item-id="${id}" data-service-id="${serviceId}" data-target-id="${it.target_id}" data-item-name="${lowerName}"><td class="py-3.5 px-6 font-bold text-slate-100 uppercase">${upperName}</td><td class="py-3.5 px-4"><span class="px-2 py-0.5 rounded text-[9px] font-bold bg-slate-800 text-slate-300 border border-slate-700/60 uppercase">${targetName}</span></td><td class="py-2 px-4 text-center"><div class="inline-flex items-center justify-center space-x-1"><input type="number" step="any" id="weight-${id}-${serviceId}" value="${stdW}" min="0" placeholder="ex: 500" oninput="markRowDirty('${id}', '${serviceId}')" onkeydown="handlePriceKeydown(event, '${id}', '${serviceId}')" class="weight-input-${id} bg-slate-900 border border-slate-700 rounded-lg px-2 py-1.5 text-xs font-bold text-amber-400 focus:outline-none focus:border-amber-500 font-mono w-24 text-center transition-all"><span class="text-[10px] text-slate-500 font-bold">g</span></div></td><td class="py-2 px-6 text-center"><input type="number" step="any" id="detail-${id}-${serviceId}" value="${detailPrice}" min="0" placeholder="Non défini" oninput="markRowDirty('${id}', '${serviceId}')" onkeydown="handlePriceKeydown(event, '${id}', '${serviceId}')" class="bg-slate-900 border border-slate-700 rounded-lg px-3 py-1.5 text-xs font-bold text-slate-100 focus:outline-none focus:border-indigo-500 font-mono w-28 text-center transition-all"></td><td class="py-2 px-6 text-center"><input type="number" step="any" id="wholesale-${id}-${serviceId}" value="${wholesalePrice}" min="0" placeholder="Non défini" oninput="markRowDirty('${id}', '${serviceId}')" onkeydown="handlePriceKeydown(event, '${id}', '${serviceId}')" class="bg-slate-900 border border-slate-700 rounded-lg px-3 py-1.5 text-xs font-bold text-indigo-300 focus:outline-none focus:border-indigo-500 font-mono w-28 text-center transition-all"></td><td class="py-2 px-6 text-right"><div class="inline-flex items-center space-x-1.5 justify-end"><span id="status-badge-${id}-${serviceId}" class="hidden text-[9px] font-bold px-1.5 py-0.5 rounded"></span><button id="save-btn-${id}-${serviceId}" onclick="savePrice('${id}', '${serviceId}', this)" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-1.5 px-3 rounded-lg text-xs shadow-md shadow-indigo-600/10 transition-all cursor-pointer flex items-center space-x-1.5">${checkSvg}<span>Enregistrer</span></button></div></td></tr>`);
            }
        }

        tbody.innerHTML = chunks.join('');
        tbody.dataset.rendered = '1';
    }

    let activeServiceId = '{{ $services->first() ? $services->first()->id : "" }}';
    let activeTargetId = 'all';
    const dirtyRows = new Map(); // tracks pending changes: key = `${itemId}-${serviceId}` -> { itemId, serviceId }

    // Tab Switching
    window.switchServiceTab = function(serviceId) {
        // Save pending changes of current tab if any
        if (dirtyRows.size > 0) {
            saveAllPendingPrices();
        }

        activeServiceId = serviceId;
        ensureServiceRowsRendered(serviceId);

        document.querySelectorAll('.service-tab-btn').forEach(btn => {
            btn.classList.remove('tab-btn-active');
        });
        const activeBtn = document.getElementById(`service-tab-btn-${serviceId}`);
        if (activeBtn) activeBtn.classList.add('tab-btn-active');

        document.querySelectorAll('.service-table-content').forEach(content => {
            content.classList.add('hidden');
        });
        const activeTable = document.getElementById(`service-table-content-${serviceId}`);
        if (activeTable) activeTable.classList.remove('hidden');

        // If Blanchisserie service (serviceId 2), auto-focus on Linge de maison (ID 5) if currently "all"
        if (parseInt(serviceId) === 2 && activeTargetId === 'all') {
            filterTarget('5');
        } else {
            filterItems();
        }

        updateSaveAllButton();
    };

    window.filterTarget = function(targetId) {
        activeTargetId = targetId;

        document.querySelectorAll('.target-tab').forEach(btn => {
            btn.classList.remove('tab-btn-active');
        });
        const activeTab = document.getElementById(`target-tab-${targetId}`);
        if (activeTab) activeTab.classList.add('tab-btn-active');

        filterItems();
    };

    window.filterItems = function() {
        const searchTerm = document.getElementById('search-item').value.toLowerCase().trim();

        document.querySelectorAll(`#service-table-content-${activeServiceId} .price-row`).forEach(row => {
            const rowTargetId = row.getAttribute('data-target-id');
            const rowItemName = row.getAttribute('data-item-name');

            const matchesTarget = (activeTargetId === 'all' || rowTargetId === activeTargetId);
            const matchesSearch = (searchTerm === '' || rowItemName.includes(searchTerm));

            if (matchesTarget && matchesSearch) {
                row.classList.remove('hidden');
            } else {
                row.classList.add('hidden');
            }
        });
    };

    // Track unsaved modifications
    window.markRowDirty = function(itemId, serviceId) {
        const key = `${itemId}-${serviceId}`;
        dirtyRows.set(key, { itemId: parseInt(itemId), serviceId: parseInt(serviceId) });

        const row = document.getElementById(`price-row-${itemId}-${serviceId}`);
        if (row) {
            row.classList.add('row-dirty');
            const badge = document.getElementById(`status-badge-${itemId}-${serviceId}`);
            if (badge) {
                badge.textContent = "Modifié";
                badge.className = "text-[9px] font-bold text-amber-400 bg-amber-500/10 px-1.5 py-0.5 rounded border border-amber-500/20";
                badge.classList.remove('hidden');
            }
        }
        updateSaveAllButton();
    };

    window.updateSaveAllButton = function() {
        const btnSaveAll = document.getElementById('btn-save-all');
        const label = document.getElementById('save-all-label');
        if (!btnSaveAll) return;

        // Count pending for current active service
        let count = 0;
        dirtyRows.forEach(item => {
            if (String(item.serviceId) === String(activeServiceId)) {
                count++;
            }
        });

        if (count > 0) {
            label.textContent = `Enregistrer tout (${count})`;
            btnSaveAll.classList.remove('hidden');
        } else {
            btnSaveAll.classList.add('hidden');
        }
    };

    // Keyboard navigation: Enter saves the row and jumps to the next row's input
    window.handlePriceKeydown = function(e, itemId, serviceId) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const currentInput = e.target;
            
            // Save this row immediately
            savePrice(itemId, serviceId);

            // Move to the next visible row
            focusNextRowInput(currentInput, serviceId);
        }
    };

    function focusNextRowInput(currentInput, serviceId) {
        const currentRow = currentInput.closest('tr');
        if (!currentRow) return;

        const visibleRows = Array.from(document.querySelectorAll(`#service-table-content-${serviceId} tbody tr:not(.hidden)`));
        const currentIndex = visibleRows.indexOf(currentRow);

        if (currentIndex !== -1 && currentIndex + 1 < visibleRows.length) {
            const nextRow = visibleRows[currentIndex + 1];
            // Determine input identifier suffix (weight, detail, or wholesale)
            let inputPrefix = 'detail';
            if (currentInput.id.startsWith('wholesale-')) inputPrefix = 'wholesale';
            if (currentInput.id.startsWith('weight-')) inputPrefix = 'weight';

            const nextItemId = nextRow.getAttribute('data-item-id');
            const targetInput = document.getElementById(`${inputPrefix}-${nextItemId}-${serviceId}`);
            if (targetInput) {
                targetInput.focus();
                targetInput.select();
            }
        }
    }

    // Calculate estimated line price for Au Kilo items
    window.updateEstimatedPrice = function(itemId, serviceId) {
        const weightInput = document.getElementById(`weight-${itemId}-${serviceId}`);
        const globalPriceInput = document.getElementById(`global-kilo-price-${serviceId}`);
        const estSpan = document.getElementById(`est-price-${itemId}-${serviceId}`);
        if (!weightInput || !estSpan) return;

        const weightG = parseFloat(weightInput.value) || 0;
        const kiloPrice = globalPriceInput ? (parseFloat(globalPriceInput.value) || 0) : 0;

        if (weightG > 0 && kiloPrice > 0) {
            const est = Math.round((weightG / 1000) * kiloPrice);
            estSpan.textContent = `${est} DA`;
        } else {
            estSpan.textContent = '-';
        }
    };

    // Save uniform kilo service price
    window.saveServicePrice = function(serviceId, button) {
        const priceInput = document.getElementById(`global-kilo-price-${serviceId}`);
        const wholesaleInput = document.getElementById(`global-kilo-wholesale-${serviceId}`);

        const price = priceInput ? priceInput.value.trim().replace(',', '.') : '';
        const wholesalePrice = wholesaleInput ? wholesaleInput.value.trim().replace(',', '.') : '';

        const originalContent = button.innerHTML;
        button.disabled = true;
        button.className = "bg-slate-700 text-slate-400 font-bold py-2 px-4 rounded-lg text-xs transition-all flex items-center space-x-1.5 cursor-not-allowed";
        button.innerHTML = `
            <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span>Enregistrement...</span>
        `;

        fetch('/admin/prices/service-price', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                service_id: serviceId,
                price: price !== '' ? parseFloat(price) : null,
                wholesale_price: wholesalePrice !== '' ? parseFloat(wholesalePrice) : null
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                button.className = "bg-emerald-600 text-white font-bold py-2 px-4 rounded-lg text-xs transition-all flex items-center space-x-1.5";
                button.innerHTML = `
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Tarif au kilo enregistré !</span>
                `;

                // Update all unit price badges in the table
                const formattedPrice = price !== '' ? `${parseFloat(price)} DA/kg` : 'Non défini';
                document.querySelectorAll(`.kilo-unit-badge-${serviceId}`).forEach(b => {
                    b.textContent = formattedPrice;
                });

                // Recalculate estimated prices
                document.querySelectorAll(`[id^="weight-"][id$="-${serviceId}"]`).forEach(input => {
                    const parts = input.id.split('-');
                    if (parts.length >= 3) {
                        updateEstimatedPrice(parts[1], serviceId);
                    }
                });

                setTimeout(() => {
                    button.disabled = false;
                    button.className = "bg-amber-600 hover:bg-amber-500 text-slate-950 font-bold py-2 px-4 rounded-lg text-xs shadow-lg shadow-amber-600/20 transition-all cursor-pointer flex items-center space-x-1.5 active:scale-95";
                    button.innerHTML = originalContent;
                }, 1500);
            } else {
                button.disabled = false;
                button.className = "bg-rose-600 hover:bg-rose-500 text-white font-bold py-2 px-4 rounded-lg text-xs transition-all cursor-pointer flex items-center space-x-1.5";
                button.innerHTML = `<span>Erreur !</span>`;
                setTimeout(() => {
                    button.className = "bg-amber-600 hover:bg-amber-500 text-slate-950 font-bold py-2 px-4 rounded-lg text-xs shadow-lg shadow-amber-600/20 transition-all cursor-pointer flex items-center space-x-1.5 active:scale-95";
                    button.innerHTML = originalContent;
                }, 2000);
                showAppAlert(`Erreur : ${data.message}`, "error", "Erreur");
            }
        })
        .catch(err => {
            button.disabled = false;
            button.className = "bg-amber-600 hover:bg-amber-500 text-slate-950 font-bold py-2 px-4 rounded-lg text-xs shadow-lg shadow-amber-600/20 transition-all cursor-pointer flex items-center space-x-1.5 active:scale-95";
            button.innerHTML = originalContent;
            showAppAlert("Erreur réseau ou connexion perdue.", "error", "Erreur");
        });
    };

    // Save individual item standard weight in Au Kilo
    window.saveKiloWeight = function(itemId, serviceId, button) {
        const weightInput = document.getElementById(`weight-${itemId}-${serviceId}`);
        const standardWeight = weightInput ? weightInput.value.trim().replace(',', '.') : '';

        const targetBtn = button || document.getElementById(`save-btn-${itemId}-${serviceId}`);
        const originalContent = targetBtn ? targetBtn.innerHTML : 'Enregistrer';
        
        if (targetBtn) {
            targetBtn.disabled = true;
            targetBtn.innerHTML = `<span>...</span>`;
        }

        fetch('/admin/prices/update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                garment_item_id: parseInt(itemId),
                service_id: parseInt(serviceId),
                standard_weight: standardWeight !== '' ? parseFloat(standardWeight) : null
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const key = `${itemId}-${serviceId}`;
                dirtyRows.delete(key);
                updateSaveAllButton();

                const row = document.getElementById(`price-row-${itemId}-${serviceId}`);
                if (row) {
                    row.classList.remove('row-dirty');
                    row.classList.add('row-saved');
                    setTimeout(() => row.classList.remove('row-saved'), 1500);
                }

                const badge = document.getElementById(`status-badge-${itemId}-${serviceId}`);
                if (badge) {
                    badge.textContent = "Enregistré";
                    badge.className = "text-[9px] font-bold text-emerald-400 bg-emerald-500/10 px-1.5 py-0.5 rounded border border-emerald-500/20";
                    badge.classList.remove('hidden');
                    setTimeout(() => badge.classList.add('hidden'), 2000);
                }

                // Synchronize weight inputs for this item across other service tabs
                itemWeightsMap[itemId] = standardWeight;
                document.querySelectorAll(`.weight-input-${itemId}`).forEach(inp => {
                    inp.value = standardWeight;
                });

                updateEstimatedPrice(itemId, serviceId);

                if (targetBtn) {
                    targetBtn.disabled = false;
                    targetBtn.innerHTML = `<span>✓</span>`;
                    setTimeout(() => { targetBtn.innerHTML = originalContent; }, 1200);
                }
            } else {
                if (targetBtn) {
                    targetBtn.disabled = false;
                    targetBtn.innerHTML = `<span>Erreur</span>`;
                    setTimeout(() => { targetBtn.innerHTML = originalContent; }, 2000);
                }
                showAppAlert(`Erreur : ${data.message}`, "error", "Erreur");
            }
        })
        .catch(err => {
            if (targetBtn) {
                targetBtn.disabled = false;
                targetBtn.innerHTML = originalContent;
            }
            showAppAlert("Erreur réseau ou connexion perdue.", "error", "Erreur");
        });
    };

    // Save individual item price for non-kilo services
    window.savePrice = function(itemId, serviceId, button) {
        const detailInput = document.getElementById(`detail-${itemId}-${serviceId}`);
        const wholesaleInput = document.getElementById(`wholesale-${itemId}-${serviceId}`);
        const weightInput = document.getElementById(`weight-${itemId}-${serviceId}`);
        
        const detailPrice = detailInput ? detailInput.value.trim().replace(',', '.') : '';
        const wholesalePrice = wholesaleInput ? wholesaleInput.value.trim().replace(',', '.') : '';
        const standardWeight = weightInput ? weightInput.value.trim().replace(',', '.') : '';

        const targetBtn = button || document.getElementById(`save-btn-${itemId}-${serviceId}`);
        const originalContent = targetBtn ? targetBtn.innerHTML : 'Enregistrer';

        if (targetBtn) {
            targetBtn.disabled = true;
            targetBtn.innerHTML = `<span>...</span>`;
        }

        fetch('/admin/prices/update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                garment_item_id: parseInt(itemId),
                service_id: parseInt(serviceId),
                price: detailPrice !== '' ? parseFloat(detailPrice) : null,
                wholesale_price: wholesalePrice !== '' ? parseFloat(wholesalePrice) : null,
                standard_weight: standardWeight !== '' ? parseFloat(standardWeight) : null
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const key = `${itemId}-${serviceId}`;
                dirtyRows.delete(key);
                updateSaveAllButton();

                const row = document.getElementById(`price-row-${itemId}-${serviceId}`);
                if (row) {
                    row.classList.remove('row-dirty');
                    row.classList.add('row-saved');
                    setTimeout(() => row.classList.remove('row-saved'), 1500);
                }

                const badge = document.getElementById(`status-badge-${itemId}-${serviceId}`);
                if (badge) {
                    badge.textContent = data.action === 'deleted' ? "Supprimé" : "Enregistré";
                    badge.className = "text-[9px] font-bold text-emerald-400 bg-emerald-500/10 px-1.5 py-0.5 rounded border border-emerald-500/20";
                    badge.classList.remove('hidden');
                    setTimeout(() => badge.classList.add('hidden'), 2000);
                }

                // Synchronize weight inputs for this item across other service tabs if provided
                if (standardWeight !== '') {
                    itemWeightsMap[itemId] = standardWeight;
                    document.querySelectorAll(`.weight-input-${itemId}`).forEach(inp => {
                        inp.value = standardWeight;
                    });
                }

                if (targetBtn) {
                    targetBtn.disabled = false;
                    targetBtn.innerHTML = `<span>✓</span>`;
                    setTimeout(() => { targetBtn.innerHTML = originalContent; }, 1200);
                }
            } else {
                if (targetBtn) {
                    targetBtn.disabled = false;
                    targetBtn.innerHTML = `<span>Erreur</span>`;
                    setTimeout(() => { targetBtn.innerHTML = originalContent; }, 2000);
                }
                showAppAlert(`Erreur : ${data.message}`, "error", "Erreur");
            }
        })
        .catch(err => {
            if (targetBtn) {
                targetBtn.disabled = false;
                targetBtn.innerHTML = originalContent;
            }
            showAppAlert("Erreur réseau ou connexion perdue.", "error", "Erreur");
        });
    };

    // Bulk Save all modified rows for the active service
    window.saveAllPendingPrices = function() {
        const itemsToSave = [];

        dirtyRows.forEach(({ itemId, serviceId }) => {
            if (String(serviceId) === String(activeServiceId)) {
                const detailInput = document.getElementById(`detail-${itemId}-${serviceId}`);
                const wholesaleInput = document.getElementById(`wholesale-${itemId}-${serviceId}`);
                const weightInput = document.getElementById(`weight-${itemId}-${serviceId}`);

                const detailPrice = detailInput ? detailInput.value.trim().replace(',', '.') : '';
                const wholesalePrice = wholesaleInput ? wholesaleInput.value.trim().replace(',', '.') : '';
                const standardWeight = weightInput ? weightInput.value.trim().replace(',', '.') : '';

                itemsToSave.push({
                    garment_item_id: parseInt(itemId),
                    price: detailPrice !== '' ? parseFloat(detailPrice) : null,
                    wholesale_price: wholesalePrice !== '' ? parseFloat(wholesalePrice) : null,
                    standard_weight: standardWeight !== '' ? parseFloat(standardWeight) : null
                });
            }
        });

        if (itemsToSave.length === 0) return;

        const saveAllBtn = document.getElementById('btn-save-all');
        const originalContent = saveAllBtn ? saveAllBtn.innerHTML : '';
        if (saveAllBtn) {
            saveAllBtn.disabled = true;
            saveAllBtn.innerHTML = `
                <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Enregistrement (${itemsToSave.length})...</span>
            `;
        }

        fetch('/admin/prices/bulk-update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                service_id: parseInt(activeServiceId),
                items: itemsToSave
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                itemsToSave.forEach(it => {
                    const key = `${it.garment_item_id}-${activeServiceId}`;
                    dirtyRows.delete(key);

                    const row = document.getElementById(`price-row-${it.garment_item_id}-${activeServiceId}`);
                    if (row) {
                        row.classList.remove('row-dirty');
                        row.classList.add('row-saved');
                        setTimeout(() => row.classList.remove('row-saved'), 1500);
                    }

                    const badge = document.getElementById(`status-badge-${it.garment_item_id}-${activeServiceId}`);
                    if (badge) {
                        badge.textContent = "Enregistré";
                        badge.className = "text-[9px] font-bold text-emerald-400 bg-emerald-500/10 px-1.5 py-0.5 rounded border border-emerald-500/20";
                        badge.classList.remove('hidden');
                        setTimeout(() => badge.classList.add('hidden'), 2000);
                    }
                });

                updateSaveAllButton();
                showAppAlert(data.message, "success", "Enregistrement Terminé");
            } else {
                showAppAlert(`Erreur : ${data.message}`, "error", "Erreur");
            }
        })
        .catch(err => {
            showAppAlert("Erreur réseau ou connexion perdue.", "error", "Erreur");
        })
        .finally(() => {
            if (saveAllBtn) {
                saveAllBtn.disabled = false;
                saveAllBtn.innerHTML = originalContent;
            }
            updateSaveAllButton();
        });
    };
</script>
@endsection
