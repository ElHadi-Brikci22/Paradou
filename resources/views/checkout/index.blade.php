@extends('layouts.app')

@section('title', 'Caisse Tactile')

@section('styles')
<style>
    /* Styling for active tabs & pills */
    .service-tab-active {
        background-color: rgb(79, 70, 229) !important; /* Indigo 600 */
        color: white !important;
        box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.25) !important;
    }
    .target-pill-active {
        background-color: rgb(51, 65, 85) !important; /* Slate 700 */
        color: white !important;
        font-weight: 700 !important;
    }
    .subcat-pill-active {
        background-color: rgb(79, 70, 229) !important; /* Indigo 600 */
        color: white !important;
        font-weight: 700 !important;
        box-shadow: 0 2px 4px -1px rgba(99, 102, 241, 0.2) !important;
    }
    /* Grid adjustments for catalog */
    .catalog-grid {
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
    }

    /* Options Modal - Screen-fitting Landscape Width & Internal Scroll */
    #options-modal-box {
        width: 95vw !important;
        max-width: 1220px !important;
        height: 86vh !important;
        max-height: 86vh !important;
    }
    .options-grid {
        display: grid !important;
        grid-template-columns: repeat(auto-fill, minmax(128px, 1fr)) !important;
        gap: 12px !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;
        padding-right: 6px !important;
        scrollbar-width: thin;
        scrollbar-color: rgba(99, 102, 241, 0.6) rgba(15, 23, 42, 0.5);
    }
    .options-grid::-webkit-scrollbar {
        width: 8px !important;
        display: block !important;
    }
    .options-grid::-webkit-scrollbar-track {
        background: rgba(15, 23, 42, 0.6);
        border-radius: 6px;
    }
    .options-grid::-webkit-scrollbar-thumb {
        background: rgba(99, 102, 241, 0.6);
        border-radius: 6px;
    }
    .options-grid::-webkit-scrollbar-thumb:hover {
        background: rgba(99, 102, 241, 0.9);
    }
    .option-card-item {
        height: 122px !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: space-between !important;
    }
    .option-card-img-box {
        width: 100% !important;
        height: 80px !important;
        background: transparent !important;
        border: none !important;
        padding: 0 !important;
    }
    .option-card-img-box img {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        border-radius: 8px !important;
    }
    #modal-colors-container .option-card-img-box img {
        object-fit: contain !important;
    }

    /* Cart panel & scrollable items container */
    #checkout-cart-panel {
        will-change: width;
        height: 100% !important;
        max-height: 100% !important;
    }
    #cart-expanded-content {
        height: 100% !important;
        max-height: 100% !important;
    }
    #cart-items-container {
        overflow-y: auto !important;
        overflow-x: hidden !important;
        min-height: 0 !important;
        flex: 1 1 0% !important;
        scrollbar-width: thin;
        scrollbar-color: rgba(99, 102, 241, 0.5) rgba(15, 23, 42, 0.4);
        scroll-behavior: smooth;
    }
    #cart-items-container::-webkit-scrollbar {
        width: 6px !important;
        display: block !important;
    }
    #cart-items-container::-webkit-scrollbar-track {
        background: rgba(15, 23, 42, 0.4);
        border-radius: 4px;
    }
    #cart-items-container::-webkit-scrollbar-thumb {
        background: rgba(99, 102, 241, 0.5);
        border-radius: 4px;
    }
    #cart-items-container::-webkit-scrollbar-thumb:hover {
        background: rgba(99, 102, 241, 0.85);
    }
    .theme-light #cart-items-container {
        scrollbar-color: rgba(99, 102, 241, 0.5) #e2e8f0;
    }
    .theme-light #cart-items-container::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 4px;
    }
    .theme-light #cart-items-container::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
    .theme-light #cart-items-container::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
    #cart-collapsed-rail {
        user-select: none;
    }
    .theme-light #checkout-cart-panel {
        background-color: #ffffff !important;
        border-color: #e2e8f0 !important;
    }
    .theme-light #cart-collapsed-rail {
        background-color: #f8fafc !important;
        border-color: #e2e8f0 !important;
    }
    .theme-light #cart-collapsed-rail:hover {
        background-color: #f1f5f9 !important;
    }
    .theme-light #cart-collapsed-rail .bg-slate-900\/90 {
        background-color: #ffffff !important;
        border-color: #cbd5e1 !important;
    }
    .theme-light #cart-collapsed-rail span.text-slate-400 {
        color: #64748b !important;
    }

    @keyframes cartBadgePulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.4); filter: drop-shadow(0 0 10px rgba(99, 102, 241, 0.9)); }
        100% { transform: scale(1); }
    }
    .cart-badge-pulse {
        animation: cartBadgePulse 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    /* Hide scrollbars completely while preserving scrollability */
    .no-scrollbar::-webkit-scrollbar {
        display: none !important;
    }
    .no-scrollbar {
        -ms-overflow-style: none !important;  /* IE and Edge */
        scrollbar-width: none !important;  /* Firefox */
    }

    /* Tactile Keypad (Pavé Numérique) */
    .cpay-key {
        height: 48px;
        background-color: #1e293b;
        border: 1px solid #334155;
        border-radius: 0.75rem;
        font-size: 1.3rem;
        font-weight: 800;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        color: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        user-select: none;
        transition: all 0.1s ease;
        box-shadow: 0 2px 4px rgba(0,0,0,0.15);
    }
    .cpay-key:hover {
        background-color: #334155;
        border-color: #475569;
        color: #ffffff;
    }
    .cpay-key:active {
        transform: scale(0.94);
        background-color: #4f46e5;
        color: #ffffff;
    }
    .cpay-key-action {
        height: 48px;
        border-radius: 0.75rem;
        font-size: 1.15rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        user-select: none;
        transition: all 0.1s ease;
        box-shadow: 0 2px 4px rgba(0,0,0,0.15);
    }
    .cpay-key-action:active {
        transform: scale(0.94);
    }
</style>
@endsection

@section('content')
<!-- Left Panel: Catalog (2/3 width on large screens) -->
<div class="flex-1 flex flex-col min-w-0 border-r border-slate-700/50 bg-slate-900">
    <!-- Services & Context Bar (Row 1: Services on Left, Client & Pricing on Right) -->
    <div class="bg-slate-800/30 px-4 py-2 border-b border-slate-700/40 shrink-0 flex items-center justify-between gap-3 overflow-x-auto no-scrollbar">
        <!-- Services Tabs (Left side) -->
        <div class="flex items-center gap-2 shrink-0">
            @foreach($services as $service)
                <button onclick="selectService({{ $service->id }})" 
                        id="service-tab-{{ $service->id }}" 
                        class="service-tab shrink-0 px-4 py-1.5 rounded-lg font-display font-bold text-sm tracking-wide transition-all duration-150 bg-slate-800/80 text-slate-300 hover:bg-slate-700 hover:text-white cursor-pointer">
                    {{ $service->name }}
                </button>
            @endforeach
        </div>

        <!-- Client & Pricing Context Bar (Right side) -->
        <div class="flex items-center space-x-2.5 shrink-0 ml-auto pl-4">
            <!-- Client Selector Button -->
            <div class="flex items-center space-x-1.5">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Client :</span>
                <button onclick="openClientSelectionModal()" 
                        class="bg-slate-800 hover:bg-slate-700/90 border border-slate-700/60 hover:border-slate-600 px-3 py-1 rounded-lg text-xs font-bold text-slate-200 flex items-center space-x-2 cursor-pointer transition-colors shadow-xs">
                    <svg class="h-3.5 w-3.5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span id="selected-client-name-display" class="font-bold">Client Passage</span>
                    <span id="selected-client-discount-badge" class="text-[10px] bg-indigo-500/10 text-indigo-400 font-bold px-1.5 py-0.5 rounded">Remise: 0%</span>
                </button>
                <button onclick="clearSelectedClient()" id="client-clear-btn-display" class="hidden text-slate-500 hover:text-rose-400 transition-colors p-1" title="Réinitialiser au client de passage">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Pricing Mode Switcher (Visible uniquement pour l'administrateur) -->
            @if(auth()->user()->role === 'admin')
            <div class="flex items-center space-x-1.5">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Tarif :</span>
                <div class="flex bg-slate-950/70 p-0.5 rounded-lg border border-slate-800">
                    <button onclick="setPricingMode('detail')" id="pricing-mode-detail" 
                            class="px-2.5 py-1 rounded-md text-xs font-black uppercase transition-all cursor-pointer bg-indigo-600 text-white shadow-xs">
                        Détail
                    </button>
                    <button onclick="setPricingMode('wholesale')" id="pricing-mode-wholesale" 
                            class="px-2.5 py-1 rounded-md text-xs font-black uppercase text-slate-400 hover:text-white transition-all cursor-pointer">
                        Gros
                    </button>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Categories Bar (Row 2: Target Publics on Left, Cart Toggle on Right - In Yellow Box Area) -->
    <div id="targets-bar" class="bg-slate-900/50 px-4 py-1.5 border-b border-slate-800/80 shrink-0 flex items-center justify-between gap-3 overflow-x-auto no-scrollbar">
        <div id="targets-pills-list" class="flex items-center gap-1.5 shrink-0 overflow-x-auto no-scrollbar">
            @foreach($targets as $target)
                <button onclick="selectTarget({{ $target->id }})" 
                        id="target-pill-{{ $target->id }}" 
                        class="target-pill shrink-0 px-3 py-1 rounded-lg text-sm font-semibold transition-all duration-150 text-slate-400 hover:text-white hover:bg-slate-800/70 cursor-pointer">
                    {{ $target->name }}
                </button>
            @endforeach
        </div>

        <!-- Cart Toggle Button in Categories Bar (Right side - In Yellow Box Area) -->
        <div id="targets-cart-slot" class="shrink-0 ml-auto">
            <button onclick="toggleCartPanel()" id="cart-toggle-header-btn" 
                    class="bg-slate-800 hover:bg-slate-700/90 border border-slate-700/60 hover:border-slate-600 px-3 py-1 rounded-lg text-xs font-bold text-slate-200 flex items-center space-x-2 cursor-pointer transition-all shadow-xs active:scale-95" 
                    title="Afficher le panier (F4)">
                <span class="text-sm">🛒</span>
                <span id="cart-toggle-header-label">Panier</span>
                <span id="cart-toggle-header-badge" class="text-[10px] bg-indigo-500/20 text-indigo-300 font-bold px-1.5 py-0.5 rounded-full font-mono">0</span>
                <span id="cart-toggle-header-arrow" class="text-slate-400 text-xs">◀</span>
            </button>
        </div>
    </div>

    <!-- Subcategories Bar (Row 3: Positioned cleanly UNDER Categories, full width row) -->
    <div id="subcategories-container" class="hidden bg-slate-900/70 px-4 py-1.5 border-b border-slate-800/80 shrink-0 flex items-center justify-between gap-2 overflow-x-auto no-scrollbar">
        <div id="subcategories-bar" class="flex items-center gap-1.5 shrink-0 overflow-x-auto no-scrollbar">
            <!-- Rendered dynamically by renderSubcategoryPills() -->
        </div>
        <div id="subcategories-cart-slot" class="shrink-0 ml-auto"></div>
    </div>

    <!-- Items Grid (Scrollable central container - maximized space for articles) -->
    <div class="flex-1 overflow-y-auto p-3 sm:p-4">
        <div id="catalog-grid" class="grid catalog-grid gap-3">
            <!-- Dynamically populated by JS based on service and target selection -->
        </div>
        <div id="catalog-empty" class="hidden flex flex-col items-center justify-center h-full text-slate-500 py-12">
            <svg class="h-16 w-16 mb-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            <p class="font-display font-medium text-lg">Aucun article dans cette catégorie</p>
            <p class="text-sm">Veuillez choisir un autre filtre de service ou de public.</p>
        </div>
    </div>
</div>

<!-- Right Panel: Checkout / Cart (Dynamic: Expanded w-96 or Collapsed w-14) -->
<div id="checkout-cart-panel" class="w-14 shrink-0 bg-slate-800/40 backdrop-blur-md flex flex-col h-full max-h-full min-h-0 overflow-hidden border-l border-slate-700/50 transition-all duration-300 ease-in-out relative">

    <!-- 1. Collapsed Side Rail (Visible when cart is reduced on the side) -->
    <div id="cart-collapsed-rail" class="flex flex-col items-center justify-between h-full py-4 px-1.5 select-none hover:bg-slate-800/60 transition-colors cursor-pointer w-full group" onclick="toggleCartPanel(event)" title="Cliquer pour afficher le panier (F4)">
        <!-- Rail Top: Expand button -->
        <div class="flex flex-col items-center space-y-1.5 w-full">
            <button type="button" onclick="toggleCartPanel(event)" 
                    class="w-10 h-10 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white flex items-center justify-center shadow-lg shadow-indigo-600/30 transition-all group-hover:scale-105 active:scale-95 cursor-pointer"
                    title="Agrandir le panier">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <span class="text-[9px] font-bold text-slate-400 group-hover:text-indigo-400 transition-colors uppercase tracking-wider">Ouvrir</span>
        </div>

        <!-- Rail Center: Icon & Badge -->
        <div class="flex flex-col items-center justify-center relative py-4">
            <div class="relative p-2 rounded-2xl bg-slate-800/80 border border-slate-700/60 group-hover:border-indigo-500/50 group-hover:bg-slate-800 transition-all shadow-md">
                <span class="text-2xl filter drop-shadow">🛒</span>
                <span id="cart-rail-badge" class="absolute -top-1.5 -right-1.5 bg-indigo-500 text-white text-[10px] font-black font-mono px-1.5 py-0.2 rounded-full shadow-md min-w-[18px] text-center border border-slate-900">
                    0
                </span>
            </div>
        </div>

        <!-- Rail Bottom: Net Total Badge & Direct Pay Button -->
        <div class="flex flex-col items-center space-y-2 w-full">
            <div class="bg-slate-900/90 border border-slate-700/80 group-hover:border-indigo-500/40 rounded-xl py-1.5 px-1 w-full text-center shadow-inner transition-colors">
                <span class="text-[8px] font-bold text-slate-400 block uppercase leading-none mb-0.5">Total</span>
                <span id="cart-rail-net-total" class="text-[10px] font-mono font-black text-indigo-400 block leading-tight truncate">0 DA</span>
            </div>
            <button type="button" onclick="openPaymentFromRail(event)" 
                    id="cart-rail-pay-btn"
                    class="w-10 h-10 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white flex items-center justify-center shadow-md shadow-emerald-600/25 transition-all hover:scale-105 active:scale-95 cursor-pointer"
                    title="Accéder directement au règlement">
                <span class="text-xs font-bold font-mono">➜</span>
            </button>
        </div>
    </div>

    <!-- 2. Expanded Cart Content (Normal Full Cart) -->
    <div id="cart-expanded-content" class="hidden flex flex-col h-full max-h-full min-h-0 w-full overflow-hidden">

        <!-- Sticky Kilo Weight Banner (Visible when kilo items are in cart) -->
        <div id="cart-kilo-summary-bar" class="hidden shrink-0 bg-slate-800/90 border-b border-amber-500/20 px-4 py-2.5 flex items-center justify-between shadow-sm">
            <div class="flex items-center space-x-2">
                <span class="text-base">⚖️</span>
                <div>
                    <span class="text-[9px] uppercase font-black text-amber-400 tracking-wider block">Poids Total Commande</span>
                    <span id="cart-kilo-total-weight-text" class="text-xs font-mono font-bold text-white">0.00 kg (0 g)</span>
                </div>
            </div>
            <span id="cart-kilo-items-count" class="text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 px-2 py-0.5 rounded-full">0 pcs</span>
        </div>

        <!-- Cart Header with Article Count & Reduce Button -->
        <div class="px-4 py-2.5 bg-slate-800/60 border-b border-slate-700/50 flex items-center justify-between shrink-0">
            <div class="flex items-center space-x-2">
                <h3 id="cart-header-title" class="text-xs font-bold text-slate-300 uppercase tracking-wider font-display">Panier</h3>
                <span id="cart-total-articles-count" class="text-[11px] font-mono font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 px-2 py-0.5 rounded-full">0 article</span>
            </div>
            <button type="button" onclick="toggleCartPanel()" 
                    class="px-2.5 py-1 bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white rounded-lg border border-slate-700 hover:border-slate-600 text-xs font-semibold flex items-center space-x-1.5 transition-colors cursor-pointer shadow-sm active:scale-95"
                    title="Réduire le panier sur le côté (F4)">
                <span class="text-[11px]">Réduire le panier</span>
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>

        <!-- Middle Cart Items Sub-header (With Dedicated Reduce / Expand Button) -->
        <div id="cart-items-section-header" class="px-4 py-1.5 bg-slate-850/90 border-b border-slate-700/60 flex items-center justify-between shrink-0 select-none">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider flex items-center space-x-1.5">
                <span>📦 Liste des Articles</span>
                <span id="cart-middle-count-badge" class="text-[9px] bg-indigo-500/20 text-indigo-300 px-1.5 py-0.2 rounded-full font-mono font-bold border border-indigo-500/30">0</span>
            </span>
            <button type="button" onclick="toggleCartItemsMiddleSection()" id="btn-toggle-middle-section"
                    class="text-[10px] font-bold text-indigo-300 hover:text-white bg-slate-800 hover:bg-slate-700 px-2 py-0.5 rounded-md border border-slate-700 transition-all cursor-pointer flex items-center space-x-1 shadow-xs active:scale-95"
                    title="Réduire ou déplier la liste des articles au milieu">
                <span id="middle-section-toggle-label">Réduire la liste</span>
                <span id="middle-section-toggle-icon" class="text-[9px]">▲</span>
            </button>
        </div>

    <!-- Cart items list (Scrollable middle container) -->
    <div class="flex-1 min-h-0 max-h-full overflow-y-auto p-4 space-y-3 transition-all duration-300" id="cart-items-container">
        <!-- Rendered dynamically by JS -->
        <div id="cart-empty" class="flex flex-col items-center justify-center h-full text-slate-500 py-12">
            <svg class="h-12 w-12 mb-3 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
            <p class="text-sm font-medium">Le panier est vide</p>
            <p class="text-xs opacity-60">Touchez des articles à gauche</p>
        </div>
    </div>

    <!-- Interactive Details Toggle Bar (Middle section separator) -->
    <button type="button" onclick="togglePaymentDetailsView()" id="full-width-details-toggle-bar"
            class="w-full shrink-0 bg-slate-850 hover:bg-slate-800 border-t border-b border-slate-700/60 py-2 px-4 text-center text-xs font-bold text-indigo-300 hover:text-white transition-all cursor-pointer flex items-center justify-between select-none shadow-xs">
        <span class="flex items-center space-x-1.5">
            <span>⚙️</span>
            <span id="details-bar-toggle-title" class="uppercase text-[10px] tracking-wider font-bold">Détails du ticket & Options</span>
        </span>
        <span id="details-bar-toggle-arrow" class="text-[10px] font-mono font-bold text-indigo-300 bg-indigo-500/15 border border-indigo-500/30 px-2 py-0.5 rounded shadow-xs">▲ Déplier les détails</span>
    </button>

    <!-- Cart totals & submit panel (Shrink-0) -->
    <div class="bg-slate-900 p-4 shrink-0 transition-all duration-300">
        
        <!-- 1. Collapsed View (Review Cart Mode) -->
        <div id="billing-collapsed-view" class="space-y-2 py-1">
            <div id="cart-kilo-weight-badge-collapsed" class="hidden flex items-center justify-between bg-amber-500/10 border border-amber-500/20 px-3 py-1.5 rounded-lg text-amber-400">
                <span class="text-[10px] font-bold uppercase tracking-wider flex items-center space-x-1">
                    <span>⚖️ Poids Total Au Kilo</span>
                </span>
                <span id="total-weight-collapsed" class="text-xs font-mono font-black">0.00 kg</span>
            </div>

            <!-- Ticket N° & Delivery Date Summary Row (Visible directly in collapsed view!) -->
            <div class="flex items-center justify-between gap-2 pb-1.5 border-b border-slate-800/80">
                <div class="flex items-center space-x-2">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Ticket N° :</span>
                    <span id="collapsed-ticket-number-badge" class="text-xs font-mono font-bold text-amber-300 bg-amber-500/15 border border-amber-500/30 px-2 py-0.5 rounded shadow-xs">
                        @if(isset($editingOrder) && $editingOrder)
                            {{ $editingOrder->ticket_number }}
                        @else
                            {{ $nextTicketNumber }}
                        @endif
                    </span>
                </div>
                <div class="flex items-center space-x-1.5 text-[10px] text-slate-400">
                    <span>Livraison :</span>
                    <span id="collapsed-delivery-date-badge" class="font-mono text-slate-200 font-bold bg-slate-800 px-1.5 py-0.5 rounded border border-slate-700/60">
                        Date
                    </span>
                </div>
            </div>

            <div class="flex items-center justify-between gap-3 pt-1">
                <div class="flex-1">
                    <span class="text-[9px] text-slate-500 font-bold uppercase tracking-wider block">Net à Payer</span>
                    <span id="total-net-collapsed" class="text-lg font-black text-indigo-400 font-mono">0 DA</span>
                </div>
                <div class="flex items-center space-x-2">
                    <button type="button" onclick="openPaymentView()" 
                            class="py-2.5 px-3 bg-slate-800 hover:bg-slate-700 text-indigo-300 hover:text-white rounded-xl text-xs font-bold border border-slate-700 hover:border-indigo-500/40 transition-all cursor-pointer shadow-sm flex items-center space-x-1" 
                            title="Ouvrir / Afficher les détails du ticket (remise, date, N° ticket, express...)">
                        <span>⚙️ Détails</span>
                        <span class="text-[10px] text-indigo-400">▲</span>
                    </button>
                    <button type="button" onclick="startCheckoutValidationFlow()" 
                            class="bg-indigo-600 hover:bg-indigo-500 text-white font-display font-bold py-2.5 px-4 rounded-xl shadow-lg shadow-indigo-600/25 active:translate-y-0.5 transition-all flex items-center justify-center space-x-1.5 cursor-pointer text-xs">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>Valider la Commande ➜</span>
                    </button>
                </div>
            </div>
        </div>

        </div>
    </div>
    </div>
</div>

<!-- ================= MODALS OVERLAYS ================= -->

@include('checkout.partials.order-details-modal')
    </div>
    </div>
</div>

<!-- ================= MODALS OVERLAYS ================= -->

@include('checkout.partials.options-modal')

@include('checkout.partials.new-client-modal')

@include('checkout.partials.client-select-modal')

@include('checkout.partials.payment-modal')
@endsection

@section('scripts')
<script>
    // Global catalog state injected from PHP
    const allItems = @json($items);
    const allServices = @json($services);
    const allTargets = @json($targets);
    const allSubcategories = @json($subcategories);
    const servicesById = new Map(allServices.map(s => [Number(s.id), s]));
    const subcategoriesById = new Map(allSubcategories.map(s => [Number(s.id), s]));
    const editingOrder = @json($editingOrder ?? null);
    const IS_ADMIN = {{ auth()->user()->role === 'admin' ? 'true' : 'false' }};
    
    window.checkIfItemIsCarpet = function(itemOrGarment) {
        if (!itemOrGarment) return false;
        const name = (itemOrGarment.name || (itemOrGarment.garment_item && itemOrGarment.garment_item.name) || '').toLowerCase();
        // Exceptions explicites : Descente de lit, Tapis de bain, Tapis de prière sont des articles normaux
        if (name.includes('lit') || name.includes('bain') || name.includes('prier') || name.includes('prière') || name.includes('decent') || name.includes('descend')) {
            return false;
        }
        if (itemOrGarment.unit_type === 'piece' && !itemOrGarment.is_carpet) {
            return false;
        }
        if (itemOrGarment.garment_item && itemOrGarment.garment_item.unit_type === 'piece' && !itemOrGarment.garment_item.is_carpet) {
            return false;
        }
        return Boolean(
            itemOrGarment.is_carpet || 
            itemOrGarment.unit_type === 'm2' || 
            (itemOrGarment.garment_item && (itemOrGarment.garment_item.is_carpet || itemOrGarment.garment_item.unit_type === 'm2')) ||
            name.includes('tapis') || 
            name.includes('m²') ||
            (itemOrGarment.area !== null && itemOrGarment.area !== undefined && itemOrGarment.area !== '')
        );
    };
    
    // Default client object
    const defaultClient = {
        id: {{ $guestClient->id }},
        code: '{{ $guestClient->code }}',
        name: '{{ $guestClient->name }}',
        discount_percent: {{ $guestClient->discount_percent }},
        credit: {{ $guestClient->credit }}
    };

    // App state
    let selectedServiceId = {{ $services->first() ? $services->first()->id : 1 }};
    let selectedTargetId = {{ $targets->first() ? $targets->first()->id : 1 }};
    let lastNonBlanchisserieTargetId = {{ $targets->first() ? $targets->first()->id : 1 }};
    let selectedSubcategoryId = null;
    let selectedClient = { ...defaultClient };
    let cart = [];
    let pricingMode = 'detail';
    let nextDetailTicketNumber = @json($nextTicketNumber ?? '000001');
    let nextWholesaleTicketNumber = @json($nextWholesaleTicketNumber ?? 'GR-0001');

    window.setPricingMode = function(mode) {
        if (!IS_ADMIN && mode !== 'detail') return;
        if (pricingMode === mode) return;
        pricingMode = mode;

        // Toggle UI buttons classes if present
        const btnDetail = document.getElementById('pricing-mode-detail');
        const btnWholesale = document.getElementById('pricing-mode-wholesale');

        if (btnDetail && btnWholesale) {
            if (mode === 'detail') {
                btnDetail.className = "px-2.5 py-1 rounded-md text-xs font-black uppercase transition-all cursor-pointer bg-indigo-600 text-white shadow-xs";
                btnWholesale.className = "px-2.5 py-1 rounded-md text-xs font-black uppercase text-slate-400 hover:text-white transition-all cursor-pointer";
            } else {
                btnDetail.className = "px-2.5 py-1 rounded-md text-xs font-black uppercase text-slate-400 hover:text-white transition-all cursor-pointer";
                btnWholesale.className = "px-2.5 py-1 rounded-md text-xs font-black uppercase transition-all cursor-pointer bg-amber-600 text-white shadow-xs";
            }
        }

        // Switch active ticket number to the corresponding counter (Retail vs Wholesale GR-)
        if (!editingOrder) {
            const targetTicket = mode === 'wholesale' ? nextWholesaleTicketNumber : nextDetailTicketNumber;
            const tInput = document.getElementById('ticket-number-input');
            if (tInput) {
                tInput.value = targetTicket;
            }
            updateCollapsedTicketBadge(targetTicket);
        }

        // Re-render the catalog items grid with the new prices
        renderCatalog();

        // Update all item prices in the cart
        cart.forEach(cartItem => {
            const itemObj = allItems.find(i => i.id === cartItem.id);
            const itemService = allServices.find(s => s.id === cartItem.service_id);
            const isItemKilo = itemService && (itemService.code === 'au_kilo' || itemService.name.toLowerCase().includes('kilo') || cartItem.service_id === 4);

            if (isItemKilo && itemService && itemService.price !== null && itemService.price !== undefined && itemService.price !== '') {
                if (mode === 'wholesale' && itemService.wholesale_price !== null && itemService.wholesale_price !== undefined && itemService.wholesale_price !== '') {
                    cartItem.unit_price = parseFloat(itemService.wholesale_price);
                } else {
                    cartItem.unit_price = parseFloat(itemService.price);
                }
            } else if (itemObj) {
                const prices = itemObj.service_prices || itemObj.servicePrices || [];
                const priceObj = prices.find(sp => sp.service_id === cartItem.service_id);
                if (priceObj) {
                    let price = 0;
                    if (mode === 'wholesale' && priceObj.wholesale_price !== null && priceObj.wholesale_price !== undefined && priceObj.wholesale_price !== '') {
                        price = parseFloat(priceObj.wholesale_price);
                    } else {
                        price = parseFloat(priceObj.price);
                    }
                    cartItem.unit_price = price;
                }
            }
        });

        // Re-render cart and update totals
        renderCart();
        updateCartCalculations();
    };
    
    // Auxiliary State for modal options
    let currentOptionsIndex = null;
    let isAddingNewItem = false;
    let pendingItem = null;
    let pendingPrice = 0;
    let currentOptionsStep = 1;
    let currentOptions = {
        colors: [],
        patterns: [],
        defects: [],
        stains: [],
        notes: ''
    };

    // Document Init
    document.addEventListener("DOMContentLoaded", () => {
        // Set default delivery date to today + 2 days
        const defaultDate = new Date();
        defaultDate.setDate(defaultDate.getDate() + 2);
        const yyyy = defaultDate.getFullYear();
        const mm = String(defaultDate.getMonth() + 1).padStart(2, '0');
        const dd = String(defaultDate.getDate()).padStart(2, '0');
        document.getElementById('delivery-date-input').value = `${yyyy}-${mm}-${dd}`;
        updateCollapsedDateBadge(`${yyyy}-${mm}-${dd}`);

        // Initialize display
        selectService({{ $services->first() ? $services->first()->id : 1 }});
        selectTarget({{ $targets->first() ? $targets->first()->id : 1 }});
        
        // Load editing order if present
        if (editingOrder) {
            if (editingOrder.is_wholesale || (editingOrder.ticket_number && String(editingOrder.ticket_number).toUpperCase().startsWith('GR-'))) {
                setPricingMode('wholesale');
            }
            // Populate client
            selectedClient = { ...editingOrder.client };
            
            // Populate discount
            document.getElementById('discount-type-select').value = editingOrder.discount_type || 'percent';
            document.getElementById('discount-percent-input').value = editingOrder.discount_type === 'percent' ? parseFloat(editingOrder.discount_percent) : parseFloat(editingOrder.discount_amount);
            
            // Populate paid amount
            document.getElementById('paid-amount-input').value = parseFloat(editingOrder.paid_amount);
            
            // Populate express mode
            document.getElementById('express-toggle-input').checked = !!editingOrder.is_express;
            
            // Populate delivery date
            if (editingOrder.target_delivery_date) {
                const dateParts = editingOrder.target_delivery_date.substring(0, 10);
                document.getElementById('delivery-date-input').value = dateParts;
            }
            
            // Populate ticket number & remarks
            document.getElementById('ticket-number-input').value = editingOrder.ticket_number;
            updateCollapsedTicketBadge(editingOrder.ticket_number);
            document.getElementById('remarks-input').value = editingOrder.remarks || '';
            
            // Populate cart
            cart = editingOrder.order_items.map(item => {
                const stdW = item.garment_item && item.garment_item.standard_weight ? parseFloat(item.garment_item.standard_weight) : 1000;
                const itmWeight = item.weight !== null && item.weight !== undefined ? parseFloat(item.weight) : parseFloat(item.quantity);
                const isCarpet = checkIfItemIsCarpet(item.garment_item || item);
                const piecesPerItem = item.garment_item && item.garment_item.pieces_count ? parseInt(item.garment_item.pieces_count) : 1;
                return {
                    id: item.garment_item_id,
                    name: item.garment_item ? item.garment_item.name : 'Article',
                    service_id: item.service_id,
                    service_name: item.service ? item.service.name : 'Service',
                    is_carpet: isCarpet,
                    is_measured: !!item.is_measured,
                    length: item.length,
                    width: item.width,
                    area: item.area,
                    standard_weight: stdW,
                    pieces_count: piecesPerItem,
                    pieces: item.pieces ? parseInt(item.pieces) : Math.round(piecesPerItem * parseFloat(item.quantity)),
                    weight: itmWeight,
                    quantity: parseFloat(item.quantity),
                    unit_price: parseFloat(item.unit_price) / (editingOrder.is_express ? 2 : 1), // standard unit price
                    total_price: parseFloat(item.total_price),
                    colors: item.colors || [],
                    defects: item.defects || [],
                    stains: item.stains || [],
                    notes: item.notes || ''
                };
            });
            
            // Change title in cart header to show we are editing
            const cartHeader = document.querySelector('#cart-items-container').parentElement.querySelector('h3') || document.createElement('h3');
            cartHeader.innerHTML = `<span class="text-amber-500 font-bold">Modification Ticket N° ${editingOrder.ticket_number}</span>`;
        }

        renderSelectedClient();
        renderCart();
        updateCartCalculations();
        setCartCollapsedState(isCartCollapsed);
    });

    // ================= CATALOG MANAGEMENT =================

    function isBlanchisserieService(id) {
        const s = allServices.find(srv => srv.id === id);
        if (!s) return false;
        const code = (s.code || '').toLowerCase();
        const name = (s.name || '').toLowerCase();
        return code === 'blanchisserie' || name.includes('blanchisserie') || id === 2;
    }

    function getLingeDeMaisonTargetId() {
        const target = allTargets.find(t => {
            const name = (t.name || '').toLowerCase();
            return name.includes('linge de maison') || name.includes('maison');
        });
        return target ? target.id : 5;
    }

    window.selectService = function(id) {
        const wasBlanchisserie = isBlanchisserieService(selectedServiceId);
        selectedServiceId = id;
        const nowBlanchisserie = isBlanchisserieService(id);
        
        // Update active tab styles
        document.querySelectorAll('.service-tab').forEach(btn => {
            btn.classList.remove('service-tab-active');
        });
        const activeBtn = document.getElementById(`service-tab-${id}`);
        if(activeBtn) activeBtn.classList.add('service-tab-active');

        // Reset subcategory on service change
        selectedSubcategoryId = null;

        if (nowBlanchisserie) {
            // En Blanchisserie : forcer automatiquement la cible "Linge de maison"
            selectedTargetId = getLingeDeMaisonTargetId();
        } else if (wasBlanchisserie) {
            // Restaurer la cible précédente hors-blanchisserie
            selectedTargetId = lastNonBlanchisserieTargetId;
        }

        // Highlight target pills & auto-select valid target for this service
        updateTargetPillsStyles();

        // Render subcategory pills
        renderSubcategoryPills();

        // Render catalog grid
        renderCatalog();
    };

    window.selectTarget = function(id) {
        selectedTargetId = id;
        if (!isBlanchisserieService(selectedServiceId)) {
            lastNonBlanchisserieTargetId = id;
        }
        selectedSubcategoryId = null;
        updateTargetPillsStyles();
        renderSubcategoryPills();
        renderCatalog();
    };

    function getItemTargetId(item) {
        if (item.garment_subcategory_id) {
            const sub = allSubcategories.find(s => s.id === item.garment_subcategory_id);
            if (sub && sub.garment_target_id) {
                return sub.garment_target_id;
            }
        }
        return item.garment_target_id;
    }

    window.updateTargetPillsStyles = function() {
        const isBlanchisserie = isBlanchisserieService(selectedServiceId);
        const targetsBar = document.getElementById('targets-bar');
        const cartBtn = document.getElementById('cart-toggle-header-btn');
        const subCartSlot = document.getElementById('subcategories-cart-slot');
        const targetCartSlot = document.getElementById('targets-cart-slot');

        if (isBlanchisserie) {
            // Dans le service Blanchisserie: masquer complètement la barre des catégories
            if (targetsBar) {
                targetsBar.classList.add('hidden');
            }
            // Déplacer le bouton Panier dans la barre des sous-catégories
            if (cartBtn && subCartSlot && !subCartSlot.contains(cartBtn)) {
                subCartSlot.appendChild(cartBtn);
            }
            return;
        }

        // Pour les autres services : afficher la barre des catégories
        if (targetsBar) {
            targetsBar.classList.remove('hidden');
        }
        // Replacer le bouton Panier dans la barre des catégories
        if (cartBtn && targetCartSlot && !targetCartSlot.contains(cartBtn)) {
            targetCartSlot.appendChild(cartBtn);
        }

        document.querySelectorAll('.target-pill').forEach(btn => {
            btn.classList.remove('target-pill-active', 'bg-slate-800', 'text-white');
            btn.style.display = '';
        });

        const activePill = document.getElementById(`target-pill-${selectedTargetId}`);
        if(activePill) activePill.classList.add('target-pill-active', 'bg-slate-800', 'text-white');
    };

    window.renderSubcategoryPills = function() {
        const subContainer = document.getElementById('subcategories-container');
        const subBar = document.getElementById('subcategories-bar');
        if (!subBar) return;

        const isBlanchisserie = isBlanchisserieService(selectedServiceId);
        const targetIdForSubs = isBlanchisserie ? getLingeDeMaisonTargetId() : selectedTargetId;

        // Filter subcategories for targetIdForSubs and sort by sort_order ASC, then name
        const targetSubs = allSubcategories
            .filter(sub => {
                if (parseInt(sub.garment_target_id) !== parseInt(targetIdForSubs)) return false;
                return allItems.some(item => {
                    const itemTargetId = getItemTargetId(item);
                    return parseInt(itemTargetId) === parseInt(targetIdForSubs) && parseInt(item.garment_subcategory_id) === parseInt(sub.id);
                });
            })
            .sort((a, b) => (parseInt(a.sort_order || 0) - parseInt(b.sort_order || 0)) || a.name.localeCompare(b.name));

        if (targetSubs.length === 0) {
            if (subContainer) subContainer.classList.add('hidden');
            subBar.innerHTML = '';
            return;
        }

        if (subContainer) subContainer.classList.remove('hidden');
        subBar.innerHTML = '';

        // "Tous" pill
        const isAllActive = selectedSubcategoryId === null;
        const allBtn = document.createElement('button');
        allBtn.type = 'button';
        allBtn.className = `subcat-pill shrink-0 px-3 py-1 rounded-lg text-sm font-semibold transition-all duration-150 cursor-pointer ${isAllActive ? 'subcat-pill-active bg-indigo-600 text-white shadow-xs' : 'text-slate-400 hover:text-white hover:bg-slate-800/80'}`;
        allBtn.innerHTML = `<span>Tous</span>`;
        allBtn.onclick = () => selectSubcategory(null);
        subBar.appendChild(allBtn);

        // Subcategory pills
        targetSubs.forEach(sub => {
            const isActive = selectedSubcategoryId === sub.id;
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = `subcat-pill shrink-0 px-3 py-1 rounded-lg text-sm font-semibold transition-all duration-150 cursor-pointer ${isActive ? 'subcat-pill-active bg-indigo-600 text-white shadow-xs' : 'text-slate-400 hover:text-white hover:bg-slate-800/80'}`;
            btn.innerHTML = `<span>${sub.name}</span>`;
            btn.onclick = () => selectSubcategory(sub.id);
            subBar.appendChild(btn);
        });
    };

    window.selectSubcategory = function(subcatId) {
        selectedSubcategoryId = subcatId;
        renderSubcategoryPills();
        renderCatalog();
    };

    function renderCatalog() {
        const grid = document.getElementById('catalog-grid');
        const empty = document.getElementById('catalog-empty');
        if (!grid || !empty) return;

        const currentService = servicesById.get(Number(selectedServiceId));
        const isKiloService = currentService && (currentService.code === 'au_kilo' || currentService.name.toLowerCase().includes('kilo') || selectedServiceId === 4);

        const isBlanchisserie = isBlanchisserieService(selectedServiceId);
        const effectiveTargetId = isBlanchisserie ? getLingeDeMaisonTargetId() : selectedTargetId;

        // Filter items by target and subcategory
        const filtered = allItems.filter(item => {
            const itemTargetId = getItemTargetId(item);
            if (parseInt(itemTargetId) !== parseInt(effectiveTargetId)) return false;
            if (selectedSubcategoryId !== null && parseInt(item.garment_subcategory_id) !== parseInt(selectedSubcategoryId)) {
                return false;
            }
            return true;
        });

        if (filtered.length === 0) {
            grid.replaceChildren();
            grid.classList.add('hidden');
            empty.classList.remove('hidden');
            return;
        }

        grid.classList.remove('hidden');
        empty.classList.add('hidden');

        const fragment = document.createDocumentFragment();
        const isWholesale = pricingMode === 'wholesale';

        filtered.forEach(item => {
            const prices = item.service_prices || item.servicePrices || [];
            const priceObj = prices.find(sp => sp.service_id === selectedServiceId) || (prices.length > 0 ? prices[0] : null);
            let price = 0;

            if (isKiloService && currentService && currentService.price !== null && currentService.price !== undefined && currentService.price !== '') {
                if (isWholesale && currentService.wholesale_price !== null && currentService.wholesale_price !== undefined && currentService.wholesale_price !== '') {
                    price = parseFloat(currentService.wholesale_price);
                } else {
                    price = parseFloat(currentService.price);
                }
            } else if (priceObj) {
                if (isWholesale && priceObj.wholesale_price !== null && priceObj.wholesale_price !== undefined && priceObj.wholesale_price !== '') {
                    price = parseFloat(priceObj.wholesale_price);
                } else {
                    price = parseFloat(priceObj.price);
                }
            }

            const isCarpet = checkIfItemIsCarpet(item);

            const card = document.createElement('button');
            card.onclick = isKiloService ? () => selectKiloItem(item, price) : () => openOptionsModal(item, price);
            card.className = "group relative bg-slate-800 hover:bg-slate-750 active:scale-95 border border-slate-700/70 hover:border-indigo-500/50 p-2.5 rounded-2xl text-left flex flex-col justify-between transition-all duration-150 shadow-md cursor-pointer overflow-hidden";

            const imgContainer = document.createElement('div');
            imgContainer.className = "w-full h-24 bg-white rounded-xl flex items-center justify-center p-1.5 overflow-hidden shadow-xs border border-slate-200/20 group-hover:scale-[1.02] transition-transform";

            if (item.image_path) {
                const imageSrc = encodeURI(item.image_path.startsWith('/') ? item.image_path : '/' + item.image_path);
                const img = document.createElement('img');
                img.src = imageSrc;
                img.alt = item.name;
                img.className = "w-full h-full object-contain filter drop-shadow-xs";
                img.loading = "lazy";
                img.decoding = "async";
                img.onerror = function() {
                    this.parentElement.innerHTML = '<span class="text-3xl filter drop-shadow-sm">👕</span>';
                };
                imgContainer.appendChild(img);
            } else {
                imgContainer.innerHTML = '<span class="text-3xl filter drop-shadow-sm">👕</span>';
            }
            card.appendChild(imgContainer);

            const infoContainer = document.createElement('div');
            infoContainer.className = "mt-2 w-full flex flex-col flex-1 justify-between";

            const title = document.createElement('h3');
            title.className = "text-xs font-bold text-slate-100 group-hover:text-indigo-300 leading-snug line-clamp-2 uppercase font-display";
            title.textContent = item.name;
            infoContainer.appendChild(title);

            if (isKiloService) {
                const stdG = item.standard_weight ? parseFloat(item.standard_weight) : null;
                const weightBadge = document.createElement('div');
                weightBadge.className = "mt-1 flex flex-col gap-0.5";
                if (stdG) {
                    const estItemPrice = Math.round((stdG / 1000) * price);
                    weightBadge.innerHTML = `
                        <span class="text-[9px] font-bold text-amber-300 bg-amber-500/20 border border-amber-500/30 px-1.5 py-0.5 rounded-full inline-flex items-center space-x-1">
                            <span>⚖️</span><span>${stdG >= 1000 ? (stdG/1000).toFixed(2) + ' kg' : stdG + 'g'}</span>
                        </span>
                        ${price > 0 ? `<span class="text-[9px] text-slate-400 font-mono">≈ ${estItemPrice} DA</span>` : ''}
                    `;
                } else {
                    weightBadge.innerHTML = `<span class="text-[9px] font-bold text-slate-400 bg-slate-700/50 border border-slate-600/50 px-1.5 py-0.5 rounded-full inline-flex items-center space-x-1"><span>⚖️</span><span>Au Kilo</span></span>`;
                }
                infoContainer.appendChild(weightBadge);
            } else if (isCarpet) {
                const carpetBadge = document.createElement('div');
                carpetBadge.className = "mt-1 flex flex-col gap-0.5";
                carpetBadge.innerHTML = `
                    <span class="text-[9px] font-bold text-amber-300 bg-amber-500/20 border border-amber-500/30 px-1.5 py-0.5 rounded-full inline-flex items-center space-x-1">
                        <span>📏</span><span>Métrage atelier</span>
                    </span>
                `;
                infoContainer.appendChild(carpetBadge);
            }

            const priceBadge = document.createElement('div');
            priceBadge.className = "mt-2 pt-1 border-t border-slate-700/50 flex items-center justify-between";
            
            const priceLabel = document.createElement('span');
            priceLabel.className = "text-[9px] font-bold text-slate-400 uppercase";
            priceLabel.textContent = "Tarif";
            priceBadge.appendChild(priceLabel);

            const priceText = document.createElement('span');
            priceText.className = "text-xs font-black font-display text-indigo-400";
            if (isKiloService) {
                priceText.textContent = `${price.toFixed(0)} DA/kg`;
            } else if (isCarpet) {
                priceText.textContent = `${price.toFixed(0)} DA/m²`;
            } else {
                priceText.textContent = `${price.toFixed(0)} DA`;
            }

            priceBadge.appendChild(priceText);
            infoContainer.appendChild(priceBadge);
            card.appendChild(infoContainer);

            fragment.appendChild(card);
        });

        grid.replaceChildren(fragment);
    }

    // ================= CARPET SERVICE QUICK SELECT =================

    window.selectCarpetItem = function(item, price) {
        openOptionsModal(item, price);
    };

    // ================= KILO SERVICE QUICK SELECT =================

    window.selectKiloItem = function(item, price) {
        const currentService = allServices.find(s => s.id === selectedServiceId);
        const sName = currentService ? currentService.name : 'Au Kilo';

        const effectivePrice = (price && price > 0) ? price : (currentService ? (pricingMode === 'wholesale' && currentService.wholesale_price ? parseFloat(currentService.wholesale_price) : (parseFloat(currentService.price) || 0)) : 0);

        const stdWeightG = item.standard_weight ? parseFloat(item.standard_weight) : 500;
        const stdWeightKg = stdWeightG / 1000;

        const existingIndex = cart.findIndex(ci => ci.id === item.id && ci.service_id === selectedServiceId);

        if (existingIndex !== -1) {
            const currentPieces = cart[existingIndex].pieces || 1;
            cart[existingIndex].pieces = currentPieces + 1;
            const currentWeight = (cart[existingIndex].weight !== undefined && cart[existingIndex].weight !== null) ? cart[existingIndex].weight : cart[existingIndex].quantity;
            const newWeight = parseFloat((currentWeight + stdWeightKg).toFixed(3));
            cart[existingIndex].weight = newWeight;
            cart[existingIndex].quantity = newWeight;
            cart[existingIndex].unit_price = effectivePrice;
        } else {
            cart.push({
                id: item.id,
                name: item.name,
                service_id: selectedServiceId,
                service_name: sName,
                standard_weight: stdWeightG,
                pieces: 1,
                weight: stdWeightKg,
                quantity: stdWeightKg,
                unit_price: effectivePrice,
                colors: [],
                defects: [],
                stains: [],
                notes: ''
            });
        }

        renderCart();
        updateCartCalculations();
        scrollCartToBottom();
    };

    // ================= CART LOGIC =================

    function scrollCartToBottom() {
        const container = document.getElementById('cart-items-container');
        if (container) {
            setTimeout(() => {
                container.scrollTo({
                    top: container.scrollHeight,
                    behavior: 'smooth'
                });
            }, 60);
        }
    }

    function addToCart(item, price) {
        const currentService = allServices.find(s => s.id === selectedServiceId);
        const sName = currentService ? currentService.name : 'Service';
        const piecesPerItem = parseInt(item.pieces_count) || 1;

        cart.push({
            id: item.id,
            name: item.name,
            service_id: selectedServiceId,
            service_name: sName,
            pieces_count: piecesPerItem,
            pieces: piecesPerItem,
            quantity: 1,
            unit_price: price,
            colors: [],
            defects: [],
            stains: [],
            notes: ''
        });

        renderCart();
        updateCartCalculations();
        closePaymentView();
        scrollCartToBottom();
    }

    function renderCart() {
        const container = document.getElementById('cart-items-container');
        const empty = document.getElementById('cart-empty');
        
        // Remove existing items (except empty notice)
        document.querySelectorAll('.cart-item-row').forEach(el => el.remove());

        if (cart.length === 0) {
            empty.classList.remove('hidden');
            return;
        }

        empty.classList.add('hidden');

        cart.forEach((item, index) => {
            const row = document.createElement('div');
            row.className = "cart-item-row bg-slate-900/60 border border-slate-700/40 rounded-xl p-3 flex flex-col space-y-2 hover:border-slate-600 transition-colors";

            // Top line: Name + Service + Delete button
            const topLine = document.createElement('div');
            topLine.className = "flex items-start justify-between";

            const isKiloService = item.service_id === 4 || (item.service_name && item.service_name.toLowerCase().includes('kilo'));

            const info = document.createElement('div');
            const nameText = document.createElement('h4');
            nameText.className = "text-xs font-bold text-slate-100 uppercase";
            nameText.textContent = item.name;
            
            const serviceText = document.createElement('span');
            serviceText.className = "text-[9px] font-bold text-indigo-400 bg-indigo-500/10 px-1 py-0.5 rounded uppercase tracking-wider";
            serviceText.textContent = item.service_name;
            
            info.appendChild(nameText);
            info.appendChild(serviceText);

            if (isKiloService && item.standard_weight) {
                const stdTag = document.createElement('span');
                stdTag.className = "text-[9px] font-bold text-amber-400 bg-amber-400/10 border border-amber-400/20 px-1 py-0.5 rounded uppercase tracking-wider ml-1";
                stdTag.textContent = `${item.standard_weight}g/pc`;
                info.appendChild(stdTag);
            } else if (item.is_carpet) {
                const carpetTag = document.createElement('span');
                carpetTag.className = "text-[9px] font-bold text-amber-300 bg-amber-500/10 border border-amber-500/20 px-1.5 py-0.5 rounded uppercase tracking-wider ml-1";
                carpetTag.textContent = item.is_measured ? `${item.area} m²` : "Métrage atelier";
                info.appendChild(carpetTag);
            } else if (item.pieces_count && item.pieces_count > 1) {
                const pieceTag = document.createElement('span');
                pieceTag.className = "text-[9px] font-bold text-sky-400 bg-sky-500/10 border border-sky-500/20 px-1.5 py-0.5 rounded uppercase tracking-wider ml-1";
                pieceTag.textContent = `${item.pieces_count} pièces (${item.pieces || (item.pieces_count * item.quantity)} pcs)`;
                info.appendChild(pieceTag);
            }

            // Visible options summary directly in the cart item line!
            const optBadges = [];
            if (item.colors && item.colors.length > 0) optBadges.push(`<span class="text-indigo-400 font-semibold">🎨 ${item.colors.join(', ')}</span>`);
            if (item.defects && item.defects.length > 0) optBadges.push(`<span class="text-rose-400 font-semibold">⚠️ ${item.defects.join(', ')}</span>`);
            if (item.stains && item.stains.length > 0) optBadges.push(`<span class="text-amber-400 font-semibold">🫧 ${item.stains.join(', ')}</span>`);
            if (item.notes) optBadges.push(`<span class="text-slate-300">📝 ${item.notes}</span>`);
            if (optBadges.length > 0) {
                const optContainer = document.createElement('div');
                optContainer.className = "text-[10px] space-x-1 mt-0.5 leading-tight flex flex-wrap gap-y-0.5";
                optContainer.innerHTML = optBadges.join('<span class="text-slate-600 font-normal"> | </span>');
                info.appendChild(optContainer);
            }

            const deleteBtn = document.createElement('button');
            deleteBtn.onclick = () => removeFromCart(index);
            deleteBtn.className = "text-slate-500 hover:text-rose-400 transition-colors p-0.5";
            deleteBtn.innerHTML = `
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            `;

            topLine.appendChild(info);
            topLine.appendChild(deleteBtn);
            row.appendChild(topLine);

            // Bottom line: Qty controller, Price & Options gear
            const bottomLine = document.createElement('div');
            bottomLine.className = "flex items-center justify-between pt-1 border-t border-slate-800/60";

            const qtyCtrl = document.createElement('div');
            qtyCtrl.className = "flex items-center space-x-1.5";

            if (isKiloService) {
                // Controller for Kilo Service:
                // 1) Pieces counter (- / X pcs / +)
                const piecesBox = document.createElement('div');
                piecesBox.className = "flex items-center bg-slate-800 rounded-md border border-slate-700/50";

                const minusBtn = document.createElement('button');
                minusBtn.className = "px-2 py-1 text-slate-400 hover:text-white font-bold text-xs cursor-pointer";
                minusBtn.textContent = '-';
                minusBtn.onclick = () => {
                    const stdKg = (item.standard_weight ? parseFloat(item.standard_weight) : 1000) / 1000;
                    const currentPieces = item.pieces || 1;
                    if (currentPieces <= 1) {
                        removeFromCart(index);
                    } else {
                        item.pieces = currentPieces - 1;
                        item.weight = parseFloat(Math.max(0.01, ((item.weight || item.quantity) - stdKg)).toFixed(3));
                        item.quantity = item.weight;
                        renderCart();
                        updateCartCalculations();
                    }
                };

                const piecesText = document.createElement('span');
                piecesText.className = "px-1.5 text-[11px] font-bold text-slate-200 select-none whitespace-nowrap";
                piecesText.textContent = `${item.pieces || 1} pcs`;

                const plusBtn = document.createElement('button');
                plusBtn.className = "px-2 py-1 text-slate-400 hover:text-white font-bold text-xs cursor-pointer";
                plusBtn.textContent = '+';
                plusBtn.onclick = () => {
                    const stdKg = (item.standard_weight ? parseFloat(item.standard_weight) : 1000) / 1000;
                    item.pieces = (item.pieces || 1) + 1;
                    item.weight = parseFloat(((item.weight || item.quantity) + stdKg).toFixed(3));
                    item.quantity = item.weight;
                    renderCart();
                    updateCartCalculations();
                };

                piecesBox.appendChild(minusBtn);
                piecesBox.appendChild(piecesText);
                piecesBox.appendChild(plusBtn);

                // 2) Direct Weight Input (kg)
                const weightBox = document.createElement('div');
                weightBox.className = "flex items-center bg-slate-800 rounded-md border border-slate-700/50 px-1.5 py-0.5";

                const weightInput = document.createElement('input');
                weightInput.type = "number";
                weightInput.min = "0.01";
                weightInput.step = "0.05";
                weightInput.value = (item.weight !== undefined && item.weight !== null ? parseFloat(item.weight) : parseFloat(item.quantity)).toFixed(2);
                weightInput.className = "w-12 bg-transparent text-center text-xs font-mono font-bold text-amber-400 focus:outline-none focus:bg-slate-900 rounded";
                weightInput.title = "Poids en kg (modifiable)";
                weightInput.onchange = (e) => {
                    let val = parseFloat(e.target.value);
                    if (isNaN(val) || val <= 0) val = 0.1;
                    item.weight = val;
                    item.quantity = val;
                    renderCart();
                    updateCartCalculations();
                };
                weightInput.onclick = (e) => e.stopPropagation();

                const kgLabel = document.createElement('span');
                kgLabel.className = "text-[10px] text-slate-400 font-bold pr-0.5 select-none";
                kgLabel.textContent = "kg";

                weightBox.appendChild(weightInput);
                weightBox.appendChild(kgLabel);

                qtyCtrl.appendChild(piecesBox);
                qtyCtrl.appendChild(weightBox);
            } else if (item.is_carpet) {
                // Pieces counter for carpet (- / 1 pc / +)
                const piecesBox = document.createElement('div');
                piecesBox.className = "flex items-center bg-slate-800 rounded-md border border-slate-700/50";

                const minusBtn = document.createElement('button');
                minusBtn.onclick = () => {
                    removeFromCart(index);
                };
                minusBtn.className = "px-2 py-1 text-slate-400 hover:text-white font-bold text-xs cursor-pointer";
                minusBtn.textContent = '-';
                minusBtn.title = "Supprimer cet article";

                const piecesText = document.createElement('span');
                piecesText.className = "px-1.5 text-xs font-mono font-bold text-slate-200";
                piecesText.textContent = `1 pc`;

                const plusBtn = document.createElement('button');
                plusBtn.onclick = () => {
                    const itemObj = allItems.find(i => i.id === item.id) || { id: item.id, name: item.name, unit_type: 'm2' };
                    openOptionsModal(itemObj, item.unit_price);
                };
                plusBtn.className = "px-2 py-1 text-slate-400 hover:text-white font-bold text-xs cursor-pointer";
                plusBtn.textContent = '+';
                plusBtn.title = "Ajouter un autre tapis (avec ses options)";

                piecesBox.appendChild(minusBtn);
                piecesBox.appendChild(piecesText);
                piecesBox.appendChild(plusBtn);

                qtyCtrl.appendChild(piecesBox);
            } else {
                // Non-kilo standard piece counter
                const countBox = document.createElement('div');
                countBox.className = "flex items-center bg-slate-800 rounded-md border border-slate-700/50";

                const minusBtn = document.createElement('button');
                minusBtn.onclick = () => {
                    const currentQty = parseFloat(item.quantity) || 1;
                    const newQty = Math.max(0, currentQty - 1);
                    updateItemQty(index, newQty);
                };
                minusBtn.className = "px-2 py-1 text-slate-400 hover:text-white font-bold text-xs cursor-pointer";
                minusBtn.textContent = '-';
                
                const qtyInput = document.createElement('input');
                qtyInput.type = "number";
                qtyInput.min = "1";
                qtyInput.step = "1";
                qtyInput.value = item.quantity;
                qtyInput.className = "w-10 bg-transparent text-center text-xs font-mono font-bold text-slate-200 focus:outline-none focus:bg-slate-900 focus:text-indigo-300 rounded";
                qtyInput.onchange = (e) => {
                    let val = parseFloat(e.target.value);
                    if (isNaN(val) || val <= 0) val = 1;
                    updateItemQty(index, val);
                };
                qtyInput.onclick = (e) => e.stopPropagation();
                
                const plusBtn = document.createElement('button');
                plusBtn.onclick = () => {
                    const currentQty = parseFloat(item.quantity) || 1;
                    updateItemQty(index, currentQty + 1);
                };
                plusBtn.className = "px-2 py-1 text-slate-400 hover:text-white font-bold text-xs cursor-pointer";
                plusBtn.textContent = '+';

                countBox.appendChild(minusBtn);
                countBox.appendChild(qtyInput);
                countBox.appendChild(plusBtn);

                qtyCtrl.appendChild(countBox);
            }

            // Options triggers
            const actionContainer = document.createElement('div');
            actionContainer.className = "flex items-center space-x-2.5";

            // Option details tags indicator (if any color/defect is chosen)
            const badgesCount = (item.colors ? item.colors.length : 0) + (item.defects ? item.defects.length : 0) + (item.stains ? item.stains.length : 0);
            if (badgesCount > 0) {
                const badge = document.createElement('span');
                badge.className = "text-[9px] bg-amber-500/20 text-amber-500 font-bold px-1.5 py-0.5 rounded-full";
                badge.textContent = `${badgesCount} options`;
                actionContainer.appendChild(badge);
            }

            const optionsBtn = document.createElement('button');
            optionsBtn.onclick = () => openOptionsModal(index);
            optionsBtn.className = "text-slate-400 hover:text-indigo-400 transition-colors p-1 bg-slate-800/80 hover:bg-slate-800 rounded-md border border-slate-700/50";
            optionsBtn.title = "Options (couleurs, défauts, taches, notes)";
            optionsBtn.innerHTML = `
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                </svg>
            `;
            actionContainer.appendChild(optionsBtn);

            // Item pricing (double if express is active)
            const isExpress = document.getElementById('express-toggle-input')?.checked || false;
            const displayUnitPrice = isExpress ? (item.unit_price * 2) : item.unit_price;

            const pricingWrap = document.createElement('div');
            pricingWrap.className = "flex flex-col items-end";

            if (isKiloService) {
                const uPriceText = document.createElement('span');
                uPriceText.className = "text-[9px] text-slate-500 font-mono";
                uPriceText.textContent = `${displayUnitPrice.toFixed(0)} DA/kg`;
                pricingWrap.appendChild(uPriceText);
            } else if (item.is_carpet) {
                const uPriceText = document.createElement('span');
                uPriceText.className = "text-[9px] text-amber-400 font-mono";
                uPriceText.textContent = `${displayUnitPrice.toFixed(0)} DA/m²`;
                pricingWrap.appendChild(uPriceText);
            }

            const priceText = document.createElement('span');
            priceText.className = "text-xs font-bold font-mono";
            if (item.is_carpet && !item.is_measured) {
                priceText.className += " text-amber-400";
                priceText.textContent = "À mesurer";
            } else if (item.is_carpet && item.is_measured) {
                priceText.className += " text-emerald-400";
                priceText.textContent = `${(displayUnitPrice * item.area).toFixed(0)} DA`;
            } else {
                priceText.className += " text-slate-200";
                priceText.textContent = `${(displayUnitPrice * item.quantity).toFixed(0)} DA`;
            }
            pricingWrap.appendChild(priceText);

            actionContainer.appendChild(pricingWrap);

            bottomLine.appendChild(qtyCtrl);
            bottomLine.appendChild(actionContainer);
            row.appendChild(bottomLine);

            container.appendChild(row);
        });
    }

    function updateItemQty(index, qty) {
        if (qty <= 0) {
            removeFromCart(index);
        } else {
            cart[index].quantity = parseFloat(qty);
            const piecesPerItem = parseInt(cart[index].pieces_count) || 1;
            cart[index].pieces = Math.round(cart[index].quantity * piecesPerItem);
            renderCart();
            updateCartCalculations();
        }
    }

    function removeFromCart(index) {
        cart.splice(index, 1);
        renderCart();
        updateCartCalculations();
    }

    function toggleExpressMode() {
        renderCart();
        updateCartCalculations();
    }

    function updateCartCalculations() {
        let totalBrut = 0;
        let totalKiloWeight = 0;
        let kiloPiecesCount = 0;
        let totalArticlesCount = 0;

        cart.forEach(item => {
            if (item.is_carpet && !item.is_measured) {
                // Not measured yet: doesn't add to subtotal
            } else if (item.is_carpet && item.is_measured) {
                totalBrut += item.unit_price * item.area;
            } else {
                totalBrut += item.unit_price * item.quantity;
            }
            const isKilo = item.service_id === 4 || (item.service_name && item.service_name.toLowerCase().includes('kilo'));
            if (isKilo) {
                totalKiloWeight += (item.weight !== undefined && item.weight !== null ? parseFloat(item.weight) : parseFloat(item.quantity));
                kiloPiecesCount += (item.pieces || 1);
                totalArticlesCount += (item.pieces || 1);
            } else if (item.is_carpet) {
                totalArticlesCount += (item.pieces || 1);
            } else {
                totalArticlesCount += (parseFloat(item.quantity) || 1);
            }
        });

        // Update Total Articles Count Badge
        const totalArticlesBadge = document.getElementById('cart-total-articles-count');
        if (totalArticlesBadge) {
            totalArticlesBadge.textContent = `${totalArticlesCount} ${totalArticlesCount > 1 ? 'articles' : 'article'}`;
        }
        const middleBadge = document.getElementById('cart-middle-count-badge');
        if (middleBadge) {
            middleBadge.textContent = totalArticlesCount;
        }

        // Update Kilo Weight Badges
        const kiloSummaryBar = document.getElementById('cart-kilo-summary-bar');
        const kiloBadgeCollapsed = document.getElementById('cart-kilo-weight-badge-collapsed');
        const kiloBadgeExpanded = document.getElementById('cart-kilo-weight-badge-expanded');

        if (totalKiloWeight > 0) {
            const grams = Math.round(totalKiloWeight * 1000);
            const weightFormatted = `${totalKiloWeight.toFixed(2)} kg (${grams} g)`;

            if (kiloSummaryBar) {
                kiloSummaryBar.classList.remove('hidden');
                document.getElementById('cart-kilo-total-weight-text').textContent = weightFormatted;
                document.getElementById('cart-kilo-items-count').textContent = `${kiloPiecesCount} pcs`;
            }
            if (kiloBadgeCollapsed) {
                kiloBadgeCollapsed.classList.remove('hidden');
                document.getElementById('total-weight-collapsed').textContent = `${totalKiloWeight.toFixed(2)} kg`;
            }
            if (kiloBadgeExpanded) {
                kiloBadgeExpanded.classList.remove('hidden');
                document.getElementById('total-weight-expanded').textContent = weightFormatted;
            }
        } else {
            if (kiloSummaryBar) kiloSummaryBar.classList.add('hidden');
            if (kiloBadgeCollapsed) kiloBadgeCollapsed.classList.add('hidden');
            if (kiloBadgeExpanded) kiloBadgeExpanded.classList.add('hidden');
        }

        const isExpress = document.getElementById('express-toggle-input')?.checked || false;
        if (isExpress) {
            totalBrut = totalBrut * 2;
        }

        let discountType = document.getElementById('discount-type-select').value;
        if (!IS_ADMIN) {
            discountType = 'fixed';
            document.getElementById('discount-type-select').value = 'fixed';
        }

        const discountInput = document.getElementById('discount-percent-input');

        // Dynamically compute default client discount as fixed DA if cashier and not manually overridden
        if (!IS_ADMIN && selectedClient && selectedClient.discount_percent > 0 && !isDiscountManuallyEdited) {
            discountInput.value = Math.round((totalBrut * selectedClient.discount_percent) / 100);
        }

        let discountValue = parseFloat(discountInput.value) || 0;
        if (discountValue < 0) discountValue = 0;

        let discountAmount = 0;
        let discountPercentDisplay = 0;

        if (discountType === 'percent') {
            if (discountValue > 100) discountValue = 100;
            discountInput.value = discountValue;
            discountAmount = totalBrut * (discountValue / 100);
            discountPercentDisplay = discountValue.toFixed(0);
        } else {
            // Fixed amount discount
            if (discountValue > totalBrut) discountValue = totalBrut;
            discountInput.value = discountValue;
            discountAmount = discountValue;
            discountPercentDisplay = totalBrut > 0 ? ((discountAmount / totalBrut) * 100).toFixed(0) : 0;
        }

        const totalNet = Math.max(0, totalBrut - discountAmount);

        // Input paid check
        const paidInput = document.getElementById('paid-amount-input');
        let paidAmount = parseFloat(paidInput.value);
        if (isNaN(paidAmount) || paidAmount < 0) {
            paidAmount = 0;
        }

        const remainingBalance = Math.max(0, totalNet - paidAmount);

        // Update DOM
        document.getElementById('total-brut').textContent = `${totalBrut.toFixed(0)} DA`;
        document.getElementById('discount-display-percent').textContent = discountPercentDisplay;
        document.getElementById('total-discount').textContent = `- ${discountAmount.toFixed(0)} DA`;
        
        const netCollapsed = document.getElementById('total-net-collapsed');
        if (netCollapsed) netCollapsed.textContent = `${totalNet.toFixed(0)} DA`;
        
        const netExpanded = document.getElementById('total-net-expanded');
        if (netExpanded) netExpanded.textContent = `${totalNet.toFixed(0)} DA`;

        document.getElementById('remaining-balance').textContent = `${remainingBalance.toFixed(0)} DA`;

        // Update Rail Badge & Net Total
        const railBadge = document.getElementById('cart-rail-badge');
        if (railBadge) {
            const oldCount = parseInt(railBadge.textContent) || 0;
            railBadge.textContent = totalArticlesCount;
            if (isCartCollapsed && totalArticlesCount > oldCount) {
                railBadge.classList.remove('cart-badge-pulse');
                void railBadge.offsetWidth; // trigger reflow
                railBadge.classList.add('cart-badge-pulse');
            }
        }
        const railNetTotal = document.getElementById('cart-rail-net-total');
        if (railNetTotal) {
            railNetTotal.textContent = `${totalNet.toFixed(0)} DA`;
        }

        // Update Context Bar Header Badge & Label
        const headerBadge = document.getElementById('cart-toggle-header-badge');
        if (headerBadge) {
            headerBadge.textContent = totalArticlesCount;
        }
        const headerLabel = document.getElementById('cart-toggle-header-label');
        if (headerLabel) {
            headerLabel.textContent = isCartCollapsed && totalNet > 0 ? `${totalNet.toFixed(0)} DA` : 'Panier';
        }
    }

    // ================= DYNAMIC CART PANEL (COLLAPSE / EXPAND) =================
    let isCartCollapsed = localStorage.getItem('cart_collapsed') !== 'false';

    window.toggleCartPanel = function(event = null) {
        if (event) {
            event.stopPropagation();
        }
        setCartCollapsedState(!isCartCollapsed);
    };

    window.openPaymentFromRail = function(event) {
        if (event) {
            event.stopPropagation();
        }
        if (isCartCollapsed) {
            setCartCollapsedState(false);
        }
        if (cart.length > 0) {
            openPaymentView();
        }
    };

    window.setCartCollapsedState = function(collapsed) {
        isCartCollapsed = !!collapsed;
        localStorage.setItem('cart_collapsed', isCartCollapsed ? 'true' : 'false');

        const panel = document.getElementById('checkout-cart-panel');
        const expandedContent = document.getElementById('cart-expanded-content');
        const collapsedRail = document.getElementById('cart-collapsed-rail');
        const headerArrow = document.getElementById('cart-toggle-header-arrow');
        const headerBtn = document.getElementById('cart-toggle-header-btn');
        const headerLabel = document.getElementById('cart-toggle-header-label');

        if (!panel || !expandedContent || !collapsedRail) return;

        if (isCartCollapsed) {
            // Collapse panel to sleek vertical rail (w-14)
            panel.classList.remove('w-96');
            panel.classList.add('w-14');
            expandedContent.classList.add('hidden');
            expandedContent.classList.remove('flex');
            collapsedRail.classList.remove('hidden');
            collapsedRail.classList.add('flex');

            if (headerArrow) headerArrow.textContent = '◀';
            if (headerBtn) headerBtn.setAttribute('title', 'Afficher le panier (F4)');
        } else {
            // Expand panel to full cart view (w-96)
            panel.classList.remove('w-14');
            panel.classList.add('w-96');
            collapsedRail.classList.add('hidden');
            collapsedRail.classList.remove('flex');
            expandedContent.classList.remove('hidden');
            expandedContent.classList.add('flex');

            if (headerArrow) headerArrow.textContent = '▶';
            if (headerBtn) headerBtn.setAttribute('title', 'Réduire le panier sur le côté (F4)');
        }

        // Update header label text
        if (headerLabel) {
            const netCollapsed = document.getElementById('total-net-collapsed');
            const totalNetText = netCollapsed ? netCollapsed.textContent : '0 DA';
            headerLabel.textContent = isCartCollapsed && totalNetText !== '0 DA' ? totalNetText : 'Panier';
        }
    };

    // Keyboard shortcut F4 for toggling cart
    document.addEventListener('keydown', function(e) {
        if (e.key === 'F4') {
            e.preventDefault();
            toggleCartPanel();
        }
    });

    let isMiddleSectionCollapsed = false;
    window.toggleCartItemsMiddleSection = function() {
        isMiddleSectionCollapsed = !isMiddleSectionCollapsed;
        const container = document.getElementById('cart-items-container');
        const label = document.getElementById('middle-section-toggle-label');
        const icon = document.getElementById('middle-section-toggle-icon');
        
        if (!container) return;

        if (isMiddleSectionCollapsed) {
            container.style.display = 'none';
            if (label) label.textContent = "Déplier la liste";
            if (icon) icon.textContent = "▼";
        } else {
            container.style.display = '';
            if (label) label.textContent = "Réduire la liste";
            if (icon) icon.textContent = "▲";
        }
    };

    window.togglePaymentDetailsView = function() {
        const modal = document.getElementById('billing-expanded-view');
        if (modal && modal.classList.contains('hidden')) {
            openPaymentView();
        } else {
            closePaymentView();
        }
    };

    window.openPaymentView = function() {
        updateCartCalculations();
        const modal = document.getElementById('billing-expanded-view');
        if (modal) {
            modal.classList.remove('hidden');
        }
    };

    window.closePaymentView = function() {
        const modal = document.getElementById('billing-expanded-view');
        if (modal) {
            modal.classList.add('hidden');
        }
        updateCartCalculations();
    };

    window.updateCollapsedTicketBadge = function(val) {
        const badge = document.getElementById('collapsed-ticket-number-badge');
        if (badge) {
            badge.textContent = val && val.trim() !== '' ? val.trim() : 'Auto';
        }
    };

    window.incrementNextTicketNumber = function(confirmedTicketNumber = null) {
        const tInput = document.getElementById('ticket-number-input');
        const sourceVal = confirmedTicketNumber ? String(confirmedTicketNumber).trim() : (tInput ? tInput.value.trim() : '');

        const grMatch = sourceVal.match(/^GR-(\d+)$/i);
        if (grMatch) {
            nextWholesaleTicketNumber = 'GR-' + String(parseInt(grMatch[1], 10) + 1).padStart(4, '0');
        } else if (sourceVal && /^\d+$/.test(sourceVal)) {
            nextDetailTicketNumber = String(parseInt(sourceVal, 10) + 1).padStart(6, '0');
        }

        const nextVal = pricingMode === 'wholesale' ? nextWholesaleTicketNumber : nextDetailTicketNumber;
        if (tInput) {
            tInput.value = nextVal;
        }
        updateCollapsedTicketBadge(nextVal);
    };

    window.updateCollapsedDateBadge = function(val) {
        const badge = document.getElementById('collapsed-delivery-date-badge');
        if (badge && val) {
            const parts = val.split('-');
            if (parts.length === 3) {
                badge.textContent = `${parts[2]}/${parts[1]}`;
            } else {
                badge.textContent = val;
            }
        }
    };

    // ================= CLIENT SELECTION & SEARCH (ÉTAPE 1 DU PROCESSUS DE COMMANDE) =================
    let isCheckoutFlow = false;

    window.startCheckoutValidationFlow = function() {
        if (!cart || cart.length === 0) {
            showAppAlert("Le panier est vide. Veuillez ajouter des articles avant de valider la commande.", "error", "Panier Vide");
            return;
        }
        isCheckoutFlow = true;
        openClientSelectionModal(true);
    };

    window.openClientSelectionModal = function(fromCheckout = false) {
        isCheckoutFlow = !!fromCheckout;

        const modalTitle = document.getElementById('client-modal-title');
        const stepBadge = document.getElementById('client-modal-step-badge');
        const subTitle = document.getElementById('client-modal-subtitle');
        const currentName = document.getElementById('client-modal-current-name');
        const currentMeta = document.getElementById('client-modal-current-meta');
        const currentBtnText = document.getElementById('client-modal-current-btn-text');

        const isGuest = !selectedClient || !selectedClient.id || selectedClient.id === defaultClient.id;

        if (stepBadge) {
            if (isCheckoutFlow) {
                stepBadge.classList.remove('hidden');
                stepBadge.textContent = "Étape 1/2";
            } else {
                stepBadge.classList.add('hidden');
            }
        }

        if (modalTitle) {
            modalTitle.textContent = isCheckoutFlow ? "Choix du Client" : "Associer un Client";
        }

        if (subTitle) {
            subTitle.textContent = isCheckoutFlow 
                ? "Étape 1 sur 2 : Associez le client avant de procéder au règlement"
                : "Sélectionnez le client pour ce panier";
        }

        if (currentName) {
            currentName.textContent = selectedClient ? selectedClient.name : 'Client Passage';
        }

        if (currentMeta) {
            if (selectedClient && selectedClient.phone) {
                currentMeta.textContent = `Tél: ${selectedClient.phone} | Remise: ${selectedClient.discount_percent || 0}%`;
            } else {
                currentMeta.textContent = isGuest ? "Client comptoir sans fiche" : `Remise: ${selectedClient?.discount_percent || 0}%`;
            }
        }

        if (currentBtnText) {
            currentBtnText.textContent = isCheckoutFlow ? "Continuer vers le règlement ➜" : "Conserver & Fermer";
        }

        const searchInput = document.getElementById('client-search-input');
        if (searchInput) searchInput.value = '';

        const resultsBox = document.getElementById('client-select-results');
        if (resultsBox) {
            resultsBox.innerHTML = '';
            resultsBox.classList.add('hidden');
        }
        
        const emptyNotice = document.getElementById('client-select-empty');
        if (emptyNotice) {
            emptyNotice.classList.remove('hidden');
            emptyNotice.textContent = "Saisissez au moins 2 caractères pour rechercher parmi vos clients.";
        }

        document.getElementById('client-select-modal').classList.remove('hidden');
        setTimeout(() => {
            if (searchInput) searchInput.focus();
        }, 80);
    };

    window.closeClientSelectionModal = function() {
        document.getElementById('client-select-modal').classList.add('hidden');
    };

    window.confirmCurrentClientAndProceed = function() {
        closeClientSelectionModal();
        if (isCheckoutFlow) {
            openCheckoutPaymentModal();
        }
    };

    window.selectGuestAndProceed = function() {
        clearSelectedClient();
        closeClientSelectionModal();
        if (isCheckoutFlow) {
            openCheckoutPaymentModal();
        }
    };

    window.changeClientFromPaymentModal = function() {
        const modal = document.getElementById('checkout-payment-modal');
        if (modal) {
            modal.classList.add('hidden');
            modal.style.setProperty('display', 'none', 'important');
        }
        isCheckoutFlow = true;
        openClientSelectionModal(true);
    };

    window.triggerNewClientFromSelect = function() {
        closeClientSelectionModal();
        openNewClientModal();
    };

    let clientSearchTimer = null;
    let clientSearchAbortController = null;

    function searchClients(term) {
        const resultsBox = document.getElementById('client-select-results');
        const emptyNotice = document.getElementById('client-select-empty');

        if (clientSearchTimer) {
            clearTimeout(clientSearchTimer);
        }
        if (clientSearchAbortController) {
            clientSearchAbortController.abort();
            clientSearchAbortController = null;
        }
        
        const cleanTerm = term.trim();
        if (cleanTerm.length < 2) {
            resultsBox.innerHTML = '';
            resultsBox.classList.add('hidden');
            emptyNotice.classList.remove('hidden');
            emptyNotice.textContent = "Saisissez au moins 2 caractères pour rechercher parmi vos clients.";
            return;
        }

        clientSearchTimer = setTimeout(() => {
            clientSearchAbortController = new AbortController();
            fetch(`/api/clients/search?q=${encodeURIComponent(cleanTerm)}`, { signal: clientSearchAbortController.signal })
                .then(res => res.json())
                .then(clients => {
                    if (clients.length === 0) {
                        resultsBox.replaceChildren();
                        resultsBox.classList.add('hidden');
                        emptyNotice.classList.remove('hidden');
                        emptyNotice.textContent = "Aucun client trouvé pour ce terme.";
                        return;
                    }

                    emptyNotice.classList.add('hidden');
                    const fragment = document.createDocumentFragment();
                    clients.forEach(client => {
                        const row = document.createElement('button');
                        row.type = "button";
                        row.className = "w-full text-left px-4 py-2.5 hover:bg-slate-800/90 flex items-center justify-between text-xs border-b border-slate-800/60 cursor-pointer transition-colors group";
                        row.onclick = (e) => {
                            e.preventDefault();
                            selectClient(client);
                        };

                        const left = document.createElement('div');
                        left.className = "min-w-0";

                        const nameText = document.createElement('span');
                        nameText.className = "font-bold text-slate-200 text-xs sm:text-sm group-hover:text-indigo-300 block truncate";
                        nameText.textContent = client.name;

                        const meta = document.createElement('span');
                        meta.className = "text-[11px] text-slate-400 block truncate";
                        meta.textContent = `Code: ${client.code || '-'} | Tél: ${client.phone || '-'} | Remise: ${client.discount_percent || 0}%`;

                        left.appendChild(nameText);
                        left.appendChild(meta);

                        const right = document.createElement('div');
                        right.className = "shrink-0 pl-2 text-indigo-400 group-hover:translate-x-0.5 transition-transform text-xs font-bold";
                        right.textContent = "Choisir ➜";

                        row.appendChild(left);
                        row.appendChild(right);
                        fragment.appendChild(row);
                    });
                    resultsBox.replaceChildren(fragment);
                    resultsBox.classList.remove('hidden');
                })
                .catch(err => {
                    if (err.name !== 'AbortError') {
                        console.error(err);
                    }
                });
        }, 150);
    }

    let isDiscountManuallyEdited = false;

    function selectClient(client, autoProceed = true) {
        selectedClient = { ...client };
        isDiscountManuallyEdited = false;
        
        if (IS_ADMIN) {
            document.getElementById('discount-type-select').value = 'percent';
            document.getElementById('discount-percent-input').value = client.discount_percent;
        } else {
            document.getElementById('discount-type-select').value = 'fixed';
            let totalBrut = 0;
            cart.forEach(item => {
                if (item.is_carpet && !item.is_measured) {
                    // Not measured
                } else if (item.is_carpet && item.is_measured) {
                    totalBrut += item.unit_price * item.area;
                } else {
                    totalBrut += item.unit_price * item.quantity;
                }
            });
            if (document.getElementById('express-toggle-input')?.checked) { totalBrut *= 2; }
            document.getElementById('discount-percent-input').value = Math.round((totalBrut * client.discount_percent) / 100);
        }
        
        renderSelectedClient();
        updateCartCalculations();
        closeClientSelectionModal();

        if (isCheckoutFlow && autoProceed) {
            openCheckoutPaymentModal();
        }
    }

    function clearSelectedClient() {
        selectedClient = { ...defaultClient };
        isDiscountManuallyEdited = false;
        
        if (IS_ADMIN) {
            document.getElementById('discount-type-select').value = 'percent';
            document.getElementById('discount-percent-input').value = defaultClient.discount_percent;
        } else {
            document.getElementById('discount-type-select').value = 'fixed';
            document.getElementById('discount-percent-input').value = 0;
        }
        
        renderSelectedClient();
        updateCartCalculations();
        setPricingMode('detail');
    }

    function changeDiscountType() {
        if (!IS_ADMIN) {
            document.getElementById('discount-type-select').value = 'fixed';
        }
        document.getElementById('discount-percent-input').value = 0;
        updateCartCalculations();
    }

    function updateCustomDiscount() {
        isDiscountManuallyEdited = true;
        updateCartCalculations();
    }

    function renderSelectedClient() {
        // Update Left Context Bar displays
        document.getElementById('selected-client-name-display').textContent = selectedClient.name;
        document.getElementById('selected-client-discount-badge').textContent = `Remise: ${selectedClient.discount_percent}%`;

        const clearBtn = document.getElementById('client-clear-btn-display');
        if (selectedClient.code !== 'GUEST') {
            clearBtn.classList.remove('hidden');
        } else {
            clearBtn.classList.add('hidden');
        }
    }

    // ================= CUSTOM OPTIONS MODAL (STEP-BY-STEP WIZARD) =================

    function updateOptionBadgeState(btn, isActive) {
        const isColor = btn.getAttribute('data-color-btn') === 'true';
        const optType = btn.getAttribute('data-option-type') || (isColor ? 'colors' : 'other');
        const checkIcon = btn.querySelector('.badge-check');

        if (checkIcon) {
            if (isActive) {
                checkIcon.classList.remove('hidden');
                checkIcon.classList.add('inline-flex');
            } else {
                checkIcon.classList.add('hidden');
                checkIcon.classList.remove('inline-flex');
            }
        }
        
        if (isActive) {
            btn.classList.add('ring-2', 'scale-[1.02]', 'shadow-lg');
            if (optType === 'defects') {
                btn.classList.add('ring-rose-500', 'border-rose-500', 'bg-slate-800');
                btn.classList.remove('border-slate-700/80', 'bg-slate-850');
            } else if (optType === 'stains') {
                btn.classList.add('ring-amber-500', 'border-amber-500', 'bg-slate-800');
                btn.classList.remove('border-slate-700/80', 'bg-slate-850');
            } else if (optType === 'colors') {
                btn.classList.add('ring-emerald-400', 'border-emerald-400', 'bg-slate-800');
                btn.classList.remove('border-slate-700/80', 'bg-slate-850');
            } else {
                // patterns
                btn.classList.add('ring-indigo-500', 'border-indigo-500', 'bg-slate-800');
                btn.classList.remove('border-slate-700/80', 'bg-slate-850');
            }
        } else {
            btn.classList.remove('ring-2', 'ring-rose-500', 'ring-amber-500', 'ring-emerald-400', 'ring-indigo-500', 
                               'border-rose-500', 'border-amber-500', 'border-emerald-400', 'border-indigo-500', 
                               'scale-[1.02]', 'shadow-lg', 'bg-slate-800');
            btn.classList.add('border-slate-700/80', 'bg-slate-850');
        }
    }

    function goToOptionsStep(step) {
        if (step < 1) step = 1;
        if (step > 5) step = 5;
        currentOptionsStep = step;

        // 1. Toggle visibility of panes
        for (let i = 1; i <= 5; i++) {
            const pane = document.getElementById(`opt-step-${i}`);
            if (pane) {
                if (i === step) {
                    pane.classList.remove('hidden');
                } else {
                    pane.classList.add('hidden');
                }
            }
        }

        // 2. Update Header Tag
        const tag = document.getElementById('opt-step-indicator-tag');
        if (tag) {
            tag.textContent = `Étape ${step}/5`;
        }

        // 3. Update Stepper Tabs Styling
        for (let i = 1; i <= 5; i++) {
            const tab = document.getElementById(`opt-step-btn-${i}`);
            if (!tab) continue;

            const numBadge = tab.querySelector('.step-num');

            let hasSelection = false;
            if (i === 1 && currentOptions.colors.length > 0) hasSelection = true;
            if (i === 2 && currentOptions.patterns.length > 0) hasSelection = true;
            if (i === 3 && currentOptions.defects.length > 0) hasSelection = true;
            if (i === 4 && (currentOptions.stains.length > 0 || (document.getElementById('modal-notes-input') && document.getElementById('modal-notes-input').value.trim() !== ''))) hasSelection = true;

            if (i === step) {
                // Active Step
                tab.className = 'opt-step-tab flex-1 flex items-center justify-center gap-1 py-1.5 px-1.5 rounded-lg text-xs font-bold bg-indigo-600 text-white shadow-sm transition-all';
                if (numBadge) {
                    numBadge.className = 'step-num w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-black bg-white text-indigo-700';
                    numBadge.textContent = i;
                }
            } else if (hasSelection) {
                // Completed with selections
                tab.className = 'opt-step-tab flex-1 flex items-center justify-center gap-1 py-1.5 px-1.5 rounded-lg text-xs font-semibold bg-emerald-950/60 text-emerald-300 border border-emerald-600/40 hover:bg-emerald-900/60 transition-all';
                if (numBadge) {
                    numBadge.className = 'step-num w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-bold bg-emerald-500 text-white';
                    numBadge.innerHTML = '✓';
                }
            } else {
                // Inactive default
                tab.className = 'opt-step-tab flex-1 flex items-center justify-center gap-1 py-1.5 px-1.5 rounded-lg text-xs font-semibold bg-slate-900/60 text-slate-400 border border-slate-700/50 hover:bg-slate-800 hover:text-slate-200 transition-all';
                if (numBadge) {
                    numBadge.className = 'step-num w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-bold bg-slate-700 text-slate-300';
                    numBadge.textContent = i;
                }
            }
        }

        // 4. Update Footer Buttons
        const prevIcon = document.getElementById('opt-btn-prev-icon');
        const prevText = document.getElementById('opt-btn-prev-text');
        const nextIcon = document.getElementById('opt-btn-next-icon');
        const nextText = document.getElementById('opt-btn-next-text');
        const nextBtn = document.getElementById('opt-btn-next');
        const quickAddBtn = document.getElementById('opt-btn-quick-add');
        const quickText = document.getElementById('opt-btn-quick-text');

        if (quickText) {
            quickText.textContent = isAddingNewItem ? 'Ajouter directement' : 'Enregistrer direct';
        }

        if (step === 1) {
            if (prevIcon) prevIcon.textContent = '✕';
            if (prevText) prevText.textContent = 'Annuler';
            if (quickAddBtn) quickAddBtn.classList.remove('hidden');
            if (nextIcon) nextIcon.textContent = '➔';
            if (nextText) nextText.textContent = 'Suivant : Motifs';
            if (nextBtn) {
                nextBtn.className = 'px-4 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-500 rounded-lg transition-all flex items-center gap-1.5 shadow-md shadow-indigo-600/30 cursor-pointer';
            }
        } else if (step === 2) {
            if (prevIcon) prevIcon.textContent = '⬅';
            if (prevText) prevText.textContent = 'Couleurs';
            if (quickAddBtn) quickAddBtn.classList.remove('hidden');
            if (nextIcon) nextIcon.textContent = '➔';
            if (nextText) nextText.textContent = 'Suivant : Défauts';
            if (nextBtn) {
                nextBtn.className = 'px-4 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-500 rounded-lg transition-all flex items-center gap-1.5 shadow-md shadow-indigo-600/30 cursor-pointer';
            }
        } else if (step === 3) {
            if (prevIcon) prevIcon.textContent = '⬅';
            if (prevText) prevText.textContent = 'Motifs';
            if (quickAddBtn) quickAddBtn.classList.remove('hidden');
            if (nextIcon) nextIcon.textContent = '➔';
            if (nextText) nextText.textContent = 'Suivant : Taches';
            if (nextBtn) {
                nextBtn.className = 'px-4 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-500 rounded-lg transition-all flex items-center gap-1.5 shadow-md shadow-indigo-600/30 cursor-pointer';
            }
        } else if (step === 4) {
            if (prevIcon) prevIcon.textContent = '⬅';
            if (prevText) prevText.textContent = 'Défauts';
            if (quickAddBtn) quickAddBtn.classList.remove('hidden');
            if (nextIcon) nextIcon.textContent = '➔';
            if (nextText) nextText.textContent = 'Récapitulatif';
            if (nextBtn) {
                nextBtn.className = 'px-4 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-500 rounded-lg transition-all flex items-center gap-1.5 shadow-md shadow-indigo-600/30 cursor-pointer';
            }
        } else if (step === 5) {
            if (prevIcon) prevIcon.textContent = '⬅';
            if (prevText) prevText.textContent = 'Taches & Notes';
            if (quickAddBtn) quickAddBtn.classList.add('hidden');
            if (nextIcon) nextIcon.textContent = '✓';
            if (nextText) nextText.textContent = isAddingNewItem ? 'Valider & Ajouter au Panier' : 'Enregistrer les modifications';
            if (nextBtn) {
                nextBtn.className = 'px-5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-500 rounded-lg transition-all flex items-center gap-1.5 shadow-lg shadow-emerald-600/30 cursor-pointer';
            }

            // Render Step 5 Summary
            updateOptionsSummary();
        }

        // Update counters
        updateOptionsCounters();
    }

    function handleOptionsPrev() {
        if (currentOptionsStep === 1) {
            closeOptionsModal();
        } else {
            goToOptionsStep(currentOptionsStep - 1);
        }
    }

    function handleOptionsNext() {
        if (currentOptionsStep < 5) {
            goToOptionsStep(currentOptionsStep + 1);
        } else {
            saveItemOptions();
        }
    }

    function updateOptionsCounters() {
        const c1 = document.getElementById('opt-step-1-counter');
        if (c1) {
            const count = currentOptions.colors.length;
            c1.textContent = count > 0 ? `${count} choisie(s)` : '0 choisie';
            c1.className = count > 0 
                ? 'text-[11px] font-medium px-2 py-0.5 rounded-md bg-indigo-500/30 text-indigo-200 border border-indigo-400/30' 
                : 'text-[11px] font-medium px-2 py-0.5 rounded-md bg-slate-700 text-slate-300';
        }

        const c2 = document.getElementById('opt-step-2-counter');
        if (c2) {
            const count = currentOptions.patterns.length;
            c2.textContent = count > 0 ? `${count} choisi(s)` : '0 choisi';
            c2.className = count > 0 
                ? 'text-[11px] font-medium px-2 py-0.5 rounded-md bg-indigo-500/30 text-indigo-200 border border-indigo-400/30' 
                : 'text-[11px] font-medium px-2 py-0.5 rounded-md bg-slate-700 text-slate-300';
        }

        const c3 = document.getElementById('opt-step-3-counter');
        if (c3) {
            const count = currentOptions.defects.length;
            c3.textContent = count > 0 ? `${count} défaut(s)` : '0 défaut';
            c3.className = count > 0 
                ? 'text-[11px] font-medium px-2 py-0.5 rounded-md bg-rose-500/30 text-rose-200 border border-rose-400/30' 
                : 'text-[11px] font-medium px-2 py-0.5 rounded-md bg-slate-700 text-slate-300';
        }

        const c4 = document.getElementById('opt-step-4-counter');
        if (c4) {
            const count = currentOptions.stains.length;
            c4.textContent = count > 0 ? `${count} tache(s)` : '0 tache';
            c4.className = count > 0 
                ? 'text-[11px] font-medium px-2 py-0.5 rounded-md bg-amber-500/30 text-amber-200 border border-amber-400/30' 
                : 'text-[11px] font-medium px-2 py-0.5 rounded-md bg-slate-700 text-slate-300';
        }
    }

    function updateOptionsSummary() {
        // 1. Couleurs
        const colorsList = document.getElementById('recap-colors-list');
        if (colorsList) {
            if (currentOptions.colors.length === 0) {
                colorsList.innerHTML = '<span class="text-xs text-slate-500 italic">Aucune couleur spécifiée</span>';
            } else {
                colorsList.innerHTML = currentOptions.colors.map(col => {
                    const btn = Array.from(document.querySelectorAll('#modal-colors-container button')).find(b => (b.getAttribute('data-option-value') || b.querySelector('.badge-text')?.textContent || b.textContent).trim() === col);
                    const bg = btn ? btn.getAttribute('data-bg') : '#334155';
                    const text = btn ? btn.getAttribute('data-text') : '#ffffff';
                    const border = btn ? btn.getAttribute('data-border') : '#64748b';
                    return `<span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border shadow-xs" style="background-color: ${bg}; color: ${text}; border-color: ${border}">${col}</span>`;
                }).join('');
            }
        }

        // 2. Motifs
        const patternsList = document.getElementById('recap-patterns-list');
        if (patternsList) {
            if (currentOptions.patterns.length === 0) {
                patternsList.innerHTML = '<span class="text-xs text-slate-500 italic">Uni / Aucun motif</span>';
            } else {
                patternsList.innerHTML = currentOptions.patterns.map(pat => {
                    return `<span class="px-2.5 py-0.5 rounded-lg text-[11px] font-medium bg-slate-800 text-indigo-300 border border-indigo-500/40">${pat}</span>`;
                }).join('');
            }
        }

        // 3. Défauts
        const defectsList = document.getElementById('recap-defects-list');
        if (defectsList) {
            if (currentOptions.defects.length === 0) {
                defectsList.innerHTML = '<span class="text-xs text-emerald-400 font-medium flex items-center gap-1">✓ Aucun défaut signalé</span>';
            } else {
                defectsList.innerHTML = currentOptions.defects.map(d => {
                    return `<span class="px-2.5 py-0.5 rounded-md text-[11px] font-medium bg-rose-950/80 text-rose-300 border border-rose-600/40">⚠️ ${d}</span>`;
                }).join('');
            }
        }

        // 4. Taches
        const stainsList = document.getElementById('recap-stains-list');
        if (stainsList) {
            if (currentOptions.stains.length === 0) {
                stainsList.innerHTML = '<span class="text-xs text-emerald-400 font-medium flex items-center gap-1">✓ Aucune tache signalée</span>';
            } else {
                stainsList.innerHTML = currentOptions.stains.map(s => {
                    return `<span class="px-2.5 py-0.5 rounded-md text-[11px] font-medium bg-amber-950/80 text-amber-300 border border-amber-600/40">💧 ${s}</span>`;
                }).join('');
            }
        }

        // 5. Notes
        const notesText = document.getElementById('recap-notes-text');
        const inputVal = document.getElementById('modal-notes-input') ? document.getElementById('modal-notes-input').value.trim() : '';
        if (notesText) {
            if (inputVal) {
                notesText.textContent = `"${inputVal}"`;
                notesText.className = 'text-xs text-amber-300 mt-1 font-medium';
            } else {
                notesText.textContent = 'Aucune note particulière';
                notesText.className = 'text-xs text-slate-500 mt-1 italic';
            }
        }
    }

    function openOptionsModal(indexOrItem, price = null) {
        const knownPatterns = @json($patterns);
        
        if (price !== null) {
            // Case A: Adding new item
            isAddingNewItem = true;
            pendingItem = indexOrItem;
            pendingPrice = price;
            currentOptionsIndex = null;

            currentOptions = {
                colors: [],
                patterns: [],
                defects: [],
                stains: [],
                notes: ''
            };

            const currentService = allServices.find(s => s.id === selectedServiceId);
            const sName = currentService ? currentService.name : 'Service';
            document.getElementById('options-modal-item-name').textContent = `${sName} > ${pendingItem.name}`;
            document.getElementById('modal-notes-input').value = '';
        } else {
            // Case B: Editing existing item in cart
            isAddingNewItem = false;
            currentOptionsIndex = indexOrItem;
            const item = cart[currentOptionsIndex];
            
            const itemColors = [];
            const itemPatterns = [];
            (item.colors || []).forEach(val => {
                if (knownPatterns.includes(val)) {
                    itemPatterns.push(val);
                } else {
                    itemColors.push(val);
                }
            });

            currentOptions = {
                colors: itemColors,
                patterns: itemPatterns,
                defects: [...item.defects],
                stains: [...item.stains],
                notes: item.notes
            };

            document.getElementById('options-modal-item-name').textContent = `${item.service_name} > ${item.name}`;
            document.getElementById('modal-notes-input').value = currentOptions.notes;
        }

        // Set item image in modal header
        const modalImg = document.getElementById('options-modal-img');
        const modalImgContainer = document.getElementById('options-modal-img-container');
        const rawImgPath = isAddingNewItem ? (pendingItem ? pendingItem.image_path : null) : (cart[currentOptionsIndex] ? (allItems.find(i => i.id === cart[currentOptionsIndex].id)?.image_path || null) : null);
        if (rawImgPath && modalImg && modalImgContainer) {
            modalImg.src = encodeURI(rawImgPath.startsWith('/') ? rawImgPath : '/' + rawImgPath);
            modalImgContainer.style.display = 'flex';
        } else if (modalImgContainer) {
            modalImgContainer.style.display = 'none';
        }

        // Reset badge active classes
        document.querySelectorAll('#options-modal .option-badge').forEach(badge => {
            const badgeVal = (badge.getAttribute('data-option-value') || badge.querySelector('.badge-text')?.textContent || badge.textContent).trim();
            const isActive = currentOptions.colors.includes(badgeVal) || 
                             currentOptions.patterns.includes(badgeVal) || 
                             currentOptions.defects.includes(badgeVal) || 
                             currentOptions.stains.includes(badgeVal);

            updateOptionBadgeState(badge, isActive);
        });

        // Initialize at Step 1 and open
        goToOptionsStep(1);
        document.getElementById('options-modal').classList.remove('hidden');
    }

    function closeOptionsModal() {
        document.getElementById('options-modal').classList.add('hidden');
        currentOptionsIndex = null;
        pendingItem = null;
        pendingPrice = 0;
        isAddingNewItem = false;
        currentOptionsStep = 1;
    }

    function toggleItemOption(type, value, btn) {
        const index = currentOptions[type].indexOf(value);

        if (index === -1) {
            currentOptions[type].push(value);
            updateOptionBadgeState(btn, true);
        } else {
            currentOptions[type].splice(index, 1);
            updateOptionBadgeState(btn, false);
        }

        updateOptionsCounters();
        goToOptionsStep(currentOptionsStep); // refresh tabs selection indicators
        if (currentOptionsStep === 5) {
            updateOptionsSummary();
        }
    }

    function saveItemOptions() {
        if (isAddingNewItem) {
            const colorsArray = [...currentOptions.colors, ...currentOptions.patterns];
            const defectsArray = [...currentOptions.defects];
            const stainsArray = [...currentOptions.stains];
            const notesText = document.getElementById('modal-notes-input').value.trim();

            // Always add as a new independent item in the cart
            const currentService = allServices.find(s => s.id === selectedServiceId);
            const sName = currentService ? currentService.name : 'Service';

            const isCarpet = checkIfItemIsCarpet(pendingItem);
            const isKiloService = currentService && (currentService.code === 'au_kilo' || currentService.name.toLowerCase().includes('kilo') || selectedServiceId === 4);
            const stdWeightG = pendingItem.standard_weight ? parseFloat(pendingItem.standard_weight) : 1000;
            const stdWeightKg = stdWeightG / 1000;

            if (isCarpet) {
                cart.push({
                    id: pendingItem.id,
                    name: pendingItem.name,
                    service_id: selectedServiceId,
                    service_name: sName,
                    is_carpet: true,
                    is_measured: false,
                    pieces: 1,
                    length: null,
                    width: null,
                    area: null,
                    quantity: 1,
                    unit_price: pendingPrice,
                    total_price: 0,
                    colors: colorsArray,
                    defects: defectsArray,
                    stains: stainsArray,
                    notes: notesText
                });
            } else if (isKiloService) {
                cart.push({
                    id: pendingItem.id,
                    name: pendingItem.name,
                    service_id: selectedServiceId,
                    service_name: sName,
                    standard_weight: stdWeightG,
                    pieces: 1,
                    weight: stdWeightKg,
                    quantity: stdWeightKg,
                    unit_price: pendingPrice,
                    colors: colorsArray,
                    defects: defectsArray,
                    stains: stainsArray,
                    notes: notesText
                });
            } else {
                const piecesPerItem = parseInt(pendingItem.pieces_count) || 1;
                cart.push({
                    id: pendingItem.id,
                    name: pendingItem.name,
                    service_id: selectedServiceId,
                    service_name: sName,
                    pieces_count: piecesPerItem,
                    quantity: 1,
                    pieces: piecesPerItem,
                    unit_price: pendingPrice,
                    colors: colorsArray,
                    defects: defectsArray,
                    stains: stainsArray,
                    notes: notesText
                });
            }

            renderCart();
            updateCartCalculations();
            closePaymentView();
            closeOptionsModal();
            scrollCartToBottom();
        } else if (currentOptionsIndex !== null) {
            // Case B: Edit existing item
            cart[currentOptionsIndex].colors = [...currentOptions.colors, ...currentOptions.patterns];
            cart[currentOptionsIndex].defects = [...currentOptions.defects];
            cart[currentOptionsIndex].stains = [...currentOptions.stains];
            cart[currentOptionsIndex].notes = document.getElementById('modal-notes-input').value.trim();
            
            renderCart();
            updateCartCalculations();
            closeOptionsModal();
        }
    }

    // ================= NEW CLIENT MODAL =================

    function openNewClientModal() {
        document.getElementById('new-client-form').reset();
        document.getElementById('new-client-error').classList.add('hidden');
        document.getElementById('new-client-modal').classList.remove('hidden');
    }

    function closeNewClientModal(reopenSelection = true) {
        document.getElementById('new-client-modal').classList.add('hidden');
        if (isCheckoutFlow && reopenSelection) {
            openClientSelectionModal(true);
        }
    }

    function submitNewClient(e) {
        e.preventDefault();
        
        const name = document.getElementById('new-client-name').value.trim();
        const phone = document.getElementById('new-client-phone').value.trim();
        const discount = document.getElementById('new-client-discount').value;
        const address = document.getElementById('new-client-address').value.trim();
        const remarks = document.getElementById('new-client-remarks').value.trim();

        // RÈGLE : Si le numéro de téléphone n'est pas entré, le client passe directement comme Passager
        if (!phone) {
            clearSelectedClient(); // Active le Client Passager (GUEST)
            closeNewClientModal(false);
            showAppAlert("Numéro de téléphone non renseigné : la commande passe directement sous le Client Passager.", "info", "Client Passager");
            if (isCheckoutFlow) {
                openCheckoutPaymentModal();
            }
            return;
        }

        if (!name) {
            const errBox = document.getElementById('new-client-error');
            errBox.textContent = "Le nom du client est obligatoire.";
            errBox.classList.remove('hidden');
            return;
        }

        fetch('/api/clients', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                name,
                phone,
                discount_percent: discount,
                address,
                remarks
            })
        })
        .then(async res => {
            const data = await res.json();
            return { ok: res.ok, data };
        })
        .then(({ ok, data }) => {
            if (ok && data.success) {
                selectClient(data.client, false);
                closeNewClientModal(false);
                showAppAlert(`Client « ${data.client.name} » enregistré avec succès !`, "success", "Client Enregistré");
                if (isCheckoutFlow) {
                    openCheckoutPaymentModal();
                }
            } else {
                const errBox = document.getElementById('new-client-error');
                let msg = data.message;
                if (data.errors) {
                    const firstKey = Object.keys(data.errors)[0];
                    if (firstKey && data.errors[firstKey][0]) {
                        msg = data.errors[firstKey][0];
                    }
                }
                errBox.textContent = msg || "Erreur lors de la création du client.";
                errBox.classList.remove('hidden');
            }
        })
        .catch(err => {
            const errBox = document.getElementById('new-client-error');
            errBox.textContent = "Erreur de connexion avec le serveur.";
            errBox.classList.remove('hidden');
        });
    }

    // ================= SUBMIT CART ORDER =================

    function submitOrder() {
        if (cart.length === 0) {
            showAppAlert("Le panier est vide. Veuillez ajouter des articles.", "error", "Panier Vide");
            return;
        }

        const clientId = selectedClient.id;
        if (!clientId) {
            showAppAlert("Veuillez associer un client (ex: Client Passage ou client recherché).", "error", "Client manquant");
            return;
        }

        const paidAmount = parseFloat(document.getElementById('paid-amount-input').value) || 0;
        const targetDeliveryDate = document.getElementById('delivery-date-input').value;
        const ticketNumber = document.getElementById('ticket-number-input').value.trim();
        const remarks = document.getElementById('remarks-input').value.trim();

        // Build items payload
        let orderTotalWeight = 0;
        const payloadItems = [];
        cart.forEach(item => {
            const isKilo = item.service_id === 4 || (item.service_name && item.service_name.toLowerCase().includes('kilo'));
            if (isKilo) {
                orderTotalWeight += (item.weight !== undefined && item.weight !== null ? parseFloat(item.weight) : parseFloat(item.quantity));
            }
            if (item.is_carpet) {
                const carpetPieces = parseInt(item.pieces) || 1;
                for (let p = 0; p < carpetPieces; p++) {
                    payloadItems.push({
                        service_id: item.service_id,
                        garment_item_id: item.id,
                        pieces: 1,
                        weight: null,
                        length: p === 0 ? item.length : null,
                        width: p === 0 ? item.width : null,
                        area: p === 0 ? item.area : null,
                        is_measured: p === 0 ? !!item.is_measured : false,
                        quantity: 1,
                        unit_price: item.unit_price,
                        colors: item.colors || [],
                        defects: item.defects || [],
                        stains: item.stains || [],
                        notes: item.notes || null
                    });
                }
            } else {
                const piecesPerItem = parseInt(item.pieces_count) || 1;
                const totalPieces = item.pieces ? parseInt(item.pieces) : Math.round(piecesPerItem * (parseFloat(item.quantity) || 1));
                payloadItems.push({
                    service_id: item.service_id,
                    garment_item_id: item.id,
                    pieces: totalPieces,
                    weight: item.weight !== undefined && item.weight !== null ? parseFloat(item.weight) : null,
                    length: null,
                    width: null,
                    area: null,
                    is_measured: false,
                    quantity: item.quantity,
                    unit_price: item.unit_price,
                    colors: item.colors || [],
                    defects: item.defects || [],
                    stains: item.stains || [],
                    notes: item.notes || null
                });
            }
        });

        const discountType = document.getElementById('discount-type-select').value;
        const discountValue = parseFloat(document.getElementById('discount-percent-input').value) || 0;

        const isExpress = document.getElementById('express-toggle-input').checked;
        const noPrint = document.getElementById('no-print-toggle').checked;

        const body = {
            client_id: clientId,
            ticket_number: ticketNumber,
            discount_type: discountType,
            discount_percent: discountType === 'percent' ? discountValue : 0,
            discount_amount: discountType === 'fixed' ? discountValue : 0,
            paid_amount: paidAmount,
            target_delivery_date: targetDeliveryDate,
            remarks: remarks,
            is_express: isExpress,
            is_wholesale: pricingMode === 'wholesale',
            total_weight: orderTotalWeight > 0 ? parseFloat(orderTotalWeight.toFixed(3)) : null,
            items: payloadItems
        };

        const url = editingOrder ? `/orders/${editingOrder.id}/update` : '/orders';

        // Submit via AJAX
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify(body)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const finishCheckout = () => {
                    const alertMsg = editingOrder ? `Ticket N° ${data.ticket_number} modifié avec succès !` : `Ticket N° ${data.ticket_number} enregistré avec succès !`;
                    const alertTitle = editingOrder ? "Commande Modifiée" : "Commande Enregistrée";

                    showAppAlert(alertMsg, "success", alertTitle, () => {
                        if (editingOrder) {
                            window.location.href = "{{ route('orders.index') }}";
                        }
                    });
                    
                    if (!editingOrder) {
                        // Clear cart
                        cart = [];
                        // Reset express checkbox
                        document.getElementById('express-toggle-input').checked = false;
                        document.getElementById('no-print-toggle').checked = false;
                        renderCart();
                        clearSelectedClient();
                        
                        // Reset ticket number input to next sequential number
                        incrementNextTicketNumber(data.ticket_number);
                        document.getElementById('remarks-input').value = '';
                        document.getElementById('paid-amount-input').value = 0;
                        
                        updateCartCalculations();
                    }
                };

                // Lancer l'impression si l'option "Ne pas imprimer" n'est pas cochée
                if (!noPrint) {
                    getMergedPrinterConfig().then(cfg => {
                        // Si l'impression d'étiquettes est activée et qu'on demande confirmation du nombre
                        if (cfg.autoPrintTags !== false && (cfg.tagPrintMode === 'prompt' || !cfg.tagPrintMode)) {
                            // Imprimer le reçu client d'abord si activé
                            if (cfg.autoPrintReceipt !== false) {
                                printOrder(data.order_id, 'ticket', null, true);
                            }
                            // Calculer le nombre total de pièces dans le panier
                            const defaultPieces = cart.reduce((sum, item) => sum + ((item.pieces || 1) * (item.qty || 1)), 0);
                            // Ouvrir le petit popup compact pour choisir le nombre d'étiquettes
                            promptTagCountAndPrint(data.order_id, defaultPieces, finishCheckout);
                        } else {
                            // Mode automatique ou pas de prompt: imprimer tout directement puis terminer
                            printOrder(data.order_id, 'all', null, true);
                            finishCheckout();
                        }
                    });
                } else {
                    finishCheckout();
                }
            } else {
                showAppAlert(`Erreur : ${data.message}`, "error", "Erreur");
            }
        })
        .catch(err => {
            // Sauvegarde automatique en mode secours hors-ligne si réseau coupé
            if (!navigator.onLine || err.message.includes('Failed to fetch') || err.message.includes('NetworkError')) {
                const offlineUuid = 'offline-' + Date.now() + '-' + Math.random().toString(36).substr(2, 9);
                const offlineOrder = {
                    uuid: offlineUuid,
                    ...body,
                    is_offline: true,
                    created_at: new Date().toISOString()
                };
                
                const queue = JSON.parse(localStorage.getItem('pos_pending_offline_orders') || '[]');
                queue.push(offlineOrder);
                localStorage.setItem('pos_pending_offline_orders', JSON.stringify(queue));

                showAppAlert(`Réseau interrompu : le ticket N° ${body.ticket_number} a été sécurisé localement en MODE SECOURS. Il sera synchronisé automatiquement avec le Cloud dès la reconnexion.`, "info", "Mode Secours Hors-Ligne");

                if (!editingOrder) {
                    cart = [];
                    document.getElementById('express-toggle-input').checked = false;
                    document.getElementById('no-print-toggle').checked = false;
                    renderCart();
                    clearSelectedClient();
                    incrementNextTicketNumber();
                    document.getElementById('remarks-input').value = '';
                    document.getElementById('paid-amount-input').value = 0;
                    updateCartCalculations();
                }
                return;
            }
            showAppAlert(editingOrder ? "Erreur lors de la modification de la commande." : "Erreur lors de l'enregistrement de la commande.", "error", "Erreur");
        });
    }

    // Synchronisation automatique des commandes hors-ligne en arrière-plan
    function syncOfflineOrdersIfAny() {
        if (!navigator.onLine) return;
        const queue = JSON.parse(localStorage.getItem('pos_pending_offline_orders') || '[]');
        if (queue.length === 0) return;

        fetch('/api/pos/sync/orders', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                terminal_code: 'POS-DESKTOP',
                orders: queue
            })
        })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                localStorage.removeItem('pos_pending_offline_orders');
                console.log('Commandes hors-ligne synchronisées avec succès vers le Cloud !');
            }
        })
        .catch(e => console.warn('Synchro en attente:', e));
    }

    window.addEventListener('online', syncOfflineOrdersIfAny);
    setInterval(syncOfflineOrdersIfAny, 30000);
    document.addEventListener('DOMContentLoaded', syncOfflineOrdersIfAny);

    // ================= MODAL ENCAISSEMENT TACTILE (CALCULATRICE / PAVÉ NUMÉRIQUE) =================
    let cpayCurrentAmount = 0;
    let cpayTotalNet = 0;

    window.openCheckoutPaymentModal = function() {
        if (!selectedClient && typeof defaultClient !== 'undefined') {
            selectedClient = { ...defaultClient };
        }

        updateCartCalculations();

        // Calculate total net
        let totalBrut = 0;
        cart.forEach(item => {
            if (item.is_carpet && !item.is_measured) {
                // Not measured
            } else if (item.is_carpet && item.is_measured) {
                totalBrut += item.unit_price * item.area;
            } else {
                totalBrut += item.unit_price * item.quantity;
            }
        });

        const isExpress = document.getElementById('express-toggle-input')?.checked || false;
        if (isExpress) totalBrut = totalBrut * 2;

        const discountInput = document.getElementById('discount-percent-input');
        const discountType = document.getElementById('discount-type-select')?.value || 'fixed';
        let discountValue = parseFloat(discountInput?.value) || 0;
        let discountAmount = 0;
        if (discountType === 'percent') {
            discountAmount = totalBrut * (discountValue / 100);
        } else {
            discountAmount = discountValue;
        }

        cpayTotalNet = Math.max(0, Math.round(totalBrut - discountAmount));

        // Prefill with existing paid-amount-input value, if any, else default to 0
        const existingPaid = parseFloat(document.getElementById('paid-amount-input')?.value) || 0;
        cpayCurrentAmount = existingPaid;

        // Set labels
        const clientName = selectedClient ? selectedClient.name : 'Client Passage';
        const isGuest = !selectedClient || !selectedClient.id || selectedClient.id === defaultClient.id;
        const ticketBadge = document.getElementById('cpay-ticket-badge');
        const clientNameElem = document.getElementById('cpay-client-name');
        const totalNetElem = document.getElementById('cpay-total-net');
        
        if (ticketBadge) {
            if (editingOrder && editingOrder.ticket_number) {
                ticketBadge.textContent = `#${editingOrder.ticket_number}`;
                ticketBadge.className = "text-amber-400 font-mono text-[11px] px-1.5 py-0.5 rounded bg-amber-950/80 border border-amber-500/30";
            } else {
                ticketBadge.textContent = "N° à la validation";
                ticketBadge.className = "text-emerald-400 font-mono text-[10px] px-1.5 py-0.5 rounded bg-emerald-950/80 border border-emerald-500/30";
            }
        }
        if (clientNameElem) {
            clientNameElem.textContent = isGuest ? `${clientName} (Passager)` : clientName;
        }
        if (totalNetElem) totalNetElem.textContent = `${cpayTotalNet} DA`;

        cpayRefreshDisplay();

        const modal = document.getElementById('checkout-payment-modal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.style.setProperty('display', 'flex', 'important');
        }
    };

    window.closeCheckoutPaymentModal = function() {
        const modal = document.getElementById('checkout-payment-modal');
        if (modal) {
            modal.classList.add('hidden');
            modal.style.setProperty('display', 'none', 'important');
        }
        isCheckoutFlow = false;
    };

    window.cpayPressKey = function(digit) {
        let str = cpayCurrentAmount.toString();
        if (str === '0') {
            str = digit.toString();
        } else {
            if (str.length < 9) {
                str += digit.toString();
            }
        }
        cpayCurrentAmount = parseInt(str) || 0;
        cpayRefreshDisplay();
    };

    window.cpayBackspace = function() {
        let str = cpayCurrentAmount.toString();
        if (str.length <= 1) {
            cpayCurrentAmount = 0;
        } else {
            str = str.slice(0, -1);
            cpayCurrentAmount = parseInt(str) || 0;
        }
        cpayRefreshDisplay();
    };

    window.cpayClear = function() {
        cpayCurrentAmount = 0;
        cpayRefreshDisplay();
    };

    window.cpaySetPreset = function(preset) {
        if (preset === 'exact') {
            cpayCurrentAmount = cpayTotalNet;
        } else {
            cpayCurrentAmount = parseInt(preset) || 0;
        }
        cpayRefreshDisplay();
    };

    window.cpayAddAmount = function(amount) {
        cpayCurrentAmount = (cpayCurrentAmount || 0) + amount;
        cpayRefreshDisplay();
    };

    function cpayRefreshDisplay() {
        const inputElem = document.getElementById('cpay-input-value');
        if (inputElem) {
            inputElem.value = cpayCurrentAmount;
        }
        const paidDisplay = document.getElementById('cpay-paid-display');
        if (paidDisplay) paidDisplay.textContent = `${cpayCurrentAmount} DA`;

        const diff = cpayTotalNet - cpayCurrentAmount;
        const changeBox = document.getElementById('cpay-change-box');
        const partialBox = document.getElementById('cpay-partial-box');
        const fullBox = document.getElementById('cpay-full-box');
        const balanceElem = document.getElementById('cpay-balance-display');
        const submitLabel = document.getElementById('cpay-submit-btn-label');

        if (diff > 0) {
            // Remaining balance
            if (balanceElem) {
                balanceElem.textContent = `${diff} DA`;
                balanceElem.className = 'text-sm font-black text-amber-400 font-mono';
            }
            if (partialBox) {
                partialBox.classList.remove('hidden');
                const pVal = document.getElementById('cpay-partial-val');
                if (pVal) pVal.textContent = `${diff} DA`;
            }
            if (changeBox) changeBox.classList.add('hidden');
            if (fullBox) fullBox.classList.add('hidden');

            if (submitLabel) {
                if (cpayCurrentAmount > 0) {
                    submitLabel.textContent = `Valider avec acompte de ${cpayCurrentAmount} DA (Solde: ${diff} DA)`;
                } else {
                    submitLabel.textContent = `Valider sans acompte (Solde: ${diff} DA)`;
                }
            }
        } else if (diff === 0) {
            // Fully paid
            if (balanceElem) {
                balanceElem.textContent = `0 DA`;
                balanceElem.className = 'text-sm font-black text-emerald-400 font-mono';
            }
            if (partialBox) partialBox.classList.add('hidden');
            if (changeBox) changeBox.classList.add('hidden');
            if (fullBox) fullBox.classList.remove('hidden');
            if (submitLabel) submitLabel.textContent = `Valider & Imprimer (Totalité ${cpayTotalNet} DA)`;
        } else {
            // Overpaid (change to return)
            const change = Math.abs(diff);
            if (balanceElem) {
                balanceElem.textContent = `0 DA`;
                balanceElem.className = 'text-sm font-black text-emerald-400 font-mono';
            }
            if (partialBox) partialBox.classList.add('hidden');
            if (fullBox) fullBox.classList.add('hidden');
            if (changeBox) {
                changeBox.classList.remove('hidden');
                const cVal = document.getElementById('cpay-change-val');
                if (cVal) cVal.textContent = `${change} DA`;
            }
            if (submitLabel) submitLabel.textContent = `Valider & Imprimer (Rendre: ${change} DA)`;
        }
    }

    window.cpayConfirmAndSubmit = function() {
        if (!cart || cart.length === 0) {
            showAppAlert("Le panier est vide. Veuillez ajouter des articles avant de valider la commande.", "error", "Panier Vide");
            return;
        }

        const clientId = selectedClient ? selectedClient.id : null;
        if (!clientId) {
            showAppAlert("Veuillez associer un client (ex: Client Passage ou client recherché).", "error", "Client manquant");
            return;
        }

        // Store actual payment up to net total (since any surplus is returned as change)
        const actualPaidToStore = Math.min(cpayCurrentAmount, cpayTotalNet);
        const paidInput = document.getElementById('paid-amount-input');
        if (paidInput) {
            paidInput.value = actualPaidToStore;
        }

        updateCartCalculations();
        closeCheckoutPaymentModal();

        // Submit order via AJAX & automatically trigger dual-printing
        submitOrder();
    };

    // Keyboard support for client selection & payment modals
    document.addEventListener('keydown', function(e) {
        const detailsModal = document.getElementById('billing-expanded-view');
        if (detailsModal && !detailsModal.classList.contains('hidden')) {
            if (e.key === 'Escape') {
                e.preventDefault();
                closePaymentView();
                return;
            }
        }

        const clientModal = document.getElementById('client-select-modal');
        if (clientModal && !clientModal.classList.contains('hidden')) {
            if (e.key === 'Escape') {
                e.preventDefault();
                closeClientSelectionModal();
                isCheckoutFlow = false;
                return;
            } else if (e.key === 'Enter') {
                const searchInput = document.getElementById('client-search-input');
                if (document.activeElement === searchInput) {
                    const firstBtn = document.querySelector('#client-select-results button');
                    if (firstBtn) {
                        e.preventDefault();
                        firstBtn.click();
                        return;
                    } else if (!searchInput.value.trim()) {
                        e.preventDefault();
                        confirmCurrentClientAndProceed();
                        return;
                    }
                }
            }
        }

        const modal = document.getElementById('checkout-payment-modal');
        if (!modal || modal.classList.contains('hidden') || modal.style.display === 'none') {
            return;
        }
        if (e.key >= '0' && e.key <= '9') {
            e.preventDefault();
            cpayPressKey(e.key);
        } else if (e.key === 'Backspace') {
            e.preventDefault();
            cpayBackspace();
        } else if (e.key === 'Escape') {
            e.preventDefault();
            closeCheckoutPaymentModal();
        } else if (e.key === 'Enter') {
            e.preventDefault();
            cpayConfirmAndSubmit();
        }
    });

</script>
@endsection
