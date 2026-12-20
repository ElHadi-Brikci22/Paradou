@extends('layouts.app')

@section('title', 'Suivi des Commandes')

@section('styles')
<style>
    .status-badge-pending {
        background-color: rgba(245, 158, 11, 0.1);
        color: rgb(245, 158, 11);
        border: 1px solid rgba(245, 158, 11, 0.2);
    }
    .status-badge-ready {
        background-color: rgba(16, 185, 129, 0.1);
        color: rgb(16, 185, 129);
        border: 1px solid rgba(16, 185, 129, 0.2);
    }
    .status-badge-partially_delivered {
        background-color: rgba(168, 85, 247, 0.1);
        color: rgb(168, 85, 247);
        border: 1px solid rgba(168, 85, 247, 0.2);
    }
    .status-badge-delivered {
        background-color: rgba(59, 130, 246, 0.1);
        color: rgb(59, 130, 246);
        border: 1px solid rgba(59, 130, 246, 0.2);
    }
    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(0.8);
        cursor: pointer;
        opacity: 0.7;
    }
    input[type="date"]::-webkit-calendar-picker-indicator:hover {
        opacity: 1;
    }
    #order-search-suggestions {
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5), 0 8px 10px -6px rgba(0, 0, 0, 0.5);
    }
    .theme-light #order-search-suggestions {
        background-color: #ffffff !important;
        border-color: #cbd5e1 !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
    }
    .theme-light #order-search-suggestions .bg-slate-800\/90,
    .theme-light #order-search-suggestions .bg-slate-950\/90 {
        background-color: #f8fafc !important;
        border-color: #e2e8f0 !important;
    }
    .theme-light #order-search-suggestions .order-suggestion-item:hover {
        background-color: #f1f5f9 !important;
    }
    .theme-light #order-search-suggestions .text-white,
    .theme-light #order-search-suggestions .text-slate-200 {
        color: #0f172a !important;
    }
    .theme-light .order-service-badge {
        background-color: #eef2ff !important;
        color: #4338ca !important;
        border-color: #c7d2fe !important;
    }
</style>
@endsection

