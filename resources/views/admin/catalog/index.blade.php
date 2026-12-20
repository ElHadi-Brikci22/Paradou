@extends('layouts.app')

@section('title', 'Gestion Articles & Référentiels')

@section('styles')
<style>
    .catalog-card {
        background-color: rgba(30, 41, 59, 0.4);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(71, 85, 105, 0.2);
    }
    .tab-btn-active {
        background-color: #4f46e5 !important;
        color: #ffffff !important;
        box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.2);
    }
</style>
@endsection

@section('content')
@php
    // Detect active main tab from request parameter, default to 'items'
    $activeMainTab = request()->query('tab', 'items');
    if (!in_array($activeMainTab, ['items', 'targets', 'subcategories', 'services'])) {
        $activeMainTab = 'items';
    }
@endphp

<div class="flex-1 flex flex-col min-w-0 bg-slate-900 overflow-hidden">
    <!-- Header panel -->
    <div class="bg-slate-800/40 p-5 border-b border-slate-700/50 shrink-0 flex flex-col sm:flex-row gap-4 items-center justify-between">
        <div>
            <h2 class="text-xl font-bold font-display text-white">Gestion du Référentiel & Tarifs</h2>
            <p class="text-xs text-slate-400">Gérer les articles du catalogue, les catégories d'habits, les sous-catégories et les services</p>
        </div>

        <div class="flex items-center space-x-2">
            <!-- Add Item button (shown in Items tab) -->
            <button onclick="openAddCatalogModal()" id="btn-add-item"
                    class="main-add-btn px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold font-display rounded-lg shadow-lg shadow-indigo-600/10 transition-colors flex items-center space-x-1.5 cursor-pointer {{ $activeMainTab === 'items' ? '' : 'hidden' }}">
                <span>+ Nouvel Article</span>
            </button>

            <!-- Add Target button (shown in Targets tab) -->
            <button onclick="openAddTargetModal()" id="btn-add-target"
                    class="main-add-btn px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold font-display rounded-lg shadow-lg shadow-indigo-600/10 transition-colors flex items-center space-x-1.5 cursor-pointer {{ $activeMainTab === 'targets' ? '' : 'hidden' }}">
                <span>+ Nouvelle Catégorie</span>
            </button>

            <!-- Add Subcategory button (shown in Subcategories tab) -->
            <button onclick="openAddSubcategoryModal()" id="btn-add-subcategory"
                    class="main-add-btn px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold font-display rounded-lg shadow-lg shadow-indigo-600/10 transition-colors flex items-center space-x-1.5 cursor-pointer {{ $activeMainTab === 'subcategories' ? '' : 'hidden' }}">
                <span>+ Nouvelle Sous-Catégorie</span>
            </button>

            <!-- Add Service button (shown in Services tab) -->
            <button onclick="openAddServiceModal()" id="btn-add-service"
                    class="main-add-btn px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold font-display rounded-lg shadow-lg shadow-indigo-600/10 transition-colors flex items-center space-x-1.5 cursor-pointer {{ $activeMainTab === 'services' ? '' : 'hidden' }}">
                <span>+ Nouveau Service</span>
            </button>
        </div>
    </div>

    <!-- Main Navigation Tabs -->
    <div class="bg-slate-900 border-b border-slate-800 px-6 py-3 shrink-0 flex items-center space-x-2 overflow-x-auto">
        <button onclick="switchMainTab('items')" id="main-tab-btn-items"
                class="main-tab-btn px-4 py-1.5 rounded-full text-xs font-semibold text-slate-300 hover:text-white bg-slate-800 border border-slate-700/50 transition-all cursor-pointer {{ $activeMainTab === 'items' ? 'tab-btn-active' : '' }}">
            Articles & Tarifs
        </button>
        <button onclick="switchMainTab('targets')" id="main-tab-btn-targets"
                class="main-tab-btn px-4 py-1.5 rounded-full text-xs font-semibold text-slate-300 hover:text-white bg-slate-800 border border-slate-700/50 transition-all cursor-pointer {{ $activeMainTab === 'targets' ? 'tab-btn-active' : '' }}">
            Catégories
        </button>
        <button onclick="switchMainTab('subcategories')" id="main-tab-btn-subcategories"
                class="main-tab-btn px-4 py-1.5 rounded-full text-xs font-semibold text-slate-300 hover:text-white bg-slate-800 border border-slate-700/50 transition-all cursor-pointer {{ $activeMainTab === 'subcategories' ? 'tab-btn-active' : '' }}">
            Sous-catégories
        </button>
        <button onclick="switchMainTab('services')" id="main-tab-btn-services"
                class="main-tab-btn px-4 py-1.5 rounded-full text-xs font-semibold text-slate-300 hover:text-white bg-slate-800 border border-slate-700/50 transition-all cursor-pointer {{ $activeMainTab === 'services' ? 'tab-btn-active' : '' }}">
            Services
        </button>
    </div>

    <!-- Main Workspace -->
    <div class="flex-1 overflow-y-auto p-6 space-y-4">
        @if(session('success'))
            <div class="p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-semibold rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 bg-rose-500/10 border border-rose-500/20 text-rose-400 text-xs font-semibold rounded-xl space-y-1">
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Tab 1: Articles & Prices -->
        <div id="main-tab-content-items" class="main-tab-content space-y-4 {{ $activeMainTab === 'items' ? '' : 'hidden' }}">
            <!-- Filter Controls Bar (Search by Name, Category, Subcategory, Service) -->
            <div class="catalog-card p-4 rounded-2xl border border-slate-700/50 shadow-lg space-y-3">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <!-- 1. Search by Name -->
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">🔍 Recherche par Nom</label>
                        <div class="relative">
                            <input type="text" id="catalog-filter-name" oninput="applyCatalogFilters()" placeholder="Ex: Chemise, Robe, Couette..."
                                   class="w-full bg-slate-900 border border-slate-700 rounded-lg pl-8 pr-3 py-1.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 transition-colors">
                            <svg class="h-4 w-4 text-slate-500 absolute left-2.5 top-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <!-- 2. Filter by Category / Target -->
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">🏷️ Catégorie</label>
                        <select id="catalog-filter-target" onchange="onFilterTargetSelectChange()"
                                class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500 transition-colors">
                            <option value="all">Toutes les catégories</option>
                            @foreach($targets as $target)
                                <option value="{{ $target->id }}">{{ $target->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 3. Filter by Subcategory -->
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">📁 Sous-Catégorie</label>
                        <select id="catalog-filter-subcategory" onchange="applyCatalogFilters()"
                                class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500 transition-colors">
                            <option value="all">Toutes les sous-catégories</option>
                            @foreach($subcategories as $subcat)
                                <option value="{{ $subcat->id }}" data-target-id="{{ $subcat->garment_target_id }}">
                                    {{ $subcat->garmentTarget ? $subcat->garmentTarget->name . ' - ' : '' }}{{ $subcat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 4. Filter by Service -->
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">⚡ Service</label>
                        <select id="catalog-filter-service" onchange="applyCatalogFilters()"
                                class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500 transition-colors">
                            <option value="all">Tous les services</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}">{{ $service->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Sub-navigation Category Quick Tabs & Summary Bar -->
                <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-800/80">
                    <div class="flex items-center space-x-1.5 overflow-x-auto py-0.5 no-scrollbar">
                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mr-1">Accès rapide :</span>
                        <button onclick="filterTarget('all')" id="target-tab-all"
                                class="target-tab px-2.5 py-1 rounded-lg text-xs font-semibold text-slate-300 hover:text-white bg-slate-800 border border-slate-700/50 transition-all cursor-pointer tab-btn-active">
                            Tous
                        </button>
                        @foreach($targets as $target)
                            <button onclick="filterTarget('{{ $target->id }}')" id="target-tab-{{ $target->id }}"
                                    class="target-tab px-2.5 py-1 rounded-lg text-xs font-semibold text-slate-300 hover:text-white bg-slate-800 border border-slate-700/50 transition-all cursor-pointer">
                                {{ $target->name }}
                            </button>
                        @endforeach
                    </div>

                    <div class="flex items-center space-x-3 text-xs">
                        <span id="catalog-filter-counter" class="text-slate-400 font-mono font-bold text-[11px] bg-slate-900 px-2 py-1 rounded border border-slate-800">
                            Affichage de {{ count($items) }} articles
                        </span>
                        <button type="button" onclick="resetCatalogFilters()" 
                                class="text-indigo-400 hover:text-indigo-300 font-bold transition-colors cursor-pointer text-[11px] flex items-center space-x-1">
                            <span>🔄 Réinitialiser</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="catalog-card rounded-2xl overflow-hidden shadow-xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[800px]">
                        <thead>
                            <tr class="border-b border-slate-800 text-[10px] font-bold text-slate-400 uppercase tracking-wider bg-slate-800/20">
                                <th class="py-3.5 px-6">Nom de l'article</th>
                                <th class="py-3.5 px-4">Catégorie</th>
                                <th class="py-3.5 px-4">Sous-Catégorie</th>
                                <th class="py-3.5 px-3 text-center font-display font-medium text-indigo-300">Pièces (Cintres)</th>
                                <th class="py-3.5 px-3 text-center font-display font-medium text-amber-400">Poids std (g)</th>
                                @foreach($services as $service)
                                    <th class="py-3.5 px-3 text-center font-display font-medium">{{ $service->name }}</th>
                                @endforeach
                                <th class="py-3.5 px-6 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/50 text-xs text-slate-300">
                            @foreach($items as $item)
                                @php
                                    $itemPrices = [];
                                    $itemServices = [];
                                    foreach($item->servicePrices as $sp) {
                                        $itemPrices[$sp->service_id] = $sp->price;
                                        $itemServices[] = $sp->service_id;
                                    }
                                    $servicesAttr = implode(',', $itemServices);
                                @endphp
                                <tr onclick="handleItemRowClick(event, {{ $item->id }})" 
                                    class="hover:bg-slate-800/40 transition-colors cursor-pointer group catalog-row" 
                                    data-name="{{ mb_strtolower($item->name) }}"
                                    data-target-id="{{ $item->garment_target_id }}" 
                                    data-subcategory-id="{{ $item->garment_subcategory_id ?: '' }}"
                                    data-services="{{ $servicesAttr }}">
                                     <td class="py-3 px-6 font-bold text-slate-100 uppercase">
                                         <div class="flex items-center space-x-3">
                                             @if($item->image_path)
                                                 <div class="h-9 w-9 rounded-lg bg-white p-0.5 flex items-center justify-center border border-slate-600/50 shrink-0 shadow-xs">
                                                     <img src="{{ asset($item->image_path) }}" class="h-full w-full object-contain" alt="{{ $item->name }}" loading="lazy" onerror="this.parentElement.innerHTML='<span class=\'text-xs\'>👕</span>'">
                                                 </div>
                                             @else
                                                 <div class="h-9 w-9 rounded-lg bg-white border border-slate-600/50 flex items-center justify-center text-slate-500 text-[10px] font-bold shrink-0 shadow-xs">
                                                     👕
                                                 </div>
                                             @endif
                                             <div class="flex items-center space-x-2">
                                                 <span class="group-hover:text-indigo-300 transition-colors">{{ $item->name }}</span>
                                                 @if($item->isCarpet())
                                                     <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-500/15 text-amber-300 border border-amber-500/30 uppercase tracking-wide">
                                                         📐 Tapis (m²)
                                                     </span>
                                                 @endif
                                             </div>
                                         </div>
                                     </td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-0.5 rounded text-[9px] font-bold bg-slate-800 text-slate-300 border border-slate-700/60 uppercase">
                                            {{ $item->garmentTarget ? $item->garmentTarget->name : '-' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        @if($item->garmentSubcategory)
                                            <span class="px-2 py-0.5 rounded text-[9px] font-bold bg-indigo-500/15 text-indigo-300 border border-indigo-500/30 uppercase">
                                                {{ $item->garmentSubcategory->name }}
                                            </span>
                                        @else
                                            <span class="text-slate-600 font-mono text-[10px]">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 text-center font-mono">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ ($item->pieces_count ?: 1) > 1 ? 'bg-amber-500/20 text-amber-300 border border-amber-500/40' : 'bg-slate-800 text-slate-300 border border-slate-700' }}">
                                            🏷️ {{ $item->pieces_count ?: 1 }} {{ ($item->pieces_count ?: 1) > 1 ? 'pcs' : 'pc' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-center font-mono">
                                        @if($item->standard_weight)
                                            <span class="text-amber-400 font-bold">{{ floatval($item->standard_weight) }}</span> <span class="text-[9px] text-slate-500">g</span>
                                        @else
                                            <span class="text-slate-600">-</span>
                                        @endif
                                    </td>
                                    @foreach($services as $service)
                                        @php
                                            $price = $itemPrices[$service->id] ?? null;
                                        @endphp
                                        <td class="py-3 px-3 text-center font-mono text-slate-300">
                                            @if($price !== null)
                                                <span class="text-indigo-400 font-bold">{{ number_format($price, 0) }}</span> <span class="text-[9px] text-slate-500">DA</span>
                                            @else
                                                <span class="text-slate-600">-</span>
                                            @endif
                                        </td>
                                    @endforeach
                                    <td class="py-3 px-6 text-right">
                                        <div class="flex items-center justify-end space-x-2">
                                            <form action="{{ route('admin.catalog.item.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet article du catalogue ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="bg-slate-800 hover:bg-rose-500/10 text-slate-400 hover:text-rose-400 p-1.5 rounded-lg border border-slate-700 hover:border-rose-500/20 cursor-pointer transition-colors" 
                                                        title="Supprimer">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tab 2: Targets (Categories Cibles) -->
        <div id="main-tab-content-targets" class="main-tab-content space-y-4 {{ $activeMainTab === 'targets' ? '' : 'hidden' }}">
            <div class="catalog-card rounded-2xl overflow-hidden shadow-xl">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-800 text-[10px] font-bold text-slate-400 uppercase tracking-wider bg-slate-800/20">
                            <th class="py-3.5 px-6 w-28 text-center">Ordre Caisse</th>
                            <th class="py-3.5 px-6">ID</th>
                            <th class="py-3.5 px-6">Nom de la catégorie cible</th>
                            <th class="py-3.5 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/50 text-xs text-slate-300">
                        @foreach($targets as $target)
                            <tr onclick="handleTargetRowClick(event, {{ $target->id }})" class="hover:bg-slate-800/40 transition-colors cursor-pointer group">
                                <td class="py-3 px-6 text-center">
                                    <div class="inline-flex items-center space-x-1.5">
                                        <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg text-xs font-black font-mono bg-indigo-500/15 text-indigo-300 border border-indigo-500/30">
                                            #{{ $target->sort_order }}
                                        </span>
                                        <div class="flex flex-col space-y-0.5">
                                            <form action="{{ route('admin.catalog.reorder') }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="type" value="target">
                                                <input type="hidden" name="id" value="{{ $target->id }}">
                                                <input type="hidden" name="direction" value="up">
                                                <button type="submit" class="text-slate-400 hover:text-indigo-400 leading-none cursor-pointer text-[10px] p-0.5" title="Monter d'un rang">▲</button>
                                            </form>
                                            <form action="{{ route('admin.catalog.reorder') }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="type" value="target">
                                                <input type="hidden" name="id" value="{{ $target->id }}">
                                                <input type="hidden" name="direction" value="down">
                                                <button type="submit" class="text-slate-400 hover:text-indigo-400 leading-none cursor-pointer text-[10px] p-0.5" title="Descendre d'un rang">▼</button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-6 font-mono text-slate-400">{{ $target->id }}</td>
                                <td class="py-3 px-6 font-bold text-slate-100 uppercase group-hover:text-indigo-300 transition-colors">{{ $target->name }}</td>
                                <td class="py-3 px-6 text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        <form action="{{ route('admin.catalog.target.destroy', $target->id) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ? Les articles associés resteront dans le catalogue sans catégorie.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="bg-slate-800 hover:bg-rose-500/10 text-slate-400 hover:text-rose-400 p-1.5 rounded-lg border border-slate-700 hover:border-rose-500/20 cursor-pointer transition-colors">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tab 3: Subcategories (Sous-catégories) -->
        <div id="main-tab-content-subcategories" class="main-tab-content space-y-4 {{ $activeMainTab === 'subcategories' ? '' : 'hidden' }}">
            <!-- Filter by Target pills -->
            <div class="flex items-center space-x-2 overflow-x-auto pb-2 border-b border-slate-800">
                <button onclick="filterSubcategoryTarget('all')" id="subcat-filter-all"
                        class="subcat-filter-tab px-3 py-1 rounded-lg text-xs font-semibold text-slate-300 hover:text-white bg-slate-800 border border-slate-700/50 transition-all cursor-pointer tab-btn-active">
                    Toutes les catégories
                </button>
                @foreach($targets as $target)
                    <button onclick="filterSubcategoryTarget('{{ $target->id }}')" id="subcat-filter-{{ $target->id }}"
                            class="subcat-filter-tab px-3 py-1 rounded-lg text-xs font-semibold text-slate-300 hover:text-white bg-slate-800 border border-slate-700/50 transition-all cursor-pointer">
                        {{ $target->name }}
                    </button>
                @endforeach
            </div>

            <div class="catalog-card rounded-2xl overflow-hidden shadow-xl">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-800 text-[10px] font-bold text-slate-400 uppercase tracking-wider bg-slate-800/20">
                            <th class="py-3.5 px-6 w-28 text-center">Ordre Caisse</th>
                            <th class="py-3.5 px-6">Nom de la sous-catégorie</th>
                            <th class="py-3.5 px-6">Catégorie parente</th>
                            <th class="py-3.5 px-6 text-center">Articles liés</th>
                            <th class="py-3.5 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/50 text-xs text-slate-300">
                        @forelse($subcategories as $sub)
                            <tr onclick="handleSubcategoryRowClick(event, {{ $sub->id }})" class="hover:bg-slate-800/40 transition-colors cursor-pointer group subcat-row" data-target-id="{{ $sub->garment_target_id }}">
                                <td class="py-3 px-6 text-center">
                                    <div class="inline-flex items-center space-x-1.5">
                                        <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg text-xs font-black font-mono bg-indigo-500/15 text-indigo-300 border border-indigo-500/30">
                                            #{{ $sub->sort_order }}
                                        </span>
                                        <div class="flex flex-col space-y-0.5">
                                            <form action="{{ route('admin.catalog.reorder') }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="type" value="subcategory">
                                                <input type="hidden" name="id" value="{{ $sub->id }}">
                                                <input type="hidden" name="direction" value="up">
                                                <button type="submit" class="text-slate-400 hover:text-indigo-400 leading-none cursor-pointer text-[10px] p-0.5" title="Monter d'un rang">▲</button>
                                            </form>
                                            <form action="{{ route('admin.catalog.reorder') }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="type" value="subcategory">
                                                <input type="hidden" name="id" value="{{ $sub->id }}">
                                                <input type="hidden" name="direction" value="down">
                                                <button type="submit" class="text-slate-400 hover:text-indigo-400 leading-none cursor-pointer text-[10px] p-0.5" title="Descendre d'un rang">▼</button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-6 font-bold text-slate-100 uppercase group-hover:text-indigo-300 transition-colors">
                                    {{ $sub->name }}
                                </td>
                                <td class="py-3 px-6">
                                    <span class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-slate-800 text-slate-300 border border-slate-700/60 uppercase">
                                        {{ $sub->garmentTarget ? $sub->garmentTarget->name : '-' }}
                                    </span>
                                </td>
                                <td class="py-3 px-6 text-center font-mono text-slate-400">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-800 border border-slate-700">
                                        {{ $sub->garment_items_count }} {{ $sub->garment_items_count > 1 ? 'articles' : 'article' }}
                                    </span>
                                </td>
                                <td class="py-3 px-6 text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        <form action="{{ route('admin.catalog.subcategory.destroy', $sub->id) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette sous-catégorie ? Les articles resteront dans le catalogue sans sous-catégorie.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="bg-slate-800 hover:bg-rose-500/10 text-slate-400 hover:text-rose-400 p-1.5 rounded-lg border border-slate-700 hover:border-rose-500/20 cursor-pointer transition-colors"
                                                    title="Supprimer">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-500 text-xs">
                                    Aucune sous-catégorie créée pour le moment. Cliquez sur "+ Nouvelle Sous-Catégorie" pour en ajouter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tab 4: Services -->
        <div id="main-tab-content-services" class="main-tab-content space-y-4 {{ $activeMainTab === 'services' ? '' : 'hidden' }}">
            <div class="catalog-card rounded-2xl overflow-hidden shadow-xl">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-800 text-[10px] font-bold text-slate-400 uppercase tracking-wider bg-slate-800/20">
                            <th class="py-3.5 px-6 w-28 text-center">Ordre Caisse</th>
                            <th class="py-3.5 px-6">ID</th>
                            <th class="py-3.5 px-6">Nom du Service</th>
                            <th class="py-3.5 px-6">Code Unique</th>
                            <th class="py-3.5 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/50 text-xs text-slate-300">
                        @foreach($services as $service)
                            <tr onclick="handleServiceRowClick(event, {{ $service->id }})" class="hover:bg-slate-800/40 transition-colors cursor-pointer group">
                                <td class="py-3 px-6 text-center">
                                    <div class="inline-flex items-center space-x-1.5">
                                        <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg text-xs font-black font-mono bg-indigo-500/15 text-indigo-300 border border-indigo-500/30">
                                            #{{ $service->sort_order }}
                                        </span>
                                        <div class="flex flex-col space-y-0.5">
                                            <form action="{{ route('admin.catalog.reorder') }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="type" value="service">
                                                <input type="hidden" name="id" value="{{ $service->id }}">
                                                <input type="hidden" name="direction" value="up">
                                                <button type="submit" class="text-slate-400 hover:text-indigo-400 leading-none cursor-pointer text-[10px] p-0.5" title="Monter d'un rang">▲</button>
                                            </form>
                                            <form action="{{ route('admin.catalog.reorder') }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="type" value="service">
                                                <input type="hidden" name="id" value="{{ $service->id }}">
                                                <input type="hidden" name="direction" value="down">
                                                <button type="submit" class="text-slate-400 hover:text-indigo-400 leading-none cursor-pointer text-[10px] p-0.5" title="Descendre d'un rang">▼</button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-6 font-mono text-slate-400">{{ $service->id }}</td>
                                <td class="py-3 px-6 font-bold text-slate-100 uppercase group-hover:text-indigo-300 transition-colors">{{ $service->name }}</td>
                                <td class="py-3 px-6 font-mono text-slate-400">{{ $service->code }}</td>
                                <td class="py-3 px-6 text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        <form action="{{ route('admin.catalog.service.destroy', $service->id) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce service ? Tous les tarifs associés dans la base de données seront effacés.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="bg-slate-800 hover:bg-rose-500/10 text-slate-400 hover:text-rose-400 p-1.5 rounded-lg border border-slate-700 hover:border-rose-500/20 cursor-pointer transition-colors">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODALS OVERLAYS ================= -->

<!-- 1. Catalog Modal (Add & Edit Item) -->
<div id="catalog-modal" class="hidden fixed inset-0 bg-slate-950/70 z-50 flex items-center justify-center p-4" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
    <div class="bg-slate-800 border border-slate-700 rounded-2xl w-full max-w-lg max-h-[85vh] flex flex-col shadow-2xl overflow-hidden transform scale-100 transition-all">
        <div class="px-6 py-4 bg-slate-800 border-b border-slate-700 flex justify-between items-center shrink-0">
            <h3 id="modal-title" class="text-base font-bold text-white font-display">Nouvel Article</h3>
            <button onclick="closeCatalogModal()" class="text-slate-400 hover:text-white cursor-pointer">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="catalog-form" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 overflow-y-auto flex-1">
            @csrf
            <div id="form-method-container"></div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Nom de l'article *</label>
                <input type="text" id="catalog-item-name" name="name" required placeholder="Ex: Chemise classique, Doudoune, ..." 
                       class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-sm text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Public Cible (Catégorie cible) *</label>
                <select id="catalog-item-target" name="garment_target_id" required onchange="onCatalogTargetChange()"
                        class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-sm text-slate-200 focus:outline-none focus:border-indigo-500">
                    <option value="">Sélectionner la cible...</option>
                    @foreach($targets as $target)
                        <option value="{{ $target->id }}">{{ $target->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Sous-Catégorie</label>
                <select id="catalog-item-subcategory" name="garment_subcategory_id" onchange="onCatalogSubcategoryChange()"
                        class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-sm text-slate-200 focus:outline-none focus:border-indigo-500">
                    <option value="">-- Aucune sous-catégorie --</option>
                    @foreach($subcategories as $sub)
                        <option value="{{ $sub->id }}" data-target-id="{{ $sub->garment_target_id }}">{{ $sub->name }} ({{ $sub->garmentTarget ? $sub->garmentTarget->name : '' }})</option>
                    @endforeach
                </select>
                <p class="text-[10px] text-slate-500 mt-1">Filtrée selon la catégorie choisie (Optionnel).</p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Nombre de pièces physiques (Nbr d'étiquettes cintres) *</label>
                <input type="number" id="catalog-item-pieces-count" name="pieces_count" min="1" step="1" value="1" placeholder="Ex: 1 (par défaut), 2 (costume 2 pcs), 3..." 
                       class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-sm text-indigo-300 font-mono font-bold focus:outline-none focus:border-indigo-500">
                <p class="text-[10px] text-slate-500 mt-1">Nombre d'étiquettes cintres imprimées automatiquement pour cet article (ex: 2 pour un costume 2 pièces, 3 pour un ensemble 3 pièces).</p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Image de l'article</label>
                <input type="file" id="catalog-item-image" name="image" accept="image/*"
                       class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-sm text-slate-200 focus:outline-none focus:border-indigo-500">
                <p class="text-[10px] text-slate-500 mt-1">Sélectionnez une image pour l'article (Optionnel).</p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Poids standard (en grammes)</label>
                <input type="number" id="catalog-item-weight" name="standard_weight" min="0" step="10" placeholder="Ex: 500 (pour 500g)" 
                       class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-sm text-amber-400 font-mono focus:outline-none focus:border-amber-500">
                <p class="text-[10px] text-slate-500 mt-1">Poids moyen utilisé pour le calcul automatique du service Au Kilo (Optionnel).</p>
            </div>

            <!-- Type Tapis / Métrage Checkbox -->
            <div class="p-3.5 bg-slate-900/80 rounded-xl border border-slate-700/80 hover:border-indigo-500/50 transition-colors">
                <label class="flex items-start space-x-3 cursor-pointer select-none">
                    <input type="checkbox" id="catalog-item-is-carpet" name="is_carpet" value="1"
                           class="mt-0.5 w-4 h-4 text-indigo-600 bg-slate-800 border-slate-600 rounded focus:ring-indigo-500 focus:ring-offset-slate-900 cursor-pointer">
                    <div class="flex-1">
                        <span class="text-xs font-bold text-slate-200 uppercase tracking-wide flex items-center space-x-1.5">
                            <span>📐 Article de type Tapis (Facturation au m²)</span>
                        </span>
                        <p class="text-[11px] text-slate-400 mt-1 leading-relaxed">
                            Cochez cette case pour traiter cet article comme un tapis : saisie des dimensions (Longueur × Largeur) et calcul du montant au m² à la caisse et à la livraison.
                        </p>
                    </div>
                </label>
            </div>

            <div class="pt-2">
                <h4 class="text-xs font-bold text-slate-300 uppercase tracking-wider border-b border-slate-700/60 pb-1.5 mb-3">Grille Tarifaire (DA)</h4>
                <div class="grid grid-cols-2 gap-4">
                    @foreach($services as $service)
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-400 uppercase mb-1">{{ $service->name }}</label>
                            <input type="number" id="catalog-price-{{ $service->id }}" name="prices[{{ $service->id }}]" min="0" placeholder="-" 
                                   class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-1.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500 font-mono">
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-4 flex justify-end space-x-3 border-t border-slate-700/50">
                <button type="button" onclick="closeCatalogModal()" class="px-4 py-2 text-xs font-bold text-slate-400 hover:text-white transition-colors cursor-pointer">Annuler</button>
                <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-500 rounded-lg transition-colors cursor-pointer">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<!-- 2. Target Modal (Add & Edit Category) -->
<div id="target-modal" class="hidden fixed inset-0 bg-slate-950/70 z-50 flex items-center justify-center p-4" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
    <div class="bg-slate-800 border border-slate-700 rounded-2xl w-full max-w-sm flex flex-col shadow-2xl overflow-hidden transform scale-100 transition-all">
        <div class="px-6 py-4 bg-slate-800 border-b border-slate-700 flex justify-between items-center">
            <h3 id="target-modal-title" class="text-base font-bold text-white font-display">Nouvelle Catégorie</h3>
            <button onclick="closeTargetModal()" class="text-slate-400 hover:text-white cursor-pointer">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="target-form" method="POST" class="p-6 space-y-4">
            @csrf
            <div id="target-form-method-container"></div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Nom de la catégorie *</label>
                <input type="text" id="target-name" name="name" required placeholder="Ex: Enfant, Rideaux, Tapis, ..." 
                       class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-sm text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Classement / Ordre en Caisse (Position)</label>
                <input type="number" id="target-sort-order" name="sort_order" min="1" step="1" placeholder="Ex: 1 (premier), 2, 3..." 
                       class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-sm text-amber-400 font-mono focus:outline-none focus:border-indigo-500">
                <p class="text-[10px] text-slate-400 mt-1">
                    🔄 Si une autre catégorie possède déjà cet ordre, leurs places seront <strong>automatiquement échangées (permutées)</strong>.
                </p>
            </div>

            <div class="pt-4 flex justify-end space-x-3 border-t border-slate-700/50">
                <button type="button" onclick="closeTargetModal()" class="px-4 py-2 text-xs font-bold text-slate-400 hover:text-white transition-colors cursor-pointer">Annuler</button>
                <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-500 rounded-lg transition-colors cursor-pointer">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<!-- 3. Service Modal (Add & Edit Service) -->
<div id="service-modal" class="hidden fixed inset-0 bg-slate-950/70 z-50 flex items-center justify-center p-4" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
    <div class="bg-slate-800 border border-slate-700 rounded-2xl w-full max-w-sm flex flex-col shadow-2xl overflow-hidden transform scale-100 transition-all">
        <div class="px-6 py-4 bg-slate-800 border-b border-slate-700 flex justify-between items-center">
            <h3 id="service-modal-title" class="text-base font-bold text-white font-display">Nouveau Service</h3>
            <button onclick="closeServiceModal()" class="text-slate-400 hover:text-white cursor-pointer">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="service-form" method="POST" class="p-6 space-y-4">
            @csrf
            <div id="service-form-method-container"></div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Nom du service *</label>
                <input type="text" id="service-name" name="name" required placeholder="Ex: Repassage rapide, Retouches, ..." 
                       class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-sm text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Code unique (sans espace) *</label>
                <input type="text" id="service-code" name="code" required placeholder="Ex: repassage_rapide, retouches" 
                       class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-sm text-slate-200 focus:outline-none focus:border-indigo-500 font-mono">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Classement / Ordre en Caisse (Position)</label>
                <input type="number" id="service-sort-order" name="sort_order" min="1" step="1" placeholder="Ex: 1 (premier), 2, 3..." 
                       class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-sm text-amber-400 font-mono focus:outline-none focus:border-indigo-500">
                <p class="text-[10px] text-slate-400 mt-1">
                    🔄 Si un autre service possède déjà cet ordre, leurs places seront <strong>automatiquement échangées (permutées)</strong>.
                </p>
            </div>

            <div class="pt-4 flex justify-end space-x-3 border-t border-slate-700/50">
                <button type="button" onclick="closeServiceModal()" class="px-4 py-2 text-xs font-bold text-slate-400 hover:text-white transition-colors cursor-pointer">Annuler</button>
                <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-500 rounded-lg transition-colors cursor-pointer">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<!-- 4. Subcategory Modal (Add & Edit Subcategory) -->
<div id="subcategory-modal" class="hidden fixed inset-0 bg-slate-950/70 z-50 flex items-center justify-center p-4" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
    <div class="bg-slate-800 border border-slate-700 rounded-2xl w-full max-w-md flex flex-col shadow-2xl overflow-hidden transform scale-100 transition-all">
        <div class="px-6 py-4 bg-slate-800 border-b border-slate-700 flex justify-between items-center">
            <h3 id="subcategory-modal-title" class="text-base font-bold text-white font-display">Nouvelle Sous-Catégorie</h3>
            <button onclick="closeSubcategoryModal()" class="text-slate-400 hover:text-white cursor-pointer">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="subcategory-form" method="POST" class="p-6 space-y-4">
            @csrf
            <div id="subcategory-form-method-container"></div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Catégorie Parente *</label>
                <select id="subcategory-target" name="garment_target_id" required
                        class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-sm text-slate-200 focus:outline-none focus:border-indigo-500">
                    <option value="">Sélectionner la catégorie...</option>
                    @foreach($targets as $target)
                        <option value="{{ $target->id }}">{{ $target->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Nom de la sous-catégorie *</label>
                <input type="text" id="subcategory-name" name="name" required placeholder="Ex: Pantalon, Chemise, Veste, Jupe..." 
                       class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-sm text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Classement / Ordre en Caisse (Position)</label>
                <input type="number" id="subcategory-sort-order" name="sort_order" min="1" step="1" placeholder="Ex: 1 (premier), 2, 3..." 
                       class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-sm text-amber-400 font-mono focus:outline-none focus:border-indigo-500">
                <p class="text-[10px] text-slate-400 mt-1">
                    🔄 Si une autre sous-catégorie de la même catégorie possède déjà cet ordre, leurs places seront <strong>automatiquement échangées (permutées)</strong>.
                </p>
            </div>

            <div class="pt-4 flex justify-end space-x-3 border-t border-slate-700/50">
                <button type="button" onclick="closeSubcategoryModal()" class="px-4 py-2 text-xs font-bold text-slate-400 hover:text-white transition-colors cursor-pointer">Annuler</button>
                <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-500 rounded-lg transition-colors cursor-pointer">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let activeFilter = 'all';

    // 1. Tab Navigation logic
    window.switchMainTab = function(tabId) {
        // Toggle tab button active state
        document.querySelectorAll('.main-tab-btn').forEach(btn => {
            btn.classList.remove('tab-btn-active');
        });
        const activeBtn = document.getElementById(`main-tab-btn-${tabId}`);
        if(activeBtn) activeBtn.classList.add('tab-btn-active');

        // Toggle main content sections
        document.querySelectorAll('.main-tab-content').forEach(section => {
            section.classList.add('hidden');
        });
        const activeSection = document.getElementById(`main-tab-content-${tabId}`);
        if(activeSection) activeSection.classList.remove('hidden');

        // Toggle visibility of add buttons in header
        document.querySelectorAll('.main-add-btn').forEach(btn => {
            btn.classList.add('hidden');
        });
        if (tabId === 'items') document.getElementById('btn-add-item').classList.remove('hidden');
        else if (tabId === 'targets') document.getElementById('btn-add-target').classList.remove('hidden');
        else if (tabId === 'subcategories') document.getElementById('btn-add-subcategory').classList.remove('hidden');
        else if (tabId === 'services') document.getElementById('btn-add-service').classList.remove('hidden');

        // Update URL query parameter
        const newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + '?tab=' + tabId;
        window.history.pushState({ path: newUrl }, '', newUrl);
    };

    // 2. Articles Multi-Criteria Filters (Name, Category, Subcategory, Service)
    window.filterTarget = function(targetId) {
        const targetSelect = document.getElementById('catalog-filter-target');
        if (targetSelect) {
            targetSelect.value = targetId;
        }
        onFilterTargetSelectChange();
    };

    window.onFilterTargetSelectChange = function() {
        const targetVal = document.getElementById('catalog-filter-target').value;
        const subcatSelect = document.getElementById('catalog-filter-subcategory');
        
        // Synchronize pills active style
        document.querySelectorAll('.target-tab').forEach(btn => {
            btn.classList.remove('tab-btn-active');
        });
        const activeTab = document.getElementById(`target-tab-${targetVal}`);
        if (activeTab) activeTab.classList.add('tab-btn-active');

        // Filter subcategories dropdown based on selected target
        if (subcatSelect) {
            Array.from(subcatSelect.options).forEach(opt => {
                if (opt.value === 'all') {
                    opt.hidden = false;
                } else {
                    const subTargetId = opt.getAttribute('data-target-id');
                    if (targetVal === 'all' || subTargetId === targetVal) {
                        opt.hidden = false;
                    } else {
                        opt.hidden = true;
                    }
                }
            });
            const selectedOpt = subcatSelect.options[subcatSelect.selectedIndex];
            if (selectedOpt && selectedOpt.hidden) {
                subcatSelect.value = 'all';
            }
        }

        applyCatalogFilters();
    };

    window.applyCatalogFilters = function() {
        const searchInput = document.getElementById('catalog-filter-name');
        const targetSelect = document.getElementById('catalog-filter-target');
        const subcatSelect = document.getElementById('catalog-filter-subcategory');
        const serviceSelect = document.getElementById('catalog-filter-service');

        const searchVal = searchInput ? searchInput.value.trim().toLowerCase() : '';
        const targetVal = targetSelect ? targetSelect.value : 'all';
        const subcatVal = subcatSelect ? subcatSelect.value : 'all';
        const serviceVal = serviceSelect ? serviceSelect.value : 'all';

        let visibleCount = 0;
        const rows = document.querySelectorAll('.catalog-row');

        rows.forEach(row => {
            const name = (row.getAttribute('data-name') || '').toLowerCase();
            const targetId = row.getAttribute('data-target-id') || '';
            const subcatId = row.getAttribute('data-subcategory-id') || '';
            const serviceIds = (row.getAttribute('data-services') || '').split(',');

            let match = true;

            // Search by name
            if (searchVal && !name.includes(searchVal)) {
                match = false;
            }

            // Filter by target / category
            if (match && targetVal !== 'all' && targetId !== targetVal) {
                match = false;
            }

            // Filter by subcategory
            if (match && subcatVal !== 'all' && subcatId !== subcatVal) {
                match = false;
            }

            // Filter by service
            if (match && serviceVal !== 'all' && !serviceIds.includes(serviceVal)) {
                match = false;
            }

            if (match) {
                row.classList.remove('hidden');
                visibleCount++;
            } else {
                row.classList.add('hidden');
            }
        });

        const counter = document.getElementById('catalog-filter-counter');
        if (counter) {
            counter.textContent = `Affichage de ${visibleCount} sur ${rows.length} articles`;
        }
    };

    window.resetCatalogFilters = function() {
        if (document.getElementById('catalog-filter-name')) document.getElementById('catalog-filter-name').value = '';
        if (document.getElementById('catalog-filter-target')) document.getElementById('catalog-filter-target').value = 'all';
        if (document.getElementById('catalog-filter-subcategory')) document.getElementById('catalog-filter-subcategory').value = 'all';
        if (document.getElementById('catalog-filter-service')) document.getElementById('catalog-filter-service').value = 'all';
        onFilterTargetSelectChange();
    };

    // 3. Subcategories Filter by Target
    window.filterSubcategoryTarget = function(targetId) {
        document.querySelectorAll('.subcat-filter-tab').forEach(btn => {
            btn.classList.remove('tab-btn-active');
        });
        const activeTab = document.getElementById(`subcat-filter-${targetId}`);
        if(activeTab) activeTab.classList.add('tab-btn-active');

        document.querySelectorAll('.subcat-row').forEach(row => {
            const rowTargetId = row.getAttribute('data-target-id');
            if (targetId === 'all' || rowTargetId === targetId) {
                row.classList.remove('hidden');
            } else {
                row.classList.add('hidden');
            }
        });
    };

    // Subcategory Dynamic Filter in Item Modal
    window.onCatalogTargetChange = function(selectedSubcategoryId = null) {
        const targetSelect = document.getElementById('catalog-item-target');
        const subcatSelect = document.getElementById('catalog-item-subcategory');
        if (!targetSelect || !subcatSelect) return;
        const targetId = targetSelect.value;

        Array.from(subcatSelect.options).forEach((opt, idx) => {
            if (idx === 0) {
                opt.hidden = false;
                return;
            }
            const optTargetId = opt.getAttribute('data-target-id');
            if (!targetId || optTargetId === targetId) {
                opt.hidden = false;
            } else {
                opt.hidden = true;
            }
        });

        if (selectedSubcategoryId) {
            subcatSelect.value = selectedSubcategoryId;
        } else {
            const currentOption = subcatSelect.options[subcatSelect.selectedIndex];
            if (currentOption && currentOption.hidden) {
                subcatSelect.value = "";
            }
        }
    };

    window.onCatalogSubcategoryChange = function() {
        const targetSelect = document.getElementById('catalog-item-target');
        const subcatSelect = document.getElementById('catalog-item-subcategory');
        if (!targetSelect || !subcatSelect) return;
        const selectedOpt = subcatSelect.options[subcatSelect.selectedIndex];
        if (selectedOpt && selectedOpt.value) {
            const parentTargetId = selectedOpt.getAttribute('data-target-id');
            if (parentTargetId) {
                targetSelect.value = parentTargetId;
            }
        }
    };

    // ================= ARTICLES MODAL =================
    window.openAddCatalogModal = function() {
        document.getElementById('modal-title').textContent = "Nouvel Article";
        document.getElementById('catalog-form').action = "{{ route('admin.catalog.item.store', [], false) }}";
        document.getElementById('form-method-container').innerHTML = ""; 
        
        document.getElementById('catalog-item-name').value = "";
        document.getElementById('catalog-item-target').value = "";
        document.getElementById('catalog-item-subcategory').value = "";
        onCatalogTargetChange();
        document.getElementById('catalog-item-pieces-count').value = 1;
        document.getElementById('catalog-item-weight').value = "";
        document.getElementById('catalog-item-image').value = "";
        document.getElementById('catalog-item-is-carpet').checked = false;
        
        @foreach($services as $service)
            document.getElementById('catalog-price-{{ $service->id }}').value = "";
        @endforeach

        document.getElementById('catalog-modal').classList.remove('hidden');
    };

    window.openEditCatalogModal = function(item, prices) {
        document.getElementById('modal-title').textContent = "Modifier l'Article";
        document.getElementById('catalog-form').action = `/admin/catalog/item/${item.id}`;
        document.getElementById('form-method-container').innerHTML = `@method('PUT')`;

        document.getElementById('catalog-item-name').value = item.name;
        document.getElementById('catalog-item-target').value = item.garment_target_id || "";
        onCatalogTargetChange(item.garment_subcategory_id || "");
        document.getElementById('catalog-item-pieces-count').value = item.pieces_count ? parseInt(item.pieces_count) : 1;
        document.getElementById('catalog-item-weight').value = item.standard_weight ? parseFloat(item.standard_weight) : "";
        document.getElementById('catalog-item-image').value = "";

        const itemName = (item.name || '').toLowerCase();
        const isExcluded = itemName.includes('lit') || itemName.includes('bain') || itemName.includes('prier') || itemName.includes('prière') || itemName.includes('decent') || itemName.includes('descend') || (item.unit_type === 'piece' && !item.is_carpet);
        const isCarpet = !isExcluded && Boolean(item.is_carpet || item.unit_type === 'm2' || (item.name && (item.name.toLowerCase().includes('tapis') || item.name.toLowerCase().includes('m²'))));
        document.getElementById('catalog-item-is-carpet').checked = isCarpet;

        @foreach($services as $service)
            document.getElementById('catalog-price-{{ $service->id }}').value = prices['{{ $service->id }}'] || "";
        @endforeach

        document.getElementById('catalog-modal').classList.remove('hidden');
    };

    window.closeCatalogModal = function() {
        document.getElementById('catalog-modal').classList.add('hidden');
    };

    // ================= CATEGORIES (TARGETS) MODAL =================
    window.openAddTargetModal = function() {
        document.getElementById('target-modal-title').textContent = "Nouvelle Catégorie";
        document.getElementById('target-form').action = "{{ route('admin.catalog.target.store', [], false) }}";
        document.getElementById('target-form-method-container').innerHTML = "";
        document.getElementById('target-name').value = "";
        document.getElementById('target-sort-order').value = "";
        document.getElementById('target-modal').classList.remove('hidden');
    };

    window.openEditTargetModal = function(target) {
        document.getElementById('target-modal-title').textContent = "Modifier la Catégorie";
        document.getElementById('target-form').action = `/admin/catalog/target/${target.id}`;
        document.getElementById('target-form-method-container').innerHTML = `@method('PUT')`;
        document.getElementById('target-name').value = target.name;
        document.getElementById('target-sort-order').value = target.sort_order !== null ? target.sort_order : "";
        document.getElementById('target-modal').classList.remove('hidden');
    };

    window.closeTargetModal = function() {
        document.getElementById('target-modal').classList.add('hidden');
    };

    // ================= SUBCATEGORIES MODAL =================
    window.openAddSubcategoryModal = function() {
        document.getElementById('subcategory-modal-title').textContent = "Nouvelle Sous-Catégorie";
        document.getElementById('subcategory-form').action = "{{ route('admin.catalog.subcategory.store', [], false) }}";
        document.getElementById('subcategory-form-method-container').innerHTML = "";
        document.getElementById('subcategory-name').value = "";
        document.getElementById('subcategory-target').value = "";
        document.getElementById('subcategory-sort-order').value = "";
        document.getElementById('subcategory-modal').classList.remove('hidden');
    };

    window.openEditSubcategoryModal = function(sub) {
        document.getElementById('subcategory-modal-title').textContent = "Modifier la Sous-Catégorie";
        document.getElementById('subcategory-form').action = `/admin/catalog/subcategory/${sub.id}`;
        document.getElementById('subcategory-form-method-container').innerHTML = `@method('PUT')`;
        document.getElementById('subcategory-name').value = sub.name;
        document.getElementById('subcategory-target').value = sub.garment_target_id || "";
        document.getElementById('subcategory-sort-order').value = sub.sort_order !== null ? sub.sort_order : "";
        document.getElementById('subcategory-modal').classList.remove('hidden');
    };

    window.closeSubcategoryModal = function() {
        document.getElementById('subcategory-modal').classList.add('hidden');
    };

    // ================= SERVICES MODAL =================
    window.openAddServiceModal = function() {
        document.getElementById('service-modal-title').textContent = "Nouveau Service";
        document.getElementById('service-form').action = "{{ route('admin.catalog.service.store', [], false) }}";
        document.getElementById('service-form-method-container').innerHTML = "";
        document.getElementById('service-name').value = "";
        document.getElementById('service-code').value = "";
        document.getElementById('service-sort-order').value = "";
        document.getElementById('service-modal').classList.remove('hidden');
    };

    window.openEditServiceModal = function(service) {
        document.getElementById('service-modal-title').textContent = "Modifier le Service";
        document.getElementById('service-form').action = `/admin/catalog/service/${service.id}`;
        document.getElementById('service-form-method-container').innerHTML = `@method('PUT')`;
        document.getElementById('service-name').value = service.name;
        document.getElementById('service-code').value = service.code;
        document.getElementById('service-sort-order').value = service.sort_order !== null ? service.sort_order : "";
        document.getElementById('service-modal').classList.remove('hidden');
    };

    window.closeServiceModal = function() {
        document.getElementById('service-modal').classList.add('hidden');
    };

    // ================= TOUCH-SCREEN ROW CLICK REDIRECTION =================
    const targetsMap = @json($targets->keyBy('id'));
    const subcategoriesMap = @json($subcategories->keyBy('id'));
    const servicesMap = @json($services->keyBy('id'));
    @php
        $compactItemsMap = [];
        $itemPricesMap = [];
        foreach ($items as $it) {
            $compactItemsMap[$it->id] = [
                'id' => $it->id,
                'name' => $it->name,
                'garment_target_id' => $it->garment_target_id,
                'garment_subcategory_id' => $it->garment_subcategory_id,
                'pieces_count' => $it->pieces_count,
                'standard_weight' => $it->standard_weight,
                'unit_type' => $it->unit_type,
                'is_carpet' => (bool) $it->is_carpet,
            ];
            $pricesByService = [];
            foreach ($it->servicePrices as $sp) {
                $pricesByService[(string) $sp->service_id] = floatval($sp->price);
            }
            $itemPricesMap[$it->id] = $pricesByService;
        }
    @endphp
    const itemsMap = @json($compactItemsMap);
    const itemPricesMap = @json($itemPricesMap);

    window.handleItemRowClick = function(event, itemId) {
        if (event.target.closest('button, a, input, select, form')) {
            return;
        }
        const item = itemsMap[itemId];
        const prices = itemPricesMap[itemId] || {};
        if (item) {
            openEditCatalogModal(item, prices);
        }
    };

    window.handleTargetRowClick = function(event, targetId) {
        if (event.target.closest('button, a, input, select, form')) {
            return;
        }
        const target = targetsMap[targetId];
        if (target) {
            openEditTargetModal(target);
        }
    };

    window.handleSubcategoryRowClick = function(event, subId) {
        if (event.target.closest('button, a, input, select, form')) {
            return;
        }
        const sub = subcategoriesMap[subId];
        if (sub) {
            openEditSubcategoryModal(sub);
        }
    };

    window.handleServiceRowClick = function(event, serviceId) {
        if (event.target.closest('button, a, input, select, form')) {
            return;
        }
        const service = servicesMap[serviceId];
        if (service) {
            openEditServiceModal(service);
        }
    };
</script>
@endsection