@section('content')
<div class="flex-1 flex flex-col min-w-0 bg-slate-900 overflow-hidden">
    <!-- Filters & Search sub-bar -->
    <div class="bg-slate-800/40 p-4 border-b border-slate-700/50 shrink-0 flex flex-col lg:flex-row gap-3 items-stretch lg:items-center justify-between">
        <!-- Status Tabs -->
        <div class="flex gap-2 w-full lg:w-auto overflow-x-auto pb-2 lg:pb-0 no-scrollbar">
            <a href="{{ route('orders.index', ['status' => 'all', 'search' => $search, 'service_id' => $serviceId, 'start_date' => $startDate, 'end_date' => $endDate]) }}" 
               class="order-status-tab-link px-4 py-2 rounded-lg text-xs font-semibold font-display tracking-wide transition-colors shrink-0 {{ $status === 'all' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/10' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                Toutes les commandes
            </a>
            <a href="{{ route('orders.index', ['status' => 'express', 'search' => $search, 'service_id' => $serviceId, 'start_date' => $startDate, 'end_date' => $endDate]) }}" 
               class="order-status-tab-link px-4 py-2 rounded-lg text-xs font-semibold font-display tracking-wide transition-colors shrink-0 {{ $status === 'express' ? 'bg-rose-600 text-white shadow-md shadow-rose-600/10' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                ⚡ Express
            </a>
            <a href="{{ route('orders.index', ['status' => 'pending', 'search' => $search, 'service_id' => $serviceId, 'start_date' => $startDate, 'end_date' => $endDate]) }}" 
               class="order-status-tab-link px-4 py-2 rounded-lg text-xs font-semibold font-display tracking-wide transition-colors shrink-0 {{ $status === 'pending' ? 'bg-amber-500 text-slate-950 shadow-md shadow-amber-500/10' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                En préparation
            </a>
            <a href="{{ route('orders.index', ['status' => 'ready', 'search' => $search, 'service_id' => $serviceId, 'start_date' => $startDate, 'end_date' => $endDate]) }}" 
               class="order-status-tab-link px-4 py-2 rounded-lg text-xs font-semibold font-display tracking-wide transition-colors shrink-0 {{ $status === 'ready' ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/10' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                Prêtes pour retrait
            </a>
            <a href="{{ route('orders.index', ['status' => 'partially_delivered', 'search' => $search, 'service_id' => $serviceId, 'start_date' => $startDate, 'end_date' => $endDate]) }}" 
               class="order-status-tab-link px-4 py-2 rounded-lg text-xs font-semibold font-display tracking-wide transition-colors shrink-0 {{ $status === 'partially_delivered' ? 'bg-purple-600 text-white shadow-md shadow-purple-600/10' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                Partiellement livrées
            </a>
            <a href="{{ route('orders.index', ['status' => 'delivered', 'search' => $search, 'service_id' => $serviceId, 'start_date' => $startDate, 'end_date' => $endDate]) }}" 
               class="order-status-tab-link px-4 py-2 rounded-lg text-xs font-semibold font-display tracking-wide transition-colors shrink-0 {{ $status === 'delivered' ? 'bg-blue-600 text-white shadow-md shadow-blue-600/10' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                Livrées / Clôturées
            </a>
            <a href="{{ route('orders.index', ['status' => 'credit', 'search' => $search, 'service_id' => $serviceId, 'start_date' => $startDate, 'end_date' => $endDate]) }}" 
               class="order-status-tab-link px-4 py-2 rounded-lg text-xs font-semibold font-display tracking-wide transition-colors shrink-0 flex items-center space-x-1.5 {{ $status === 'credit' ? 'bg-amber-600 text-white shadow-md shadow-amber-600/10' : 'bg-slate-800 text-amber-400 hover:bg-slate-700' }}">
                <span>💳 Livrées à Crédit</span>
            </a>
        </div>

        <!-- Search & Date Filter Form -->
        <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto justify-end items-stretch sm:items-center">
            <form method="GET" action="{{ route('orders.index') }}" class="flex flex-col sm:flex-row gap-2 shrink-0 items-stretch sm:items-center">
                <input type="hidden" name="status" value="{{ $status }}">
                
                <!-- Date range button & dropdown -->
                <div class="relative shrink-0">
                    <button type="button" id="date-filter-toggle" class="bg-slate-900 border border-slate-700 hover:bg-slate-800/80 rounded-lg p-2 text-xs text-slate-200 font-semibold transition-all flex items-center justify-center space-x-1.5 cursor-pointer" title="{{ ($startDate || $endDate) ? 'Filtre date actif' : 'Filtrer par date' }}">
                        <svg class="h-4 w-4 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        @if($startDate || $endDate)
                            <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                        @endif
                    </button>

                    <!-- Dropdown calendar popover -->
                    <div id="date-filter-dropdown" class="hidden absolute right-0 mt-2 bg-slate-800 border border-slate-700 rounded-xl p-4 shadow-2xl z-30 w-72 space-y-3">
                        <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Filtrer par date de dépôt</h4>
                        <div class="space-y-3">
                            <div class="flex flex-col space-y-1">
                                <label class="text-[10px] text-slate-400 font-bold">Du (Date début) :</label>
                                <input type="date" name="start_date" id="start-date-picker" value="{{ $startDate }}" 
                                       class="bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500 w-full cursor-pointer">
                            </div>
                            <div class="flex flex-col space-y-1">
                                <label class="text-[10px] text-slate-400 font-bold">Au (Date fin) :</label>
                                <input type="date" name="end_date" id="end-date-picker" value="{{ $endDate }}" 
                                       class="bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500 w-full cursor-pointer">
                            </div>
                        </div>
                        <div class="flex justify-between items-center pt-2.5 border-t border-slate-700/60">
                            @if($startDate || $endDate)
                                <a href="{{ route('orders.index', ['status' => $status, 'search' => $search, 'service_id' => $serviceId]) }}" class="text-[10px] text-rose-400 hover:text-rose-300 font-semibold cursor-pointer">
                                    Effacer
                                </a>
                            @else
                                <span></span>
                            @endif
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white text-[10px] font-bold px-3.5 py-1.5 rounded-lg shadow-md transition-colors cursor-pointer">
                                Appliquer
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Service Filter Dropdown -->
                <div class="relative shrink-0">
                    <select name="service_id" id="order-service-filter"
                            class="w-full sm:w-44 bg-slate-900 border border-slate-700 hover:border-slate-600 rounded-lg px-2.5 py-2 text-xs text-slate-200 font-semibold focus:outline-none focus:border-indigo-500 transition-all cursor-pointer"
                            title="Filtrer par service">
                        <option value="">Tous les services</option>
                        @foreach($services as $srv)
                            <option value="{{ $srv->id }}" {{ (string)$serviceId === (string)$srv->id ? 'selected' : '' }}>
                                {{ $srv->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Text Search with Instant Live Search & Suggestions -->
                <div class="relative w-full sm:w-64 md:w-72" id="order-search-container">
                    <input type="text" id="order-live-search" name="search" value="{{ $search }}" 
                           placeholder="Ticket, client, tél, article, service..." 
                           autocomplete="off"
                           class="w-full bg-slate-900 border border-slate-700 rounded-lg pl-3 pr-14 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500 transition-all shadow-inner">
                    
                    <!-- Search spinner indicator -->
                    <span id="order-search-spinner" class="hidden absolute right-8 top-2.5 text-indigo-400 animate-spin text-xs">⟳</span>

                    <!-- Clear search button -->
                    <button type="button" id="order-search-clear-btn" onclick="clearLiveOrderSearch()" 
                            class="{{ empty($search) ? 'hidden' : '' }} absolute right-8 top-2 text-slate-400 hover:text-rose-400 transition-colors p-1 cursor-pointer" 
                            title="Effacer la recherche">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <button type="submit" class="absolute right-2.5 top-2.5 text-slate-500 hover:text-slate-300">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>

                    <!-- Instant Suggestion Dropdown Panel -->
                    <div id="order-search-suggestions" 
                         class="hidden absolute right-0 top-full mt-1.5 w-[380px] sm:w-[440px] max-w-[94vw] bg-slate-900/95 backdrop-blur-md border border-slate-700/80 rounded-xl shadow-2xl z-50 overflow-hidden flex flex-col">
                        <div class="px-3.5 py-2 bg-slate-800/90 border-b border-slate-700/60 flex items-center justify-between text-[11px] text-slate-400 select-none">
                            <span class="font-bold uppercase tracking-wider flex items-center gap-1.5 text-indigo-400">
                                <span>⚡ Suggestions instantanées</span>
                            </span>
                            <span id="order-suggestions-count-badge" class="font-mono text-[10px] bg-indigo-500/10 text-indigo-300 border border-indigo-500/20 px-2 py-0.5 rounded-full font-bold">0 résultat</span>
                        </div>
                        <div id="order-suggestions-list" class="max-h-[340px] overflow-y-auto divide-y divide-slate-800/60 no-scrollbar">
                            <!-- Populated dynamically via JS -->
                        </div>
                        <div class="px-3.5 py-1.5 bg-slate-950/90 border-t border-slate-800/80 text-[10px] text-slate-400 flex items-center justify-between select-none">
                            <span>💡 Cliquez sur un ticket pour l'ouvrir immédiatement</span>
                            <span class="font-mono text-[9px] text-slate-500">Échap pour masquer</span>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Orders Table (Scrollable container) -->
    <div class="flex-1 overflow-y-auto p-6" id="orders-container-wrapper">
        <!-- Empty State Container -->
        <div id="orders-empty-state" class="{{ $orders->isEmpty() ? '' : 'hidden' }} flex flex-col items-center justify-center h-full text-slate-500 py-12">
            <svg class="h-16 w-16 mb-4 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
            </svg>
            <p class="font-display font-medium text-lg">Aucun ticket trouvé</p>
            <p class="text-xs">Essayez d'élargir vos filtres ou termes de recherche.</p>
        </div>

        <!-- Table & Results Wrapper -->
        <div id="orders-table-wrapper" class="{{ $orders->isEmpty() ? 'hidden' : '' }}">
            @if(auth()->user()->role === 'admin')
                <!-- Bulk Action Panel -->
                <div id="bulk-action-panel" class="hidden mb-4 p-4 bg-rose-500/10 border border-rose-500/20 rounded-xl flex items-center justify-between transition-all">
                    <div class="flex items-center space-x-2 text-rose-400 text-xs font-semibold">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span id="bulk-selected-count">0 commande(s) sélectionnée(s)</span>
                    </div>
                    <button onclick="bulkDeleteOrders()" class="px-4 py-2 bg-rose-600 hover:bg-rose-500 active:translate-y-0.5 transition-all text-white font-bold rounded-lg text-xs flex items-center space-x-1.5 cursor-pointer shadow-lg shadow-rose-600/10">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        <span>Supprimer la sélection</span>
                    </button>
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-800 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            @if(auth()->user()->role === 'admin')
                                <th class="py-3 px-4 w-10">
                                    <input type="checkbox" id="select-all-orders" class="rounded border-slate-700 bg-slate-900 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                                </th>
                            @endif
                            <th class="py-3 px-4">Ticket</th>
                            <th class="py-3 px-4">Client</th>
                            <th class="py-3 px-4">Date dépôt</th>
                            <th class="py-3 px-4 font-semibold text-slate-300">Livraison Prévue</th>
                            <th class="py-3 px-4">Total Net</th>
                            <th class="py-3 px-4">Acompte / Solde</th>
                            <th class="py-3 px-4 text-center">Statut</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="orders-table-body" class="divide-y divide-slate-800/50 text-xs">
                        @foreach($orders as $order)
                            <tr onclick="handleOrderRowClick(event, {{ $order->id }})" class="hover:bg-slate-800/40 transition-colors cursor-pointer group">
                                @if(auth()->user()->role === 'admin')
                                    <td class="py-3.5 px-4 w-10">
                                        <input type="checkbox" class="order-checkbox rounded border-slate-700 bg-slate-900 text-indigo-600 focus:ring-indigo-500 cursor-pointer" value="{{ $order->id }}">
                                    </td>
                                @endif
                                <td class="py-3.5 px-4 font-mono font-bold text-slate-200 group-hover:text-indigo-400 transition-colors">
                                    #{{ $order->ticket_number }}
                                    @if($order->is_wholesale || str_starts_with(strtoupper($order->ticket_number), 'GR-'))
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[9px] font-black bg-amber-500/15 text-amber-300 border border-amber-500/30 uppercase tracking-wider ml-1">Gros</span>
                                    @endif
                                    @if($order->is_express)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[9px] font-black bg-rose-500/10 text-rose-400 border border-rose-500/20 animate-pulse uppercase tracking-wider ml-1">Express</span>
                                    @endif
                                    @php
                                        $orderServices = $order->orderItems->pluck('service.name')->filter()->unique()->values();
                                    @endphp
                                    @if($orderServices->isNotEmpty())
                                        <div class="flex flex-wrap gap-1 mt-1 font-sans">
                                            @foreach($orderServices as $srvName)
                                                <span class="order-service-badge inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-semibold bg-indigo-500/10 text-indigo-300 border border-indigo-500/20">
                                                    {{ $srvName }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-white group-hover:text-indigo-200 transition-colors">{{ $order->client ? $order->client->name : 'Client' }}</div>
                                    <div class="text-[10px] text-slate-400 font-mono">Code: {{ $order->client ? $order->client->code : '' }} {{ ($order->client && $order->client->phone) ? ' | Tél: '.$order->client->phone : '' }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-slate-300">{{ $order->order_date ? $order->order_date->format('d/m/Y H:i') : '' }}</td>
                                <td class="py-3.5 px-4 font-bold text-indigo-300">{{ $order->target_delivery_date ? $order->target_delivery_date->format('d/m/Y') : '' }}</td>
                                <td class="py-3.5 px-4 font-bold text-slate-100 font-mono"><span id="order-total-{{ $order->id }}">{{ number_format($order->total_amount, 0, '.', '') }}</span> DA</td>
                                <td class="py-3.5 px-4">
                                    <div class="text-slate-300 font-mono">Payé: <span id="order-paid-{{ $order->id }}">{{ number_format($order->paid_amount, 0, '.', '') }}</span> DA</div>
                                    <div class="font-bold font-mono">
                                        Solde: <span id="order-balance-{{ $order->id }}" class="{{ $order->balance_amount > 0 ? 'text-amber-500' : 'text-emerald-500' }}">{{ number_format($order->balance_amount, 0, '.', '') }}</span> DA
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span id="order-status-badge-{{ $order->id }}" class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider status-badge-{{ $order->status }}">
                                        @if($order->status === 'pending')
                                            En cours
                                        @elseif($order->status === 'ready')
                                            Prêt
                                        @elseif($order->status === 'partially_delivered')
                                            Livr. Partielle
                                        @else
                                            Livré
                                        @endif
                                    </span>
                                    @if(in_array($order->status, ['delivered', 'partially_delivered']) && $order->balance_amount > 0)
                                        <div class="mt-1">
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/30">
                                                Crédit ({{ number_format($order->balance_amount, 0, '.', '') }} DA)
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right flex items-center justify-end space-x-2">
                                    @if(auth()->user()->role === 'admin' && $order->status === 'pending')
                                        <a href="{{ route('checkout.index', ['order_id' => $order->id]) }}" 
                                           class="bg-slate-800 hover:bg-slate-700 text-amber-500 hover:text-amber-400 p-1.5 rounded-lg border border-slate-700 transition-all cursor-pointer" title="Modifier la commande">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                    @endif
                                    @if(auth()->user()->role === 'admin')
                                        <button onclick="deleteOrder({{ $order->id }}, '{{ $order->ticket_number }}')" 
                                                class="bg-slate-800 hover:bg-slate-700 text-rose-500 hover:text-rose-400 p-1.5 rounded-lg border border-slate-700 transition-all cursor-pointer" title="Supprimer la commande">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    @endif
                                    <button type="button" 
                                            onclick="event.stopPropagation(); openTicketPreview({{ $order->id }}, '{{ $order->ticket_number }}')" 
                                            class="bg-slate-800 hover:bg-slate-700 text-sky-400 hover:text-sky-300 p-1.5 rounded-lg border border-slate-700 transition-all cursor-pointer shadow-sm" title="Aperçu du Ticket (Reçu / Cintre)">
                                        <svg class="h-4 w-4 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                    <button onclick="printOrder({{ $order->id }}, 'ticket')" 
                                             class="bg-slate-800 hover:bg-slate-700 text-indigo-400 hover:text-indigo-300 p-1.5 rounded-lg border border-slate-700 transition-all cursor-pointer" title="Imprimer Reçu Client">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                        </svg>
                                    </button>
                                    <button onclick="printOrder({{ $order->id }}, 'tags')" 
                                             class="bg-slate-800 hover:bg-slate-700 text-amber-500 hover:text-amber-400 p-1.5 rounded-lg border border-slate-700 transition-all cursor-pointer" title="Imprimer Étiquettes Cintres">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M6 20h12a2 2 0 002-2V9a2 2 0 00-2-2H6a2 2 0 00-2 2v9a2 2 0 002 2z" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination links -->
            <div id="orders-pagination-container" class="mt-6">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</div>

@include('orders.partials.order-detail-modal')

@include('orders.partials.delivery-payment-modal')

@include('orders.partials.carpet-measure-modal')

<!-- ================= TOAST NOTIFICATION CONTAINER (Top Right) ================= -->
<div id="toast-container" class="fixed top-20 right-6 space-y-3 w-80 pointer-events-none" style="z-index: 99999;">
    <!-- Populated by JS alerts -->
</div>
@endsection

@section('scripts')
<script>
    // In-memory cache of orders for instant, dynamic updates
    const ordersMap = {};
    @if(isset($orders))
        const initialOrders = @json($orders->items());
        initialOrders.forEach(o => {
            ordersMap[o.id] = o;
        });
    @endif

    let currentOrder = null;
    let modalItemsState = {};

    function formatDateTime(dtStr) {
        if (!dtStr) return '';
        try {
            const d = new Date(dtStr);
            if (isNaN(d.getTime())) return dtStr;
            const day = String(d.getDate()).padStart(2, '0');
            const month = String(d.getMonth() + 1).padStart(2, '0');
            const year = d.getFullYear();
            const hours = String(d.getHours()).padStart(2, '0');
            const minutes = String(d.getMinutes()).padStart(2, '0');
            return `${day}/${month}/${year} à ${hours}:${minutes}`;
        } catch (e) {
            return dtStr;
        }
    }

    function handleOrderRowClick(event, orderRef) {
        // Ignorer le clic si l'utilisateur a cliqué sur un bouton, un lien ou une case à cocher
        if (event.target.closest('button, a, input, select')) {
            return;
        }
        openOrderDetailModal(orderRef);
    }

    function openOrderDetailModal(orderRef) {
        let order = (typeof orderRef === 'object' && orderRef !== null) ? orderRef : ordersMap[orderRef];
        if (!order) return;
        currentOrder = order;
        modalItemsState = {};

        @if(auth()->user()->role === 'admin')
        const editLink = document.getElementById('modal-edit-order-link');
        if (editLink) {
            if (order.status === 'pending' || order.status === 'partially_delivered') {
                editLink.href = `{{ route('checkout.index') }}?order_id=${order.id}`;
                editLink.classList.remove('hidden');
            } else {
                editLink.classList.add('hidden');
            }
        }
        @endif

        // Set text values
        document.getElementById('modal-ticket-no').textContent = order.ticket_number;
        document.getElementById('modal-client-name').textContent = order.client ? order.client.name : '';
        document.getElementById('modal-total-amount').textContent = `${parseFloat(order.total_amount).toFixed(0)} DA`;
        document.getElementById('modal-paid-amount').textContent = `${parseFloat(order.paid_amount).toFixed(0)} DA`;
        
        const balance = parseFloat(order.balance_amount);
        document.getElementById('modal-balance-amount').textContent = `${balance.toFixed(0)} DA`;
        
        const weightBanner = document.getElementById('modal-order-weight-banner');
        if (order.total_weight && parseFloat(order.total_weight) > 0) {
            if (weightBanner) {
                weightBanner.classList.remove('hidden');
                document.getElementById('modal-order-weight-value').textContent = `${parseFloat(order.total_weight).toFixed(2)} kg (${Math.round(parseFloat(order.total_weight) * 1000)} g)`;
            }
        } else {
            if (weightBanner) weightBanner.classList.add('hidden');
        }
        
        const items = order.order_items || [];

        // Initialize local preparation state for each item
        items.forEach(item => {
            if (item.is_delivered) {
                modalItemsState[item.id] = true;
            } else {
                modalItemsState[item.id] = !!item.is_ready;
            }
        });

        // Render items inside ticket
        const itemsBox = document.getElementById('modal-items-container');
        itemsBox.innerHTML = '';

        const totalArticlesPieces = items.reduce((sum, i) => {
            const isKilo = i.service_id === 4 || (i.service && i.service.name && i.service.name.toLowerCase().includes('kilo'));
            if (isKilo) return sum + (i.pieces || 1);
            return sum + (i.pieces || 1);
        }, 0);
        const countBadge = document.getElementById('modal-articles-total-count');
        if (countBadge) {
            countBadge.textContent = `${totalArticlesPieces} ${totalArticlesPieces > 1 ? 'articles' : 'article'}`;
        }

        items.forEach(item => {
            const itemId = item.id;
            const isItemDelivered = !!item.is_delivered;
            const isReady = !!modalItemsState[itemId];

            const row = document.createElement('div');
            row.className = `flex items-center justify-between p-3 rounded-xl border transition-all ${
                isItemDelivered 
                    ? 'bg-blue-950/20 border-blue-500/20' 
                    : 'bg-slate-900/40 border-slate-700/40 hover:border-slate-600'
            }`;

            // Left side (icon/checkbox + description)
            const left = document.createElement('div');
            left.className = "flex items-start space-x-3";

            let checkbox;
            if (isItemDelivered) {
                // Delivered icon (locked)
                checkbox = document.createElement('div');
                checkbox.className = "h-6 w-6 rounded-md bg-blue-500/20 border border-blue-500/40 text-blue-400 flex items-center justify-center shrink-0 mt-0.5";
                checkbox.innerHTML = `
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                `;
            } else {
                // Interactive checkbox button
                checkbox = document.createElement('button');
                checkbox.type = 'button';
                checkbox.id = `modal-item-chk-${itemId}`;
                checkbox.className = `h-6 w-6 rounded-md border flex items-center justify-center transition-all cursor-pointer shrink-0 mt-0.5 ${
                    isReady ? 'bg-emerald-600 border-emerald-500 text-white' : 'border-slate-600 bg-slate-900 hover:border-slate-400'
                }`;
                checkbox.innerHTML = isReady ? `
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                ` : '';
            }

            left.appendChild(checkbox);

            const details = document.createElement('div');
            
            const titleLine = document.createElement('div');
            titleLine.className = "flex items-center space-x-2 flex-wrap gap-y-1";
            
            const garment = item.garment_item || item.garmentItem || {};
            const srv = item.service || {};

            const gName = (garment.name || '').toLowerCase();
            const isExcludedCarpet = gName.includes('lit') || gName.includes('bain') || gName.includes('prier') || gName.includes('prière') || gName.includes('decent') || gName.includes('descend') || (garment.unit_type === 'piece' && !garment.is_carpet);

            const isCarpet = !isExcludedCarpet && (
                             (garment.is_carpet) || 
                             (garment.unit_type === 'm2') || 
                             (garment.name && garment.name.toLowerCase().includes('tapis')) ||
                             (garment.name && garment.name.toLowerCase().includes('m²')) ||
                             (item.area !== null && item.area !== undefined && item.area !== ''));

            const isKiloItem = item.service_id === 4 || (srv.name && srv.name.toLowerCase().includes('kilo'));

            const qty = document.createElement('span');
            qty.className = "text-xs font-black text-indigo-400 font-mono";
            if (isKiloItem) {
                const piecesStr = item.pieces ? `${item.pieces} pcs ` : '';
                qty.textContent = `${piecesStr}(${parseFloat(item.quantity).toFixed(2)} kg)`;
            } else if (isCarpet) {
                qty.textContent = `${item.pieces || 1} pc`;
            } else {
                qty.textContent = `${parseFloat(item.quantity)}x`;
            }
            
            const name = document.createElement('span');
            name.className = `text-xs font-bold uppercase ${isItemDelivered ? 'text-slate-300' : 'text-slate-100'}`;
            name.textContent = garment.name || 'Article';

            const serviceBadge = document.createElement('span');
            serviceBadge.className = "text-[9px] bg-slate-800 text-slate-400 font-bold px-1.5 py-0.2 rounded uppercase";
            serviceBadge.textContent = srv.name || '';

            titleLine.appendChild(qty);
            titleLine.appendChild(name);
            titleLine.appendChild(serviceBadge);
            details.appendChild(titleLine);

            // Display colors, defects, stains choice
            const optionString = [];
            if (item.colors && item.colors.length > 0) optionString.push(`Couleurs: ${item.colors.join('/')}`);
            if (item.defects && item.defects.length > 0) optionString.push(`Défauts: ${item.defects.join('/')}`);
            if (item.stains && item.stains.length > 0) optionString.push(`Taches: ${item.stains.join('/')}`);
            if (item.notes) optionString.push(`Note: ${item.notes}`);

            if (optionString.length > 0) {
                const optText = document.createElement('div');
                optText.className = "text-[10px] text-amber-500 font-medium mt-0.5";
                optText.textContent = optionString.join(' | ');
                details.appendChild(optText);
            }

            // If DELIVERED: Show delivery date clearly on its line!
            if (isItemDelivered && item.delivered_at) {
                const deliveryDateBadge = document.createElement('div');
                deliveryDateBadge.className = "inline-flex items-center space-x-1.5 px-2 py-0.5 mt-1 rounded text-[10px] font-bold bg-blue-500/10 text-blue-300 border border-blue-500/20";
                deliveryDateBadge.innerHTML = `
                    <svg class="h-3 w-3 text-blue-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                    </svg>
                    <span>Livré le ${formatDateTime(item.delivered_at)}</span>
                `;
                details.appendChild(deliveryDateBadge);
            }

            // Carpet Dimensions or Pending Measurement Badge
            if (isCarpet) {
                const carpetInfo = document.createElement('div');
                if (item.is_measured && item.area) {
                    carpetInfo.className = "inline-flex items-center space-x-1.5 px-2 py-0.5 mt-1 rounded text-[10px] font-bold bg-amber-500/10 text-amber-300 border border-amber-500/20";
                    carpetInfo.innerHTML = `
                        <span>📏 ${item.length}m × ${item.width}m = ${item.area} m² (${parseFloat(item.unit_price).toFixed(0)} DA/m²)</span>
                        ${!isItemDelivered ? `<button type="button" onclick="event.stopPropagation(); openCarpetMeasureModal(${item.id})" class="text-indigo-400 hover:text-indigo-300 underline ml-1.5 cursor-pointer font-bold">Modifier</button>` : ''}
                    `;
                } else {
                    carpetInfo.className = "inline-flex items-center space-x-1.5 px-2 py-0.5 mt-1 rounded text-[10px] font-bold bg-amber-500/20 text-amber-400 border border-amber-500/30";
                    carpetInfo.innerHTML = `
                        <span>⚠️ Métrage en attente (${parseFloat(item.unit_price).toFixed(0)} DA/m²)</span>
                    `;
                }
                details.appendChild(carpetInfo);
            }

            left.appendChild(details);
            row.appendChild(left);

            // Right container (price + action button / delivered badge)
            const rightSide = document.createElement('div');
            rightSide.className = "flex items-center space-x-3 shrink-0";

            // Price tag
            const rightPrice = document.createElement('div');
            if (isCarpet && !item.is_measured) {
                rightPrice.className = "text-xs font-bold text-amber-400 font-mono";
                rightPrice.textContent = "À mesurer";
            } else {
                rightPrice.className = "text-xs font-bold text-slate-400 font-mono";
                rightPrice.textContent = `${parseFloat(item.total_price).toFixed(0)} DA`;
            }
            rightSide.appendChild(rightPrice);

            if (isItemDelivered) {
                const actionBadge = document.createElement('span');
                actionBadge.className = "px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg bg-blue-500/10 text-blue-400 border border-blue-500/20";
                actionBadge.textContent = 'Livré';
                rightSide.appendChild(actionBadge);
            } else if (isCarpet && !item.is_measured) {
                const measureBtn = document.createElement('button');
                measureBtn.type = 'button';
                measureBtn.id = `modal-item-btn-${itemId}`;
                measureBtn.className = "px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg transition-all border bg-amber-500/20 border-amber-500/30 text-amber-300 hover:bg-amber-500/30 cursor-pointer flex items-center space-x-1";
                measureBtn.innerHTML = `<span>📏</span><span>Mesurer & Marquer Prêt</span>`;
                measureBtn.onclick = (e) => {
                    e.stopPropagation();
                    openCarpetMeasureModal(itemId);
                };

                checkbox.onclick = (e) => {
                    e.stopPropagation();
                    openCarpetMeasureModal(itemId);
                };

                rightSide.appendChild(measureBtn);
            } else {
                const actionBtn = document.createElement('button');
                actionBtn.type = 'button';
                actionBtn.id = `modal-item-btn-${itemId}`;
                actionBtn.className = `px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg transition-all border ${
                    isReady ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : 'bg-indigo-600 border-indigo-500 hover:bg-indigo-500 text-white cursor-pointer'
                }`;
                actionBtn.textContent = isReady ? 'Prêt' : 'Marquer Prêt';

                const toggleHandler = () => {
                    modalItemsState[itemId] = !modalItemsState[itemId];
                    const nowReady = modalItemsState[itemId];

                    if (nowReady) {
                        checkbox.className = "h-6 w-6 rounded-md border flex items-center justify-center transition-all cursor-pointer shrink-0 mt-0.5 bg-emerald-600 border-emerald-500 text-white";
                        checkbox.innerHTML = `
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                        `;
                        actionBtn.className = "px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg transition-all border bg-emerald-500/10 text-emerald-400 border-emerald-500/20 cursor-pointer";
                        actionBtn.textContent = 'Prêt';
                    } else {
                        checkbox.className = "h-6 w-6 rounded-md border flex items-center justify-center transition-all cursor-pointer shrink-0 mt-0.5 border-slate-600 bg-slate-900 hover:border-slate-400";
                        checkbox.innerHTML = '';
                        actionBtn.className = "px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg transition-all border bg-indigo-600 border-indigo-500 hover:bg-indigo-500 text-white cursor-pointer";
                        actionBtn.textContent = 'Marquer Prêt';
                    }
                    updateDeliverySectionUI(items);
                };

                checkbox.onclick = toggleHandler;
                actionBtn.onclick = toggleHandler;
                rightSide.appendChild(actionBtn);
            }

            row.appendChild(rightSide);
            itemsBox.appendChild(row);
        });

        // Update Delivery Section buttons and visibility
        updateDeliverySectionUI(items);

        document.getElementById('order-modal').classList.remove('hidden');
    }

    function updateDeliverySectionUI(items) {
        const deliverySection = document.getElementById('modal-delivery-section');
        const deliveredAlert = document.getElementById('modal-delivered-alert');
        const deliveryBtnText = document.getElementById('modal-delivery-btn-text');
        const creditSection = document.getElementById('modal-credit-settle-section');
        const guestWarning = document.getElementById('modal-guest-credit-warning');

        const totalItems = items.length;
        const deliveredItems = items.filter(i => i.is_delivered);
        const undeliveredItems = items.filter(i => !i.is_delivered);
        const readyToDeliver = undeliveredItems.filter(i => !!modalItemsState[i.id]);

        const isGuest = !currentOrder.client || currentOrder.client.code === 'GUEST' || 
                        (currentOrder.client.name && (currentOrder.client.name.toLowerCase().includes('passage') || currentOrder.client.name.toLowerCase().includes('passager')));
        const currentBalance = parseFloat(currentOrder.balance_amount) || 0;

        if (totalItems > 0 && deliveredItems.length === totalItems) {
            // Completely delivered
            deliverySection.classList.add('hidden');
            const devDate = currentOrder.actual_delivery_date ? new Date(currentOrder.actual_delivery_date) : new Date();
            const dateStr = formatDateTime(devDate);
            document.getElementById('modal-delivered-date').textContent = dateStr;
            deliveredAlert.classList.remove('hidden');

            // Credit settlement section: show if delivered and balance > 0
            if (creditSection) {
                if (currentBalance > 0) {
                    creditSection.classList.remove('hidden');
                    document.getElementById('credit-settle-balance').textContent = `${currentBalance.toFixed(0)} DA`;
                    document.getElementById('credit-settle-input').value = currentBalance.toFixed(0);
                } else {
                    creditSection.classList.add('hidden');
                }
            }
        } else {
            // Still has undelivered items
            deliverySection.classList.remove('hidden');
            deliveredAlert.classList.add('hidden');
            if (creditSection) creditSection.classList.add('hidden');

            if (deliveryBtnText) {
                if (readyToDeliver.length > 0) {
                    if (readyToDeliver.length === undeliveredItems.length && deliveredItems.length === 0) {
                        deliveryBtnText.textContent = `Livraison Totale (${readyToDeliver.length})`;
                    } else {
                        deliveryBtnText.textContent = `Livrer articles prêts (${readyToDeliver.length})`;
                    }
                } else {
                    deliveryBtnText.textContent = `Livrer articles prêts (0)`;
                }
            }
        }
    }

    function closeOrderDetailModal() {
        closeDeliveryPaymentModal();
        document.getElementById('order-modal').classList.add('hidden');
        currentOrder = null;
        modalItemsState = {};
    }

    // Sauvegarder TOUTES les modifications de préparation seulement au clic sur le bouton Modifier
    function saveOrderModalChanges() {
        if (!currentOrder) return;

        const items = currentOrder.order_items || [];
        const undeliveredItems = items.filter(i => !i.is_delivered);

        const payload = undeliveredItems.map(item => ({
            id: item.id,
            is_ready: !!modalItemsState[item.id]
        }));

        const saveBtn = document.getElementById('modal-save-changes-btn');
        if (saveBtn) {
            saveBtn.disabled = true;
            saveBtn.classList.add('opacity-75', 'cursor-wait');
        }

        fetch(`/api/orders/${currentOrder.id}/update-items`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ items: payload })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Update client memory cache with fresh order data
                if (data.order) {
                    ordersMap[data.order.id] = data.order;
                }

                // Update status badge in the list
                const orderId = data.order ? data.order.id : currentOrder.id;
                updateOrderRowInTable(data.order);

                const ticketNo = currentOrder.ticket_number;
                closeOrderDetailModal();
                showAppAlert(data.message || `Modifications enregistrées avec succès pour le ticket #${ticketNo}.`, "success", "Enregistré");
            } else {
                showAppAlert(data.message || "Erreur lors de l'enregistrement.", "error", "Erreur");
            }
        })
        .catch(err => {
            showAppAlert("Erreur de communication avec le serveur.", "error", "Erreur");
        })
        .finally(() => {
            if (saveBtn) {
                saveBtn.disabled = false;
                saveBtn.classList.remove('opacity-75', 'cursor-wait');
            }
        });
    }

    // ==========================================
    // NOUVELLE GESTION DE PAIEMENT & LIVRAISON (POPUP DÉDIÉ)
    // ==========================================

    function openDeliveryPaymentModal() {
        if (!currentOrder) return;

        const items = currentOrder.order_items || [];
        const undeliveredItems = items.filter(i => !i.is_delivered);
        const readyItemIds = undeliveredItems
            .filter(i => !!modalItemsState[i.id])
            .map(i => i.id);

        if (readyItemIds.length === 0) {
            showAppAlert("Veuillez d'abord marquer au moins un article comme « Prêt » pour effectuer la livraison.", "warning", "Aucun article prêt");
            return;
        }

        const isGuest = !currentOrder.client || currentOrder.client.code === 'GUEST' || 
                        (currentOrder.client.name && (currentOrder.client.name.toLowerCase().includes('passage') || currentOrder.client.name.toLowerCase().includes('passager')));
        const clientName = currentOrder.client ? currentOrder.client.name : 'Client Passager';
        const total = parseFloat(currentOrder.total_amount) || 0;
        const paid = parseFloat(currentOrder.paid_amount) || 0;
        const balance = parseFloat(currentOrder.balance_amount) || 0;

        // Set Header details
        document.getElementById('pay-modal-ticket-badge').textContent = `Ticket N° ${currentOrder.ticket_number}`;
        document.getElementById('pay-modal-client-name').textContent = clientName;

        const typeBadge = document.getElementById('pay-modal-client-type-badge');
        if (isGuest) {
            typeBadge.className = "px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-rose-500/20 text-rose-300 border border-rose-500/30";
            typeBadge.textContent = "Client Passager";
        } else {
            typeBadge.className = "px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-indigo-500/20 text-indigo-300 border border-indigo-500/30";
            typeBadge.textContent = "Client Enregistré";
        }

        // Set financial breakdown
        document.getElementById('pay-modal-total-amount').textContent = `${total.toFixed(0)} DA`;
        document.getElementById('pay-modal-paid-amount').textContent = `${paid.toFixed(0)} DA`;
        document.getElementById('pay-modal-balance-amount').textContent = `${balance.toFixed(0)} DA`;

        const quickExact = document.getElementById('pay-modal-quick-exact');
        if (quickExact) quickExact.textContent = balance.toFixed(0);

        const cashInput = document.getElementById('pay-modal-cash-input');
        const zeroBalanceBox = document.getElementById('pay-modal-zero-balance-box');
        const cashContainer = document.getElementById('pay-modal-cash-container');
        const creditBtn = document.getElementById('pay-modal-credit-btn');
        const submitBtn = document.getElementById('pay-modal-submit-btn');
        const submitBtnText = document.getElementById('pay-modal-submit-btn-text');
        const guestWarning = document.getElementById('pay-modal-guest-warning');

        if (balance <= 0) {
            // Already fully paid
            zeroBalanceBox.classList.remove('hidden');
            cashContainer.classList.add('hidden');
            creditBtn.classList.add('hidden');
            submitBtn.className = "w-full col-span-2 py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 active:translate-y-0.5 text-white font-bold font-display text-xs shadow-lg shadow-emerald-600/10 transition-all flex items-center justify-center space-x-2 cursor-pointer";
            submitBtnText.textContent = "Confirmer la Livraison";
        } else {
            // Balance remaining
            zeroBalanceBox.classList.add('hidden');
            cashContainer.classList.remove('hidden');
            cashInput.value = balance.toFixed(0);

            if (isGuest) {
                // Client Passager: Credit button STRICTLY forbidden / hidden
                creditBtn.classList.add('hidden');
                submitBtn.className = "w-full col-span-2 py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 active:translate-y-0.5 text-white font-bold font-display text-xs shadow-lg shadow-emerald-600/10 transition-all flex items-center justify-center space-x-2 cursor-pointer";
                submitBtnText.textContent = `Encaisser ${balance.toFixed(0)} DA & Livrer`;
                guestWarning.classList.remove('hidden');
            } else {
                // Registered Client: Credit button available
                creditBtn.classList.remove('hidden');
                submitBtn.className = "w-full col-span-1 py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 active:translate-y-0.5 text-white font-bold font-display text-xs shadow-lg shadow-emerald-600/10 transition-all flex items-center justify-center space-x-2 cursor-pointer";
                submitBtnText.textContent = "Encaisser & Livrer";
                guestWarning.classList.add('hidden');
            }

            onPayModalCashInput();
        }

        document.getElementById('delivery-payment-modal').classList.remove('hidden');
        if (balance > 0 && cashInput) {
            setTimeout(() => {
                cashInput.focus();
                cashInput.select();
            }, 100);
        }
    }

    function closeDeliveryPaymentModal() {
        const modal = document.getElementById('delivery-payment-modal');
        if (modal) modal.classList.add('hidden');
    }

    function setPayModalAmount(amount) {
        if (!currentOrder) return;
        const balance = parseFloat(currentOrder.balance_amount) || 0;
        const cashInput = document.getElementById('pay-modal-cash-input');
        if (!cashInput) return;

        if (amount === 'exact') {
            cashInput.value = balance.toFixed(0);
        } else {
            cashInput.value = amount;
        }
        onPayModalCashInput();
        cashInput.focus();
    }

    function onPayModalCashInput() {
        if (!currentOrder) return;
        const balance = parseFloat(currentOrder.balance_amount) || 0;
        const cashInput = document.getElementById('pay-modal-cash-input');
        if (!cashInput) return;

        const val = parseFloat(cashInput.value) || 0;
        const isGuest = !currentOrder.client || currentOrder.client.code === 'GUEST' || 
                        (currentOrder.client.name && (currentOrder.client.name.toLowerCase().includes('passage') || currentOrder.client.name.toLowerCase().includes('passager')));

        const changeBox = document.getElementById('pay-modal-change-box');
        const changeVal = document.getElementById('pay-modal-change-val');
        const partialBox = document.getElementById('pay-modal-partial-box');
        const partialVal = document.getElementById('pay-modal-partial-val');
        const guestWarning = document.getElementById('pay-modal-guest-warning');

        if (val > balance) {
            const diff = val - balance;
            changeBox.classList.remove('hidden');
            changeVal.textContent = `${diff.toFixed(0)} DA`;
            partialBox.classList.add('hidden');
            guestWarning.classList.add('hidden');
        } else if (val < balance) {
            const diff = balance - val;
            changeBox.classList.add('hidden');
            if (isGuest) {
                guestWarning.classList.remove('hidden');
                partialBox.classList.add('hidden');
            } else {
                guestWarning.classList.add('hidden');
                partialBox.classList.remove('hidden');
                partialVal.textContent = `${diff.toFixed(0)} DA`;
            }
        } else {
            // Exact balance
            changeBox.classList.add('hidden');
            partialBox.classList.add('hidden');
            guestWarning.classList.add('hidden');
        }
    }

    function submitDeliveryWithPayment() {
        if (!currentOrder) return;
        const balance = parseFloat(currentOrder.balance_amount) || 0;
        const isGuest = !currentOrder.client || currentOrder.client.code === 'GUEST' || 
                        (currentOrder.client.name && (currentOrder.client.name.toLowerCase().includes('passage') || currentOrder.client.name.toLowerCase().includes('passager')));

        let cashToCollect = 0;
        if (balance > 0) {
            const cashInput = document.getElementById('pay-modal-cash-input');
            const entered = parseFloat(cashInput ? cashInput.value : 0) || 0;

            if (isGuest && entered < balance) {
                showAppAlert(`Client Passager : Aucun crédit n'est autorisé. La totalité du solde (${balance.toFixed(0)} DA) doit être encaissée pour valider la livraison.`, "error", "Crédit non autorisé");
                if (cashInput) {
                    cashInput.value = balance.toFixed(0);
                    onPayModalCashInput();
                    cashInput.focus();
                }
                return;
            }

            // Cap the cash to the actual balance needed so surplus is considered change returned
            cashToCollect = Math.min(entered, balance);
        }

        executeDelivery(cashToCollect);
    }

    function submitDeliveryAsCredit() {
        if (!currentOrder) return;
        const isGuest = !currentOrder.client || currentOrder.client.code === 'GUEST' || 
                        (currentOrder.client.name && (currentOrder.client.name.toLowerCase().includes('passage') || currentOrder.client.name.toLowerCase().includes('passager')));

        if (isGuest) {
            showAppAlert("Le crédit est strictement réservé aux clients enregistrés. Impossible de reporter en crédit pour un client passager.", "error", "Crédit refusé");
            return;
        }

        // Deliver with 0 DA cash collected (entire remaining balance goes to credit)
        executeDelivery(0);
    }

    function executeDelivery(cashCollected) {
        if (!currentOrder) return;

        const items = currentOrder.order_items || [];
        const undeliveredItems = items.filter(i => !i.is_delivered);
        const readyItemIds = undeliveredItems
            .filter(i => !!modalItemsState[i.id])
            .map(i => i.id);

        if (readyItemIds.length === 0) {
            showAppAlert("Veuillez d'abord marquer au moins un article comme « Prêt » pour effectuer la livraison.", "warning", "Aucun article prêt");
            return;
        }

        const submitBtn = document.getElementById('pay-modal-submit-btn');
        const creditBtn = document.getElementById('pay-modal-credit-btn');

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-75', 'cursor-wait');
        }
        if (creditBtn) {
            creditBtn.disabled = true;
            creditBtn.classList.add('opacity-75', 'cursor-wait');
        }

        fetch(`/api/orders/${currentOrder.id}/deliver`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ 
                cash_collected: cashCollected,
                item_ids: readyItemIds
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                if (data.order) {
                    ordersMap[data.order.id] = data.order;
                }

                const orderId = data.order ? data.order.id : (currentOrder ? currentOrder.id : null);

                if (orderId && data.order) {
                    // Update paid amount instantly in list
                    const paidEl = document.getElementById(`order-paid-${orderId}`);
                    if (paidEl) {
                        paidEl.textContent = parseFloat(data.order.paid_amount).toFixed(0);
                    }

                    // Update balance amount instantly in list
                    const balanceEl = document.getElementById(`order-balance-${orderId}`);
                    if (balanceEl) {
                        balanceEl.textContent = parseFloat(data.order.balance_amount).toFixed(0);
                        balanceEl.className = data.order.balance_amount > 0 ? "text-amber-500" : "text-emerald-500";
                        balanceEl.parentElement.className = `font-bold font-mono ${data.order.balance_amount > 0 ? 'text-amber-500' : 'text-emerald-500'}`;
                    }

                    // Update status badge instantly in list
                    const badge = document.getElementById(`order-status-badge-${orderId}`);
                    if (badge) {
                        const status = data.order.status;
                        badge.className = `px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider status-badge-${status}`;
                        if (status === 'pending') {
                            badge.textContent = 'En cours';
                        } else if (status === 'ready') {
                            badge.textContent = 'Prêt';
                        } else if (status === 'partially_delivered') {
                            badge.textContent = 'Livr. Partielle';
                        } else {
                            badge.textContent = 'Livré';
                        }
                    }
                }

                closeDeliveryPaymentModal();

                if (data.is_all_delivered) {
                    showAppAlert(data.message || "Commande entièrement livrée avec succès !", "success", "Livraison Totale", () => {
                        closeOrderDetailModal();
                    });
                } else {
                    showAppAlert(data.message || "Livraison partielle effectuée avec succès !", "success", "Livraison Partielle", () => {
                        openOrderDetailModal(data.order);
                    });
                }
            } else {
                showAppAlert(data.message || "Erreur lors de la livraison.", "error", "Erreur");
            }
        })
        .catch(err => {
            showAppAlert("Erreur lors de la livraison de la commande.", "error", "Erreur");
        })
        .finally(() => {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-75', 'cursor-wait');
            }
            if (creditBtn) {
                creditBtn.disabled = false;
                creditBtn.classList.remove('opacity-75', 'cursor-wait');
            }
        });
    }

    // Alias for backwards compatibility
    function submitOrderDelivery() {
        openDeliveryPaymentModal();
    }

    // Finalize credit settlement for an already delivered order
    function submitCreditSettlement() {
        if (!currentOrder) return;
        const cashAmount = parseFloat(document.getElementById('credit-settle-input').value) || 0;
        if (cashAmount <= 0) {
            showAppAlert("Veuillez indiquer un montant valide à percevoir.", "warning", "Montant Invalide");
            return;
        }

        const btn = document.getElementById('credit-settle-btn');
        if (btn) {
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-wait');
        }

        fetch(`/api/orders/${currentOrder.id}/settle-credit`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ cash_collected: cashAmount })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                if (data.order) {
                    ordersMap[data.order.id] = data.order;
                    currentOrder = data.order;
                }
                const orderId = data.order ? data.order.id : currentOrder.id;

                const paidEl = document.getElementById(`order-paid-${orderId}`);
                if (paidEl) paidEl.textContent = parseFloat(data.order.paid_amount).toFixed(0);

                const balanceEl = document.getElementById(`order-balance-${orderId}`);
                if (balanceEl) {
                    balanceEl.textContent = parseFloat(data.order.balance_amount).toFixed(0);
                    balanceEl.className = data.order.balance_amount > 0 ? "text-amber-500" : "text-emerald-500";
                    balanceEl.parentElement.className = `font-bold font-mono ${data.order.balance_amount > 0 ? 'text-amber-500' : 'text-emerald-500'}`;
                }

                document.getElementById('modal-paid-amount').textContent = `${parseFloat(data.order.paid_amount).toFixed(0)} DA`;
                document.getElementById('modal-balance-amount').textContent = `${parseFloat(data.order.balance_amount).toFixed(0)} DA`;

                showAppAlert(data.message, "success", "Règlement Enregistré", () => {
                    closeOrderDetailModal();
                    window.location.reload();
                });
            } else {
                showAppAlert(data.message || "Erreur lors du règlement du solde.", "error", "Erreur");
            }
        })
        .catch(err => {
            showAppAlert("Erreur de communication avec le serveur.", "error", "Erreur");
        })
        .finally(() => {
            if (btn) {
                btn.disabled = false;
                btn.classList.remove('opacity-75', 'cursor-wait');
            }
        });
    }

    // Display a floating Toast Notification for simulated SMS/WhatsApp message
    function showToastNotification(message) {
        const container = document.getElementById('toast-container');
        
        const toast = document.createElement('div');
        toast.className = "bg-slate-800 border border-indigo-500 rounded-xl p-4 shadow-2xl flex flex-col space-y-2 pointer-events-auto transform translate-y-2 opacity-0 transition-all duration-300";
        
        toast.innerHTML = `
            <div class="flex items-center justify-between border-b border-slate-700/60 pb-1.5">
                <div class="flex items-center space-x-2 text-indigo-400 font-bold text-xs uppercase tracking-wider font-display">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    <span>Simulation SMS Envoyé</span>
                </div>
                <button onclick="this.closest('.toast').remove()" class="text-slate-500 hover:text-slate-300">
                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <p class="text-[11px] text-slate-300 leading-normal">${message}</p>
        `;
        toast.classList.add('toast'); // class for self target

        container.appendChild(toast);

        // Animate in
        setTimeout(() => {
            toast.classList.remove('translate-y-2', 'opacity-0');
        }, 10);

        // Auto remove after 8 seconds
        setTimeout(() => {
            toast.classList.add('translate-y-2', 'opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 8000);
    }

    // Toggle date filter dropdown
    const toggleBtn = document.getElementById('date-filter-toggle');
    const dropdown = document.getElementById('date-filter-dropdown');

    if (toggleBtn && dropdown) {
        toggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            dropdown.classList.toggle('hidden');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!dropdown.contains(e.target) && !toggleBtn.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    }

    @if(auth()->user()->role === 'admin')
    let attachBulkCheckboxListeners = function() {
        const selectAllCheckbox = document.getElementById('select-all-orders');
        const orderCheckboxes = document.querySelectorAll('.order-checkbox');
        const bulkActionPanel = document.getElementById('bulk-action-panel');
        const bulkCountSpan = document.getElementById('bulk-selected-count');

        function updateBulkPanel() {
            const checkedBoxes = document.querySelectorAll('.order-checkbox:checked');
            const count = checkedBoxes.length;
            if (count > 0) {
                if (bulkCountSpan) bulkCountSpan.textContent = `${count} commande(s) sélectionnée(s)`;
                if (bulkActionPanel) bulkActionPanel.classList.remove('hidden');
            } else {
                if (bulkActionPanel) bulkActionPanel.classList.add('hidden');
            }
        }

        if (selectAllCheckbox) {
            selectAllCheckbox.checked = false;
            selectAllCheckbox.onchange = () => {
                const isChecked = selectAllCheckbox.checked;
                document.querySelectorAll('.order-checkbox').forEach(cb => {
                    cb.checked = isChecked;
                });
                updateBulkPanel();
            };
        }

        orderCheckboxes.forEach(cb => {
            cb.onchange = () => {
                const allCheckboxes = document.querySelectorAll('.order-checkbox');
                const allChecked = Array.from(allCheckboxes).length > 0 && Array.from(allCheckboxes).every(c => c.checked);
                if (selectAllCheckbox) {
                    selectAllCheckbox.checked = allChecked;
                }
                updateBulkPanel();
            };
        });
        updateBulkPanel();
    };

    function deleteOrder(orderId, ticketNumber, fromModal = false) {
        if (confirm(`Êtes-vous sûr de vouloir supprimer définitivement la commande #${ticketNumber} ? Cette action est irréversible.`)) {
            fetch(`/admin/orders/${orderId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-HTTP-Method-Override': 'DELETE'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showAppAlert(data.message, "success", "Succès", () => {
                        window.location.reload();
                    });
                } else {
                    showAppAlert(data.message, "error", "Erreur");
                }
            })
            .catch(err => {
                showAppAlert("Erreur lors de la suppression de la commande.", "error", "Erreur");
            });
        }
    }

    function bulkDeleteOrders() {
        const checkedBoxes = document.querySelectorAll('.order-checkbox:checked');
        const ids = Array.from(checkedBoxes).map(cb => cb.value);

        if (ids.length === 0) return;

        if (confirm(`Êtes-vous sûr de vouloir supprimer définitivement les ${ids.length} commandes sélectionnées ? Cette action est irréversible.`)) {
            fetch('/admin/orders/bulk-destroy', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-HTTP-Method-Override': 'DELETE'
                },
                body: JSON.stringify({ ids: ids })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showAppAlert(data.message, "success", "Succès", () => {
                        window.location.reload();
                    });
                } else {
                    showAppAlert(data.message, "error", "Erreur");
                }
            })
            .catch(err => {
                showAppAlert("Erreur lors de la suppression groupée.", "error", "Erreur");
            });
        }
    }
    @else
    let attachBulkCheckboxListeners = function() {};
    @endif

    /*
    function sendWhatsAppMessage(phoneNum, message) {
        if (!phoneNum) {
            showAppAlert("Ce client n'a pas de numéro de téléphone renseigné.", "error", "Numéro de téléphone absent");
            return;
        }
        let phone = phoneNum.trim();
        phone = phone.replace(/\s+/g, '').replace(/-/g, '');
        if (phone.startsWith('0')) {
            phone = '213' + phone.substring(1);
        } else if (!phone.startsWith('213') && !phone.startsWith('+')) {
            phone = '213' + phone;
        }
        phone = phone.replace('+', '');
        const encodedText = encodeURIComponent(message);
        const waUrl = `https://api.whatsapp.com/send?phone=${phone}&text=${encodedText}`;
        window.open(waUrl, '_blank');
    }

    function triggerModalWhatsApp() {
        if (!currentOrder) return;
        const client = currentOrder.client;
        if (!client.phone) {
            showAppAlert("Ce client n'a pas de numéro de téléphone renseigné.", "error", "Numéro de téléphone absent");
            return;
        }

        const balance = parseFloat(currentOrder.balance_amount);
        const balanceText = balance > 0 
            ? `Reste à régler : ${balance.toFixed(0)} DA.` 
            : "Commande entièrement réglée.";

        const message = `Bonjour ${client.name}, vos vêtements du ticket #${currentOrder.ticket_number} sont prêts à être retirés chez MSK DRY PLUS. ${balanceText} Merci pour votre confiance !`;

        sendWhatsAppMessage(client.phone, message);
    }

    function triggerDirectWhatsApp(clientName, ticketNumber, balance, phoneNum) {
        const balanceText = balance > 0 
            ? `Reste à régler : ${parseFloat(balance).toFixed(0)} DA.` 
            : "Commande entièrement réglée.";

        const message = `Bonjour ${clientName}, vos vêtements du ticket #${ticketNumber} sont prêts à être retirés chez MSK DRY PLUS. ${balanceText} Merci pour votre confiance !`;

        sendWhatsAppMessage(phoneNum, message);
    }
    */

    // ================= CARPET MEASUREMENT LOGIC =================
    let activeCarpetItem = null;

    function openCarpetMeasureModal(itemId) {
        if (!currentOrder) return;
        const items = currentOrder.order_items || currentOrder.orderItems || [];
        const item = items.find(i => i.id == itemId);
        if (!item) return;
        activeCarpetItem = item;

        document.getElementById('carpet-measure-item-id').value = item.id;
        const garment = item.garment_item || item.garmentItem;
        const srv = item.service;
        const itmName = (garment ? garment.name : 'Tapis') + (srv ? ` (${srv.name})` : '');
        document.getElementById('carpet-modal-item-name').textContent = itmName;
        document.getElementById('carpet-length-input').value = item.length || '';
        document.getElementById('carpet-width-input').value = item.width || '';
        document.getElementById('carpet-unit-price-display').textContent = `${parseFloat(item.unit_price).toFixed(0)} DA/m²`;

        calculateCarpetAreaAndPrice();
        document.getElementById('carpet-measure-modal').classList.remove('hidden');
        setTimeout(() => document.getElementById('carpet-length-input').focus(), 100);
    }

    function closeCarpetMeasureModal() {
        document.getElementById('carpet-measure-modal').classList.add('hidden');
        activeCarpetItem = null;
    }

    function calculateCarpetAreaAndPrice() {
        if (!activeCarpetItem) return;
        const length = parseFloat(document.getElementById('carpet-length-input').value) || 0;
        const width = parseFloat(document.getElementById('carpet-width-input').value) || 0;
        const area = Math.round(length * width * 100) / 100;
        const unitPrice = parseFloat(activeCarpetItem.unit_price) || 0;
        const total = Math.round(area * unitPrice);

        document.getElementById('carpet-area-display').textContent = `${area.toFixed(2)} m²`;
        document.getElementById('carpet-total-price-display').textContent = `${total.toLocaleString()} DA`;
    }

    function submitCarpetDimensions() {
        if (!activeCarpetItem) return;
        const length = parseFloat(document.getElementById('carpet-length-input').value);
        const width = parseFloat(document.getElementById('carpet-width-input').value);

        if (!length || length <= 0 || !width || width <= 0) {
            showAppAlert("Veuillez saisir une longueur et une largeur valides (supérieures à 0).", "error", "Dimensions invalides");
            return;
        }

        const btn = document.getElementById('save-carpet-dimensions-btn');
        btn.disabled = true;
        btn.classList.add('opacity-75', 'cursor-wait');

        fetch(`/api/order-items/${activeCarpetItem.id}/dimensions`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                length: length,
                width: width,
                area: Math.round(length * width * 100) / 100,
                unit_price: activeCarpetItem.unit_price
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Update memory cache with updated order
                if (data.order) {
                    ordersMap[data.order.id] = data.order;
                    currentOrder = data.order;
                }

                // Update modal items state
                modalItemsState[activeCarpetItem.id] = true;

                closeCarpetMeasureModal();

                // Re-render order modal with fresh order details and recalculated prices
                openOrderDetailModal(currentOrder.id);

                // Update table row in background
                updateOrderRowInTable(currentOrder);

                showAppAlert(data.message, "success", "Dimensions enregistrées");
            } else {
                showAppAlert(data.message || "Erreur lors de l'enregistrement des dimensions.", "error", "Erreur");
            }
        })
        .catch(err => {
            showAppAlert("Erreur de communication avec le serveur.", "error", "Erreur");
        })
        .finally(() => {
            btn.disabled = false;
            btn.classList.remove('opacity-75', 'cursor-wait');
        });
    }

    function updateOrderRowInTable(order) {
        if (!order) return;
        
        // Total cell
        const totalSpan = document.getElementById(`order-total-${order.id}`);
        if (totalSpan) {
            totalSpan.textContent = Number(order.total_amount).toLocaleString('fr-FR');
        }

        // Paid cell
        const paidSpan = document.getElementById(`order-paid-${order.id}`);
        if (paidSpan) {
            paidSpan.textContent = Number(order.paid_amount).toLocaleString('fr-FR');
        }

        // Balance cell
        const balanceSpan = document.getElementById(`order-balance-${order.id}`);
        if (balanceSpan) {
            balanceSpan.textContent = Number(order.balance_amount).toLocaleString('fr-FR');
            balanceSpan.className = order.balance_amount > 0 ? 'text-amber-500' : 'text-emerald-500';
        }

        // Status badge
        const badge = document.getElementById(`order-status-badge-${order.id}`);
        if (badge) {
            badge.className = `px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider status-badge-${order.status}`;
            if (order.status === 'pending') {
                badge.textContent = 'En cours';
            } else if (order.status === 'ready') {
                badge.textContent = 'Prêt';
            } else if (order.status === 'partially_delivered') {
                badge.textContent = 'Livr. Partielle';
            } else {
                badge.textContent = 'Livré';
            }
        }
    }

    // ========================================================
    // RECHERCHE EN DIRECT INSTANTANÉE (LIVE SEARCH & SUGGESTIONS)
    // ========================================================
    const isCurrentUserAdmin = {{ (auth()->check() && auth()->user()->role === 'admin') ? 'true' : 'false' }};
    const initialSearchQuery = @json($search);
    const initialServiceFilter = @json((string)$serviceId);
    let originalTableBodyHtml = '';
    let originalPaginationHtml = '';
    let originalHadOrders = false;
    let liveSearchDebounceTimer = null;
    let liveSearchAbortController = null;
    let currentSelectedSuggestionIndex = -1;

    function escapeHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function getOrderServiceBadgesHtml(order) {
        const items = order.order_items || order.orderItems || [];
        const seen = new Set();
        const badges = [];
        items.forEach(it => {
            const srvName = it.service && it.service.name ? it.service.name : null;
            if (srvName && !seen.has(srvName)) {
                seen.add(srvName);
                badges.push(`<span class="order-service-badge inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-semibold bg-indigo-500/10 text-indigo-300 border border-indigo-500/20">${escapeHtml(srvName)}</span>`);
            }
        });
        return badges.length > 0 ? `<div class="flex flex-wrap gap-1 mt-1 font-sans">${badges.join('')}</div>` : '';
    }

    function updateStatusTabServiceLinks(serviceId) {
        document.querySelectorAll('.order-status-tab-link').forEach(link => {
            try {
                const url = new URL(link.href, window.location.origin);
                if (serviceId) {
                    url.searchParams.set('service_id', serviceId);
                } else {
                    url.searchParams.delete('service_id');
                }
                link.href = url.toString();
            } catch (e) {}
        });
    }

    function formatDateOnly(dtStr) {
        if (!dtStr) return '';
        try {
            const d = new Date(dtStr);
            if (isNaN(d.getTime())) return dtStr;
            const day = String(d.getDate()).padStart(2, '0');
            const month = String(d.getMonth() + 1).padStart(2, '0');
            const year = d.getFullYear();
            return `${day}/${month}/${year}`;
        } catch (e) {
            return dtStr;
        }
    }

    function initLiveOrderSearch() {
        const searchInput = document.getElementById('order-live-search');
        const serviceSelect = document.getElementById('order-service-filter');
        const clearBtn = document.getElementById('order-search-clear-btn');
        const spinner = document.getElementById('order-search-spinner');
        const suggestionsBox = document.getElementById('order-search-suggestions');
        const searchContainer = document.getElementById('order-search-container');
        const searchForm = searchInput ? searchInput.closest('form') : null;

        if (!searchInput) return;

        // Empêcher le rechargement brutal de la page sur "Entrée" : la recherche est déjà affichée en direct !
        if (searchForm) {
            searchForm.addEventListener('submit', function (e) {
                e.preventDefault();
                closeOrderSuggestions();
                const q = searchInput.value.trim();
                const sid = serviceSelect ? serviceSelect.value : '';
                performLiveOrderSearch(q, sid, false);
            });
        }

        // Filtrage instantané au changement de service (Teinture, Pressing, etc.)
        if (serviceSelect) {
            serviceSelect.addEventListener('change', function () {
                const serviceId = this.value;
                const query = searchInput.value.trim();
                updateStatusTabServiceLinks(serviceId);

                if (liveSearchDebounceTimer) {
                    clearTimeout(liveSearchDebounceTimer);
                }

                if (query === '' && serviceId === '' && initialSearchQuery === '' && initialServiceFilter === '') {
                    if (spinner) spinner.classList.add('hidden');
                    if (liveSearchAbortController) liveSearchAbortController.abort();
                    closeOrderSuggestions();
                    restoreOriginalTable();
                    return;
                }

                if (spinner) spinner.classList.remove('hidden');
                performLiveOrderSearch(query, serviceId, false);
            });
        }

        // Écoute de la saisie au clavier (événement input instantané)
        searchInput.addEventListener('input', function () {
            const query = this.value.trim();
            const serviceId = serviceSelect ? serviceSelect.value : '';

            if (clearBtn) {
                if (this.value.length > 0) {
                    clearBtn.classList.remove('hidden');
                } else {
                    clearBtn.classList.add('hidden');
                }
            }

            if (liveSearchDebounceTimer) {
                clearTimeout(liveSearchDebounceTimer);
            }

            if (query === '' && serviceId === '') {
                if (spinner) spinner.classList.add('hidden');
                if (liveSearchAbortController) {
                    liveSearchAbortController.abort();
                }
                closeOrderSuggestions();
                if (initialSearchQuery === '' && initialServiceFilter === '') {
                    restoreOriginalTable();
                } else {
                    performLiveOrderSearch('', '', false);
                }
                return;
            }

            if (spinner) spinner.classList.remove('hidden');

            // Debounce ultra-réactif de 180ms
            liveSearchDebounceTimer = setTimeout(() => {
                performLiveOrderSearch(query, serviceId, query !== '');
            }, 180);
        });

        // Navigation clavier dans les suggestions & raccourcis
        searchInput.addEventListener('keydown', function (e) {
            const suggestionItems = document.querySelectorAll('#order-suggestions-list .order-suggestion-item');
            
            if (e.key === 'Escape') {
                closeOrderSuggestions();
            } else if (e.key === 'ArrowDown') {
                if (suggestionItems.length > 0) {
                    e.preventDefault();
                    currentSelectedSuggestionIndex = (currentSelectedSuggestionIndex + 1) % suggestionItems.length;
                    highlightSelectedSuggestion(suggestionItems);
                }
            } else if (e.key === 'ArrowUp') {
                if (suggestionItems.length > 0) {
                    e.preventDefault();
                    currentSelectedSuggestionIndex = (currentSelectedSuggestionIndex - 1 + suggestionItems.length) % suggestionItems.length;
                    highlightSelectedSuggestion(suggestionItems);
                }
            } else if (e.key === 'Enter') {
                if (currentSelectedSuggestionIndex >= 0 && suggestionItems[currentSelectedSuggestionIndex]) {
                    e.preventDefault();
                    suggestionItems[currentSelectedSuggestionIndex].click();
                } else {
                    closeOrderSuggestions();
                }
            }
        });

        // Ré-ouvrir la liste de suggestions au focus si du texte est déjà présent
        searchInput.addEventListener('focus', function () {
            const query = this.value.trim();
            const list = document.getElementById('order-suggestions-list');
            if (query !== '' && list && list.children.length > 0) {
                if (suggestionsBox) suggestionsBox.classList.remove('hidden');
            }
        });

        // Fermeture automatique au clic en dehors du conteneur de recherche
        document.addEventListener('click', function (e) {
            if (searchContainer && !searchContainer.contains(e.target)) {
                closeOrderSuggestions();
            }
        });
    }

    function highlightSelectedSuggestion(items) {
        items.forEach((item, idx) => {
            if (idx === currentSelectedSuggestionIndex) {
                item.classList.add('bg-indigo-600/25', 'ring-1', 'ring-indigo-500');
                item.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
            } else {
                item.classList.remove('bg-indigo-600/25', 'ring-1', 'ring-indigo-500');
            }
        });
    }

    function performLiveOrderSearch(query, serviceId = null, showSuggestions = true) {
        if (liveSearchAbortController) {
            liveSearchAbortController.abort();
        }
        liveSearchAbortController = new AbortController();

        const spinner = document.getElementById('order-search-spinner');
        const currentStatus = "{{ $status }}";
        const resolvedServiceId = serviceId !== null
            ? serviceId
            : (document.getElementById('order-service-filter')?.value || '');
        const startDate = document.getElementById('start-date-picker')?.value || "{{ $startDate }}";
        const endDate = document.getElementById('end-date-picker')?.value || "{{ $endDate }}";

        const params = new URLSearchParams({
            live: '1',
            search: query,
            service_id: resolvedServiceId,
            status: currentStatus,
            start_date: startDate,
            end_date: endDate
        });

        fetch(`/orders?${params.toString()}`, {
            signal: liveSearchAbortController.signal,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (!data || !data.orders) return;

            // Mettre en cache instantané tous les modèles reçus
            data.orders.forEach(o => {
                ordersMap[o.id] = o;
            });

            currentSelectedSuggestionIndex = -1;

            // 1. Rendu dynamique du volet déroulant de suggestions (si recherche texte active)
            if (showSuggestions && query !== '') {
                renderOrderSuggestions(data.orders, query);
            } else {
                closeOrderSuggestions();
            }

            // 2. Rendu en temps réel du tableau principal des commandes
            renderLiveOrdersTable(data.orders, query, resolvedServiceId);
        })
        .catch(err => {
            if (err.name !== 'AbortError') {
                console.error('Erreur lors de la recherche en temps réel:', err);
            }
        })
        .finally(() => {
            if (spinner) spinner.classList.add('hidden');
        });
    }

    function renderOrderSuggestions(orders, query) {
        const dropdown = document.getElementById('order-search-suggestions');
        const list = document.getElementById('order-suggestions-list');
        const countBadge = document.getElementById('order-suggestions-count-badge');

        if (!dropdown || !list) return;

        if (!orders || orders.length === 0) {
            if (countBadge) countBadge.textContent = '0 résultat';
            list.innerHTML = `
                <div class="px-4 py-6 text-center text-slate-400 text-xs select-none">
                    <span class="text-2xl block mb-1.5 opacity-40">🔍</span>
                    Aucun résultat trouvé pour « <span class="text-slate-200 font-bold">${escapeHtml(query)}</span> »
                </div>
            `;
            dropdown.classList.remove('hidden');
            return;
        }

        if (countBadge) {
            countBadge.textContent = `${orders.length} résultat${orders.length > 1 ? 's' : ''}`;
        }

        let html = '';
        orders.forEach(order => {
            const clientName = order.client ? escapeHtml(order.client.name) : 'Client';
            const clientCode = order.client ? escapeHtml(order.client.code || '') : '';
            const clientPhone = order.client ? escapeHtml(order.client.phone || '') : '';
            const serviceBadges = getOrderServiceBadgesHtml(order);

            let statusBadgeClass = `status-badge-${order.status}`;
            let statusLabel = 'Livré';
            if (order.status === 'pending') statusLabel = 'En cours';
            else if (order.status === 'ready') statusLabel = 'Prêt';
            else if (order.status === 'partially_delivered') statusLabel = 'Livr. Partielle';

            const total = parseFloat(order.total_amount) || 0;
            const balance = parseFloat(order.balance_amount) || 0;
            const dateStr = order.order_date ? formatDateTime(order.order_date) : '';

            html += `
                <div onclick="selectOrderSuggestion(${order.id})" 
                     class="order-suggestion-item px-3.5 py-2.5 hover:bg-slate-800/80 cursor-pointer transition-colors flex items-center justify-between gap-3 group">
                    <div class="flex flex-col min-w-0 flex-1">
                        <div class="flex items-center space-x-2 flex-wrap">
                            <span class="font-mono font-bold text-xs text-white group-hover:text-indigo-300 transition-colors">#${escapeHtml(order.ticket_number)}</span>
                            ${(order.is_wholesale || String(order.ticket_number || '').toUpperCase().startsWith('GR-')) ? '<span class="inline-flex items-center px-1.5 py-0.2 rounded text-[9px] font-black bg-amber-500/20 text-amber-300 border border-amber-500/30 uppercase tracking-wider">Gros</span>' : ''}
                            ${order.is_express ? '<span class="inline-flex items-center px-1.5 py-0.2 rounded text-[9px] font-black bg-rose-500/20 text-rose-300 border border-rose-500/30 uppercase tracking-wider animate-pulse">Express</span>' : ''}
                            <span class="text-xs font-bold text-slate-200 group-hover:text-indigo-200 truncate">${clientName}</span>
                        </div>
                        <div class="text-[10px] text-slate-400 font-mono mt-0.5 flex items-center space-x-2 truncate">
                            ${clientCode ? `<span>Code: ${clientCode}</span>` : ''}
                            ${clientPhone ? `<span>• Tél: ${clientPhone}</span>` : ''}
                            ${dateStr ? `<span>• ${dateStr}</span>` : ''}
                        </div>
                        ${serviceBadges}
                    </div>
                    <div class="text-right shrink-0 flex flex-col items-end">
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider ${statusBadgeClass}">
                            ${statusLabel}
                        </span>
                        <div class="text-xs font-mono mt-1 font-bold">
                            <span class="text-slate-100">${total.toFixed(0)} DA</span>
                            ${balance > 0 ? `<span class="text-[10px] text-amber-400 ml-1 font-semibold">(Reste: ${balance.toFixed(0)} DA)</span>` : '<span class="text-[10px] text-emerald-400 ml-1">✓ Payé</span>'}
                        </div>
                    </div>
                </div>
            `;
        });

        list.innerHTML = html;
        dropdown.classList.remove('hidden');
    }

    function selectOrderSuggestion(orderId) {
        closeOrderSuggestions();
        openOrderDetailModal(orderId);
    }

    function closeOrderSuggestions() {
        const dropdown = document.getElementById('order-search-suggestions');
        if (dropdown) dropdown.classList.add('hidden');
        currentSelectedSuggestionIndex = -1;
    }

    function renderLiveOrdersTable(orders, query, serviceId = '') {
        const emptyState = document.getElementById('orders-empty-state');
        const tableWrapper = document.getElementById('orders-table-wrapper');
        const tableBody = document.getElementById('orders-table-body');
        const paginationContainer = document.getElementById('orders-pagination-container');

        if (!tableBody) return;

        if (!orders || orders.length === 0) {
            if (emptyState) emptyState.classList.remove('hidden');
            if (tableWrapper) tableWrapper.classList.add('hidden');
            return;
        }

        if (emptyState) emptyState.classList.add('hidden');
        if (tableWrapper) tableWrapper.classList.remove('hidden');

        let rowsHtml = '';
        orders.forEach(order => {
            const clientName = order.client ? escapeHtml(order.client.name) : 'Client';
            const clientCode = order.client ? escapeHtml(order.client.code || '') : '';
            const clientPhone = order.client ? escapeHtml(order.client.phone || '') : '';
            const serviceBadges = getOrderServiceBadgesHtml(order);

            const orderDateStr = order.order_date ? formatDateTime(order.order_date) : '';
            const deliveryDateStr = order.target_delivery_date ? formatDateOnly(order.target_delivery_date) : '';

            const total = parseFloat(order.total_amount) || 0;
            const paid = parseFloat(order.paid_amount) || 0;
            const balance = parseFloat(order.balance_amount) || 0;

            let statusLabel = 'Livré';
            if (order.status === 'pending') statusLabel = 'En cours';
            else if (order.status === 'ready') statusLabel = 'Prêt';
            else if (order.status === 'partially_delivered') statusLabel = 'Livr. Partielle';

            const hasCredit = (order.status === 'delivered' || order.status === 'partially_delivered') && balance > 0;
            const canEdit = isCurrentUserAdmin && order.status === 'pending';

            rowsHtml += `
                <tr onclick="handleOrderRowClick(event, ${order.id})" class="hover:bg-slate-800/40 transition-colors cursor-pointer group">
                    ${isCurrentUserAdmin ? `
                        <td class="py-3.5 px-4 w-10">
                            <input type="checkbox" class="order-checkbox rounded border-slate-700 bg-slate-900 text-indigo-600 focus:ring-indigo-500 cursor-pointer" value="${order.id}">
                        </td>
                    ` : ''}
                    <td class="py-3.5 px-4 font-mono font-bold text-slate-200 group-hover:text-indigo-400 transition-colors">
                        #${escapeHtml(order.ticket_number)}
                        ${(order.is_wholesale || String(order.ticket_number || '').toUpperCase().startsWith('GR-')) ? '<span class="inline-flex items-center px-2 py-0.5 rounded text-[9px] font-black bg-amber-500/15 text-amber-300 border border-amber-500/30 uppercase tracking-wider ml-1">Gros</span>' : ''}
                        ${order.is_express ? '<span class="inline-flex items-center px-2 py-0.5 rounded text-[9px] font-black bg-rose-500/10 text-rose-400 border border-rose-500/20 animate-pulse uppercase tracking-wider ml-1">Express</span>' : ''}
                        ${serviceBadges}
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="font-bold text-white group-hover:text-indigo-200 transition-colors">${clientName}</div>
                        <div class="text-[10px] text-slate-400 font-mono">Code: ${clientCode} ${clientPhone ? ' | Tél: ' + clientPhone : ''}</div>
                    </td>
                    <td class="py-3.5 px-4 text-slate-300">${orderDateStr}</td>
                    <td class="py-3.5 px-4 font-bold text-indigo-300">${deliveryDateStr}</td>
                    <td class="py-3.5 px-4 font-bold text-slate-100 font-mono"><span id="order-total-${order.id}">${total.toFixed(0)}</span> DA</td>
                    <td class="py-3.5 px-4">
                        <div class="text-slate-300 font-mono">Payé: <span id="order-paid-${order.id}">${paid.toFixed(0)}</span> DA</div>
                        <div class="font-bold font-mono">
                            Solde: <span id="order-balance-${order.id}" class="${balance > 0 ? 'text-amber-500' : 'text-emerald-500'}">${balance.toFixed(0)}</span> DA
                        </div>
                    </td>
                    <td class="py-3.5 px-4 text-center">
                        <span id="order-status-badge-${order.id}" class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider status-badge-${order.status}">
                            ${statusLabel}
                        </span>
                        ${hasCredit ? `
                            <div class="mt-1">
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/30">
                                    Crédit (${balance.toFixed(0)} DA)
                                </span>
                            </div>
                        ` : ''}
                    </td>
                    <td class="py-3.5 px-4 text-right flex items-center justify-end space-x-2">
                        ${canEdit ? `
                            <a href="/checkout?order_id=${order.id}" 
                               class="bg-slate-800 hover:bg-slate-700 text-amber-500 hover:text-amber-400 p-1.5 rounded-lg border border-slate-700 transition-all cursor-pointer" title="Modifier la commande">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                        ` : ''}
                        ${isCurrentUserAdmin ? `
                            <button onclick="deleteOrder(${order.id}, '${escapeHtml(order.ticket_number)}')" 
                                    class="bg-slate-800 hover:bg-slate-700 text-rose-500 hover:text-rose-400 p-1.5 rounded-lg border border-slate-700 transition-all cursor-pointer" title="Supprimer la commande">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        ` : ''}
                        <button type="button" 
                                onclick="event.stopPropagation(); openTicketPreview(${order.id}, '${escapeHtml(order.ticket_number)}')" 
                                class="bg-slate-800 hover:bg-slate-700 text-sky-400 hover:text-sky-300 p-1.5 rounded-lg border border-slate-700 transition-all cursor-pointer shadow-sm" title="Aperçu du Ticket (Reçu / Cintre)">
                            <svg class="h-4 w-4 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                        <button onclick="printOrder(${order.id}, 'ticket')" 
                                 class="bg-slate-800 hover:bg-slate-700 text-indigo-400 hover:text-indigo-300 p-1.5 rounded-lg border border-slate-700 transition-all cursor-pointer" title="Imprimer Reçu Client">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                        </button>
                        <button onclick="printOrder(${order.id}, 'tags')" 
                                 class="bg-slate-800 hover:bg-slate-700 text-amber-500 hover:text-amber-400 p-1.5 rounded-lg border border-slate-700 transition-all cursor-pointer" title="Imprimer Étiquettes Cintres">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M6 20h12a2 2 0 002-2V9a2 2 0 00-2-2H6a2 2 0 00-2 2v9a2 2 0 002 2z" />
                            </svg>
                        </button>
                    </td>
                </tr>
            `;
        });

        tableBody.innerHTML = rowsHtml;

        if (paginationContainer) {
            const serviceSelect = document.getElementById('order-service-filter');
            const selectedServiceLabel = (serviceId && serviceSelect && serviceSelect.selectedIndex >= 0)
                ? serviceSelect.options[serviceSelect.selectedIndex].text.trim()
                : '';
            const filterActive = query !== '' || serviceId !== '';

            paginationContainer.innerHTML = filterActive ? `
                <div class="flex items-center justify-between text-xs text-slate-400 py-2.5 border-t border-slate-800/80 mt-4">
                    <span>
                        Recherche en direct${selectedServiceLabel ? ` (Service : <strong>${escapeHtml(selectedServiceLabel)}</strong>)` : ''} : <strong>${orders.length}</strong> commande(s) trouvée(s)
                    </span>
                    <button type="button" onclick="clearLiveOrderSearch()" class="text-indigo-400 hover:text-indigo-300 underline font-semibold cursor-pointer">
                        Effacer et rétablir la liste complète
                    </button>
                </div>
            ` : '';
        }

        if (isCurrentUserAdmin && typeof attachBulkCheckboxListeners === 'function') {
            attachBulkCheckboxListeners();
        }
    }

    function clearLiveOrderSearch() {
        const input = document.getElementById('order-live-search');
        const serviceSelect = document.getElementById('order-service-filter');
        if (input) {
            input.value = '';
            input.focus();
        }
        if (serviceSelect) {
            serviceSelect.value = '';
            updateStatusTabServiceLinks('');
        }
        const clearBtn = document.getElementById('order-search-clear-btn');
        if (clearBtn) clearBtn.classList.add('hidden');
        const spinner = document.getElementById('order-search-spinner');
        if (spinner) spinner.classList.add('hidden');

        if (liveSearchAbortController) {
            liveSearchAbortController.abort();
        }

        closeOrderSuggestions();
        if (initialSearchQuery === '' && initialServiceFilter === '') {
            restoreOriginalTable();
        } else {
            window.location.href = "{{ route('orders.index', ['status' => $status, 'start_date' => $startDate, 'end_date' => $endDate]) }}";
        }
    }

    function restoreOriginalTable() {
        const emptyState = document.getElementById('orders-empty-state');
        const tableWrapper = document.getElementById('orders-table-wrapper');
        const tableBody = document.getElementById('orders-table-body');
        const paginationContainer = document.getElementById('orders-pagination-container');

        if (originalHadOrders) {
            if (emptyState) emptyState.classList.add('hidden');
            if (tableWrapper) tableWrapper.classList.remove('hidden');
            if (tableBody) tableBody.innerHTML = originalTableBodyHtml;
            if (paginationContainer) paginationContainer.innerHTML = originalPaginationHtml;
            if (isCurrentUserAdmin && typeof attachBulkCheckboxListeners === 'function') {
                attachBulkCheckboxListeners();
            }
        } else {
            if (emptyState) emptyState.classList.remove('hidden');
            if (tableWrapper) tableWrapper.classList.add('hidden');
        }
    }

    // Initialisation au chargement du document
    document.addEventListener('DOMContentLoaded', () => {
        const tableBody = document.getElementById('orders-table-body');
        const paginationContainer = document.getElementById('orders-pagination-container');
        const emptyState = document.getElementById('orders-empty-state');

        if (tableBody) originalTableBodyHtml = tableBody.innerHTML;
        if (paginationContainer) originalPaginationHtml = paginationContainer.innerHTML;
        originalHadOrders = !emptyState || emptyState.classList.contains('hidden');

        if (isCurrentUserAdmin && typeof attachBulkCheckboxListeners === 'function') {
            attachBulkCheckboxListeners();
        }

        initLiveOrderSearch();
    });
</script>
@endsection
