{{--
  ============================================================================
  PARADOU POS - Système de Caisse & Gestion Pressing
  ----------------------------------------------------------------------------
  Conçu, développé et maintenu par : Hadi Brikci
  Copyright (c) 2026 Hadi Brikci. Tous droits réservés.
  ============================================================================
--}}
<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-900 text-slate-100" translate="no">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="google" content="notranslate">

    <title>@yield('title', 'Caisse Tactile') - PARADOU</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect x=%2210%22 y=%225%22 width=%2280%22 height=%2290%22 rx=%2210%22 fill=%22%234f46e5%22/><line x1=%2210%22 y1=%2225%22 x2=%2290%22 y2=%2225%22 stroke=%22white%22 stroke-width=%225%22/><circle cx=%2225%22 cy=%2215%22 r=%224%22 fill=%22white%22/><circle cx=%2240%22 cy=%2215%22 r=%224%22 fill=%22white%22/><circle cx=%2255%22 cy=%2215%22 r=%224%22 fill=%22white%22/><circle cx=%2250%22 cy=%2260%22 r=%2220%22 fill=%22none%22 stroke=%22white%22 stroke-width=%228%22/><circle cx=%2250%22 cy=%2260%22 r=%2212%22 fill=%22none%22 stroke=%22white%22 stroke-width=%224%22 stroke-dasharray=%2210 5%22/></svg>">

    <!-- Tailwind & Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }
        .font-display {
            font-family: 'Outfit', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        /* Custom scrollbar for checkout */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.3);
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.3);
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(148, 163, 184, 0.5);
        }

        /* ================= LIGHT THEME OVERRIDES ================= */
        .theme-light, .theme-light body {
            background-color: #f8fafc !important; /* slate-50 */
            color: #0f172a !important;            /* slate-900 */
        }

        /* Header */
        .theme-light header {
            background-color: #ffffff !important;
            border-color: #e2e8f0 !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .theme-light header h1 {
            color: #0f172a !important;
        }
        .theme-light header p {
            color: #64748b !important;
        }
        .theme-light header span.text-indigo-400 {
            color: #4f46e5 !important;
        }
        .theme-light header a:not(.bg-indigo-600) {
            color: #475569 !important;
        }
        .theme-light header a:not(.bg-indigo-600):hover {
            background-color: #f1f5f9 !important;
            color: #0f172a !important;
        }
        .theme-light #clock-time, .theme-light #clock-date {
            color: #475569 !important;
        }
        .theme-light header .text-white {
            color: #0f172a !important;
        }

        /* Catalog Panel (Left) & Layout Content */
        .theme-light main {
            background-color: #f8fafc !important;
        }
        .theme-light .flex-1.bg-slate-900,
        .theme-light .bg-slate-900 {
            background-color: #f8fafc !important;
        }
        .theme-light .bg-slate-800\/40 {
            background-color: #ffffff !important; /* Sidebar card */
            border-left: 1px solid #e2e8f0;
        }
        .theme-light .border-slate-700\/50,
        .theme-light .border-slate-800 {
            border-color: #e2e8f0 !important;
        }

        /* Card and buttons */
        .theme-light .bg-slate-800 {
            background-color: #ffffff !important;
        }
        .theme-light .text-slate-100 {
            color: #0f172a !important; /* Pure black / dark text for card titles */
        }
        .theme-light .text-slate-200 {
            color: #1e293b !important;
        }
        .theme-light .text-slate-300 {
            color: #334155 !important;
        }
        .theme-light .text-slate-400 {
            color: #64748b !important;
        }
        .theme-light .text-slate-500 {
            color: #94a3b8 !important;
        }
        .theme-light .text-indigo-400 {
            color: #4f46e5 !important; /* Readable dark indigo for prices */
        }

        /* Category button active/inactive state */
        .theme-light .service-tab:not(.service-tab-active) {
            background-color: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            color: #000000 !important;
        }
        .theme-light .service-tab:not(.service-tab-active):hover {
            background-color: #f1f5f9 !important;
            color: #000000 !important;
        }
        .theme-light .target-pill:not(.target-pill-active) {
            background-color: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            color: #000000 !important;
        }
        .theme-light .target-pill:not(.target-pill-active):hover {
            background-color: #f1f5f9 !important;
            color: #000000 !important;
        }
        .theme-light .service-tab.service-tab-active {
            background-color: #4f46e5 !important; /* Lighter indigo */
            color: #ffffff !important;
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.1) !important;
        }
        .theme-light .target-pill.target-pill-active {
            background-color: #334155 !important; /* Clean slate highlight */
            color: #ffffff !important;
            border-color: #4f46e5 !important;
        }

        /* Product Cards */
        .theme-light .bg-slate-850,
        .theme-light div.bg-slate-800\/60,
        .theme-light .bg-slate-900\/50 {
            background-color: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05) !important;
        }
        .theme-light div.bg-slate-800\/60:hover {
            border-color: #cbd5e1 !important;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1) !important;
        }
        .theme-light .text-white {
            color: #0f172a !important;
        }

        /* Sidebar / Cart */
        .theme-light .bg-slate-900 {
            background-color: #ffffff !important; /* Sidebar bottom recap */
        }
        .theme-light #cart-items-container {
            background-color: #f1f5f9 !important;
            scrollbar-color: rgba(99, 102, 241, 0.5) #e2e8f0;
        }
        .theme-light #cart-items-container::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        .theme-light #cart-items-container::-webkit-scrollbar-thumb {
            background: #cbd5e1;
        }
        .theme-light #cart-items-container::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        .theme-light #cart-items-container > div {
            background-color: #ffffff !important;
            border-color: #e2e8f0 !important;
        }
        .theme-light #cart-items-container .text-slate-200 {
            color: #0f172a !important;
        }
        .theme-light #cart-items-container .text-slate-400 {
            color: #64748b !important;
        }

        /* Inputs & Form Fields */
        .theme-light input, 
        .theme-light select,
        .theme-light textarea {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border-color: #cbd5e1 !important;
        }
        .theme-light input::placeholder {
            color: #94a3b8 !important;
        }
        .theme-light #client-search-results {
            background-color: #ffffff !important;
            border-color: #cbd5e1 !important;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        }
        .theme-light #client-search-results div:hover {
            background-color: #f1f5f9 !important;
        }

        /* Modals */
        .theme-light #options-modal > div,
        .theme-light #new-client-modal > div,
        .theme-light #order-modal > div,
        .theme-light #modal-printers-config > div,
        .theme-light #custom-alert-modal > div,
        .theme-light #checkout-payment-modal > div,
        .theme-light #ticket-preview-modal > div {
            background-color: #ffffff !important;
            border-color: #cbd5e1 !important;
        }
        .theme-light #options-modal h3,
        .theme-light #new-client-modal h3,
        .theme-light #order-modal h3,
        .theme-light #modal-printers-config h3,
        .theme-light #checkout-payment-modal h3,
        .theme-light #ticket-preview-modal h3,
        .theme-light #custom-alert-title,
        .theme-light #custom-alert-modal span {
            color: #0f172a !important;
        }
        .theme-light #options-modal .bg-slate-800,
        .theme-light #new-client-modal .bg-slate-800,
        .theme-light #order-modal .bg-slate-800,
        .theme-light #checkout-payment-modal .bg-slate-800,
        .theme-light #checkout-payment-modal .bg-slate-800\/90,
        .theme-light #ticket-preview-modal .bg-slate-800,
        .theme-light #ticket-preview-modal .bg-slate-800\/90,
        .theme-light #custom-alert-modal .bg-slate-800 {
            background-color: #ffffff !important;
        }
        .theme-light .cpay-key {
            background-color: #f1f5f9 !important;
            border-color: #cbd5e1 !important;
            color: #0f172a !important;
        }
        .theme-light .cpay-key:hover {
            background-color: #e2e8f0 !important;
        }
        #ticket-preview-modal .overflow-y-auto {
            scrollbar-width: thin;
            scrollbar-color: #64748b rgba(15, 23, 42, 0.6);
        }
        #ticket-preview-modal .overflow-y-auto::-webkit-scrollbar {
            width: 10px;
            display: block;
        }
        #ticket-preview-modal .overflow-y-auto::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.7);
            border-radius: 5px;
        }
        #ticket-preview-modal .overflow-y-auto::-webkit-scrollbar-thumb {
            background: #475569;
            border-radius: 5px;
            border: 2px solid rgba(15, 23, 42, 0.7);
        }
        #ticket-preview-modal .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }
        .theme-light #options-modal .option-badge:not(.bg-indigo-600):not(.bg-rose-600):not(.bg-amber-600):not([data-color-btn="true"]) {
            background-color: #f1f5f9 !important;
            color: #334155 !important;
            border-color: #cbd5e1 !important;
        }
        .theme-light #options-modal .bg-slate-900,
        .theme-light #options-modal .bg-slate-900\/70,
        .theme-light #options-modal .bg-slate-900\/80 {
            background-color: #f8fafc !important;
        }
        .theme-light #options-modal .border-slate-700,
        .theme-light #options-modal .border-slate-700\/80,
        .theme-light #options-modal .border-slate-700\/60,
        .theme-light #options-modal .border-slate-800 {
            border-color: #e2e8f0 !important;
        }
        .theme-light #options-modal .text-white {
            color: #0f172a !important;
        }
        .theme-light #options-modal #opt-btn-prev {
            background-color: #f1f5f9 !important;
            color: #334155 !important;
            border-color: #cbd5e1 !important;
        }
        .theme-light #options-modal #opt-btn-quick-add {
            background-color: #e0e7ff !important;
            color: #3730a3 !important;
            border-color: #c7d2fe !important;
        }
        .theme-light #options-modal #modal-notes-input {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border-color: #cbd5e1 !important;
        }
        .theme-light #options-modal .opt-step-tab.bg-slate-900\/60 {
            background-color: #f1f5f9 !important;
            color: #64748b !important;
            border-color: #cbd5e1 !important;
        }
        .theme-light #options-modal .opt-step-tab.bg-emerald-950\/60 {
            background-color: #ecfdf5 !important;
            color: #047857 !important;
            border-color: #a7f3d0 !important;
        }

        /* Order follow-up table */
        .theme-light table {
            background-color: #ffffff !important;
        }
        .theme-light th {
            background-color: #f8fafc !important;
            color: #475569 !important;
            border-bottom-color: #e2e8f0 !important;
        }
        .theme-light td {
            border-bottom-color: #f1f5f9 !important;
            color: #334155 !important;
        }
        .theme-light tr:hover td {
            background-color: #f8fafc !important;
        }
        .theme-light .bg-slate-900\/50 {
            background-color: #ffffff !important;
            border-color: #e2e8f0 !important;
        }

        /* Scrollbars overrides in light theme */
        .theme-light ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        .theme-light ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
        }
        .theme-light ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Stats dashboard */
        .theme-light .grid > div {
            background-color: #ffffff !important;
            border-color: #e2e8f0 !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .theme-light .grid > div .text-white {
            color: #0f172a !important;
        }

        /* Dropdown custom light theme styling */
        .theme-light .absolute.bg-slate-800 {
            background-color: #ffffff !important;
            border-color: #cbd5e1 !important;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        }
        .theme-light .absolute.bg-slate-800 a {
            color: #475569 !important;
            border-color: #e2e8f0 !important;
        }
        .theme-light .absolute.bg-slate-800 a:hover {
            background-color: #f1f5f9 !important;
            color: #0f172a !important;
        }

        /* Footer light theme */
        .theme-light footer {
            background-color: #ffffff !important;
            border-top: 1px solid #e2e8f0 !important;
            color: #64748b !important;
        }
        .theme-light footer .text-slate-200,
        .theme-light footer .text-slate-300 {
            color: #0f172a !important;
        }
        .theme-light footer .text-slate-400,
        .theme-light footer .text-slate-500 {
            color: #64748b !important;
        }
        .theme-light footer .text-slate-600 {
            color: #cbd5e1 !important;
        }
        .theme-light footer .text-indigo-400 {
            color: #4f46e5 !important;
        }
    </style>
    @yield('styles')
</head>
<body class="h-full antialiased overflow-hidden flex flex-col">

    <!-- Header bar (Slim, compact, responsive height) -->
    <header class="bg-slate-800/80 backdrop-blur border-b border-slate-700/50 px-4 sm:px-6 py-2 sm:py-2.5 flex items-center justify-between shrink-0">
        <div class="flex items-center space-x-3">
            <div class="h-8 w-8 rounded-lg bg-indigo-600 flex items-center justify-center shadow-md shadow-indigo-500/20">
                <span class="text-white font-bold font-display text-base">P</span>
            </div>
            <div>
                <h1 class="text-base font-black font-display tracking-wider text-white">
                    PARAD<svg class="h-4.5 w-4.5 inline-block text-indigo-400 align-middle -mt-1 mx-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><rect x="4" y="3" width="16" height="18" rx="2" /><line x1="4" y1="7" x2="20" y2="7" /><circle cx="7" cy="5" r="0.75" fill="currentColor" /><circle cx="10" cy="5" r="0.75" fill="currentColor" /><circle cx="13" cy="5" r="0.75" fill="currentColor" /><circle cx="12" cy="14" r="4" /><circle cx="12" cy="14" r="2.5" stroke-dasharray="3 2" /></svg>U <span class="text-indigo-400 font-medium text-[11px] font-sans tracking-normal lowercase">v2026</span>
                </h1>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="hidden md:flex space-x-1.5">
            <a href="{{ route('checkout.index') }}" 
               class="px-3.5 py-1.5 rounded-lg text-xs font-bold font-display uppercase tracking-wide transition-colors {{ Request::routeIs('checkout.index') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/10' : 'text-slate-300 hover:text-white hover:bg-slate-700/50' }}">
                Caisse Tactile
            </a>
            <a href="{{ route('orders.index') }}" 
               class="px-3.5 py-1.5 rounded-lg text-xs font-bold font-display uppercase tracking-wide transition-colors {{ Request::routeIs('orders.index') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/10' : 'text-slate-300 hover:text-white hover:bg-slate-700/50' }}">
                Suivi Commandes
            </a>
            @if(Auth::check() && Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" 
                   class="px-3.5 py-1.5 rounded-lg text-xs font-bold font-display uppercase tracking-wide transition-colors {{ Request::routeIs('admin.dashboard') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/10' : 'text-slate-300 hover:text-white hover:bg-slate-700/50' }}">
                    Dashboard Admin
                </a>
                <div class="relative inline-block text-left">
                    <button id="gestion-dropdown-btn" class="px-3.5 py-1.5 rounded-lg text-xs font-bold font-display uppercase tracking-wide transition-colors text-slate-300 hover:text-white hover:bg-slate-700/50 flex items-center space-x-1 cursor-pointer">
                        <span>Gestion</span>
                        <svg id="gestion-dropdown-arrow" class="h-3 w-3 transition-transform duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <!-- Dropdown menu -->
                    <div id="gestion-dropdown-menu" class="absolute left-0 mt-1 w-52 rounded-xl bg-slate-800 border border-slate-700/60 shadow-xl opacity-0 invisible transition-all duration-150 z-50 overflow-hidden">
                        <div class="py-1">
                            <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 text-xs font-bold text-slate-300 hover:text-white hover:bg-slate-700/50 transition-colors uppercase font-display">
                                Gestion Caissiers
                            </a>
                            <a href="{{ route('admin.clients.index') }}" class="block px-4 py-2 text-xs font-bold text-slate-300 hover:text-white hover:bg-slate-700/50 transition-colors uppercase font-display border-t border-slate-700/30">
                                Gestion Clients
                            </a>
                            <a href="{{ route('admin.catalog.index') }}" class="block px-4 py-2 text-xs font-bold text-slate-300 hover:text-white hover:bg-slate-700/50 transition-colors uppercase font-display border-t border-slate-700/30">
                                Catégories & Articles
                            </a>
                            <a href="{{ route('admin.prices.index') }}" class="block px-4 py-2 text-xs font-bold text-slate-300 hover:text-white hover:bg-slate-700/50 transition-colors uppercase font-display border-t border-slate-700/30">
                                Gestion des Prix
                            </a>
                            <a href="{{ route('admin.rubrics.index') }}" class="block px-4 py-2 text-xs font-bold text-slate-300 hover:text-white hover:bg-slate-700/50 transition-colors uppercase font-display border-t border-slate-700/30">
                                Rubriques (Dicos)
                            </a>
                            <button type="button" onclick="openTicketSettingsModal()" class="w-full text-left block px-4 py-2 text-xs font-bold text-amber-400 hover:text-white hover:bg-slate-700/50 transition-colors uppercase font-display border-t border-slate-700/30 cursor-pointer">
                                ⚙️ Conditions Reçu
                            </button>
                            <button type="button" onclick="openGlobalBackupModal()" class="w-full text-left block px-4 py-2 text-xs font-bold text-indigo-400 hover:text-white hover:bg-slate-700/50 transition-colors uppercase font-display border-t border-slate-700/30 cursor-pointer">
                                💾 Sauvegardes Base
                            </button>
                        </div>
                    </div>
                </div>
            @endif
        </nav>

        <div class="flex items-center space-x-3 sm:space-x-4">
            <!-- Simple Round Dot Indicator (Green: Online / Red: Offline / Orange: Syncing) -->
            <div id="dual-mode-indicator" onclick="triggerManualSync()" class="cursor-pointer relative flex items-center justify-center p-1.5 rounded-full hover:bg-slate-700/40 transition-colors" title="En Ligne (Cloud) - Cliquer pour vérifier la synchronisation">
                <div id="dual-mode-dot" style="width: 13px; height: 13px; border-radius: 50%; background-color: #22c55e; box-shadow: 0 0 10px rgba(34, 197, 94, 0.9), 0 0 3px #22c55e; border: 2px solid #15803d; transition: all 0.3s ease;"></div>
                <span id="dual-mode-queue" class="hidden absolute -top-1 -right-1 bg-rose-600 text-white text-[9px] font-bold h-4 min-w-[16px] px-1 rounded-full flex items-center justify-center border border-slate-900 shadow">0</span>
            </div>

            <div class="h-6 w-px bg-slate-700/50"></div>

            <!-- Operator Status -->
            <div class="flex items-center space-x-2.5">
                <div class="h-7 w-7 rounded-full bg-slate-700 flex items-center justify-center border border-slate-600">
                    <svg class="h-3.5 w-3.5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div class="text-left">
                    <div class="flex items-center space-x-1.5">
                        <p class="text-[11px] text-slate-400">Opérateur</p>
                        @if(Auth::check())
                            <span class="text-[9px] px-1.5 py-0.2 rounded font-bold uppercase {{ Auth::user()->role === 'admin' ? 'bg-indigo-500/20 text-indigo-400 border border-indigo-500/20' : 'bg-slate-700 text-slate-300' }}">
                                {{ Auth::user()->role === 'admin' ? 'Admin' : 'Caissier' }}
                            </span>
                        @endif
                    </div>
                    <p class="text-xs font-semibold text-slate-200">{{ Auth::user() ? Auth::user()->name : 'Caisse 1' }}</p>
                </div>
            </div>

            <div class="h-6 w-px bg-slate-700/50"></div>

            <!-- Action Controls: Fullscreen + Theme + Logout -->
            <div class="flex items-center space-x-1.5">
                <!-- Printer Configuration Button -->
                <button onclick="openPrinterConfigModal()" id="printer-config-btn" class="p-1.5 text-slate-400 hover:text-indigo-400 transition-colors bg-slate-800 border border-slate-700 rounded-lg hover:border-indigo-500/20 hover:bg-indigo-500/5 cursor-pointer flex items-center justify-center" title="Configurer les Imprimantes (Reçus & Étiquettes)">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                </button>

                <!-- Fullscreen Toggle Button -->
                <button onclick="toggleAppFullscreen()" id="fullscreen-toggle-btn" class="p-1.5 text-slate-400 hover:text-indigo-400 transition-colors bg-slate-800 border border-slate-700 rounded-lg hover:border-indigo-500/20 hover:bg-indigo-500/5 cursor-pointer flex items-center justify-center" title="Plein Écran / Mode Kiosque (F11)">
                    <!-- Expand icon -->
                    <svg id="fullscreen-icon-expand" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                    </svg>
                    <!-- Compress icon (hidden by default) -->
                    <svg id="fullscreen-icon-compress" class="h-4 w-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 9L4 4m0 0h5m-5 0v5m11-5l5 5m0-5h-5m5 0v5M9 15l-5 5m0 0h5m-5 0v-5m11 5l5-5m0 5h-5m5 0v-5" />
                    </svg>
                </button>

                @if(Auth::check())
                    <!-- Theme Toggle Button -->
                    <button onclick="toggleTheme()" class="p-1.5 text-slate-400 hover:text-indigo-400 transition-colors bg-slate-800 border border-slate-700 rounded-lg hover:border-indigo-500/20 hover:bg-indigo-500/5 cursor-pointer flex items-center justify-center" title="Changer de thème">
                        <!-- Sun Icon (visible in dark mode) -->
                        <svg id="theme-icon-sun" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M14 12a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <!-- Moon Icon (visible in light mode) -->
                        <svg id="theme-icon-moon" class="h-4 w-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>

                    <!-- Logout Button -->
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-400 transition-colors bg-slate-800 border border-slate-700 rounded-lg hover:border-rose-500/20 hover:bg-rose-500/5 cursor-pointer flex items-center justify-center" title="Se déconnecter">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </header>

    <!-- Main Workspace -->
    <main class="flex-1 flex overflow-hidden bg-slate-900">
        @yield('content')
    </main>

    <!-- Footer / Copyright Hadi Brikci -->
    <footer class="bg-slate-950/90 border-t border-slate-800/80 px-4 py-1.5 flex flex-wrap items-center justify-between text-[11px] text-slate-400 shrink-0 select-none z-10 gap-y-1">
        <div class="flex items-center space-x-2">
            <span class="font-bold text-slate-200 tracking-wide">PARADOU POS</span>
            <span class="text-slate-600 hidden sm:inline">•</span>
            <span class="text-slate-400 hidden sm:inline">Système Tactile & Gestion</span>
            <span class="text-slate-600">•</span>
            <span class="px-1.5 py-0.5 rounded bg-slate-800/90 border border-slate-700/80 text-indigo-400 font-mono text-[10px] font-bold">{{ config('paradou.version', 'v1.0') }}</span>
        </div>
        <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5">
            <span>© {{ date('Y') }} Tous droits réservés</span>
            <span class="text-slate-600">•</span>
            <span class="text-slate-300 font-medium">Créé et développé par <strong class="text-indigo-400 font-bold tracking-wide">Hadi Brikci</strong></span>
            <span class="text-slate-600">•</span>
            <span class="inline-flex items-center space-x-1 text-slate-300 font-mono">
                <svg class="h-3 w-3 text-emerald-400 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                <a href="tel:0659219309" class="hover:text-emerald-400 transition-colors">0659219309</a>
                <span class="text-slate-600">/</span>
                <a href="tel:0775794463" class="hover:text-emerald-400 transition-colors">0775794463</a>
            </span>
            <span class="text-slate-600">•</span>
            <span class="inline-flex items-center space-x-1 text-slate-300">
                <svg class="h-3 w-3 text-indigo-400 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <a href="mailto:hadibrikci@yahoo.com" class="hover:text-indigo-400 transition-colors">hadibrikci@yahoo.com</a>
            </span>
        </div>
    </footer>

    <!-- JavaScript Clock -->
    <script>
        function updateClock() {
            const now = new Date();
            const timeOptions = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
            const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            
            const timeEl = document.getElementById('clock-time');
            const dateEl = document.getElementById('clock-date');
            
            if(timeEl) timeEl.textContent = now.toLocaleTimeString('fr-FR', timeOptions);
            if(dateEl) {
                const dateStr = now.toLocaleDateString('fr-FR', dateOptions);
                dateEl.textContent = dateStr.charAt(0).toUpperCase() + dateStr.slice(1);
            }
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Theme Toggle Functionality
        const savedTheme = localStorage.getItem('theme') || 'dark';
        if (savedTheme === 'light') {
            document.documentElement.classList.add('theme-light');
        }

        function applyTheme(theme) {
            const htmlEl = document.documentElement;
            const sunIcon = document.getElementById('theme-icon-sun');
            const moonIcon = document.getElementById('theme-icon-moon');
            
            if (theme === 'light') {
                htmlEl.classList.add('theme-light');
                if (sunIcon) sunIcon.classList.add('hidden');
                if (moonIcon) moonIcon.classList.remove('hidden');
            } else {
                htmlEl.classList.remove('theme-light');
                if (sunIcon) sunIcon.classList.remove('hidden');
                if (moonIcon) moonIcon.classList.add('hidden');
            }
        }

        function toggleTheme() {
            const currentTheme = localStorage.getItem('theme') || 'dark';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            localStorage.setItem('theme', newTheme);
            applyTheme(newTheme);
        }

        function initAppLayout() {
            applyTheme(localStorage.getItem('theme') || 'dark');

            // Gestion Dropdown functionality
            const btn = document.getElementById('gestion-dropdown-btn');
            const menu = document.getElementById('gestion-dropdown-menu');
            const arrow = document.getElementById('gestion-dropdown-arrow');

            if (btn && menu) {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isOpen = !menu.classList.contains('invisible');
                    if (isOpen) {
                        menu.classList.add('opacity-0', 'invisible');
                        menu.classList.remove('opacity-100', 'visible');
                        if (arrow) arrow.classList.remove('rotate-180');
                    } else {
                        menu.classList.remove('opacity-0', 'invisible');
                        menu.classList.add('opacity-100', 'visible');
                        if (arrow) arrow.classList.add('rotate-180');
                    }
                });

                document.addEventListener('click', (e) => {
                    if (!btn.contains(e.target) && !menu.contains(e.target)) {
                        menu.classList.add('opacity-0', 'invisible');
                        menu.classList.remove('opacity-100', 'visible');
                        if (arrow) arrow.classList.remove('rotate-180');
                    }
                });
            }
        }

        if (document.readyState === 'loading') {
            window.addEventListener('DOMContentLoaded', initAppLayout);
        } else {
            initAppLayout();
        }

        // -------------------------------------------------------------
        // -------------------------------------------------------------
        // MULTI-PRINTER CONFIGURATION & SILENT ESC/POS ROUTING
        // -------------------------------------------------------------
        function getPrinterConfig() {
            try {
                const saved = localStorage.getItem('pos_printers_cfg');
                if (saved) return JSON.parse(saved);
            } catch(e) {}
            return {
                receiptPrinter: '',
                tagPrinter: '',
                tagFormat: 'standard',
                tagTopOffset: 2,
                autoPrintReceipt: true,
                autoPrintTags: true
            };
        }

        async function getMergedPrinterConfig() {
            let cfg = getPrinterConfig();
            if (window.posDesktop && typeof window.posDesktop.getConfig === 'function') {
                try {
                    const desktopCfg = await window.posDesktop.getConfig();
                    if (desktopCfg) {
                        cfg = { ...cfg, ...desktopCfg };
                        try {
                            localStorage.setItem('pos_printers_cfg', JSON.stringify(cfg));
                        } catch(e) {}
                    }
                } catch (e) {
                    console.warn('Erreur lecture desktop config:', e);
                }
            }
            return cfg;
        }

        // Synchronisation automatique de la configuration au chargement
        document.addEventListener('DOMContentLoaded', async () => {
            await getMergedPrinterConfig();
        });

        async function openPrinterConfigModal() {
            const modal = document.getElementById('modal-printers-config');
            const receiptSelect = document.getElementById('cfg-printer-receipt');
            const tagSelect = document.getElementById('cfg-printer-tags');
            const autoReceipt = document.getElementById('cfg-autoprint-receipt');
            const autoTags = document.getElementById('cfg-autoprint-tags');
            const tagOffsetInput = document.getElementById('cfg-tag-top-offset');
            const tagFormatSelect = document.getElementById('cfg-tag-format');
            const banner = document.getElementById('printer-env-banner');
            
            if (!modal) return;

            // Load saved settings
            let cfg = await getMergedPrinterConfig();

            if (tagFormatSelect) tagFormatSelect.value = cfg.tagFormat || 'standard';
            if (tagOffsetInput) tagOffsetInput.value = cfg.tagTopOffset !== undefined ? cfg.tagTopOffset : ((cfg.tagFormat === 'compact') ? 5 : 2);
            const tagPrintModeSelect = document.getElementById('cfg-tag-print-mode');
            if (tagPrintModeSelect) tagPrintModeSelect.value = cfg.tagPrintMode || 'prompt';

            // Reset dropdowns
            receiptSelect.innerHTML = '<option value="">-- Imprimante par défaut de Windows --</option>';
            tagSelect.innerHTML = '<option value="">-- Imprimante par défaut de Windows --</option>';

            if (window.posDesktop && typeof window.posDesktop.getPrinters === 'function') {
                if (banner) {
                    banner.style.backgroundColor = '#1e1b4b';
                    banner.style.border = '1px solid #6366f1';
                    banner.innerHTML = `<svg class="h-5 w-5 text-indigo-300 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <div class="leading-relaxed">
                        <span class="font-bold text-white block mb-0.5">Impression Thermique Silencieuse (ESC/POS) :</span>
                        <span class="text-indigo-100 font-medium">Les impressions sont envoyées instantanément et directement aux imprimantes sélectionnées sans ouvrir de boîte de dialogue.</span>
                    </div>`;
                }
                try {
                    const printers = await window.posDesktop.getPrinters();
                    printers.forEach(p => {
                        const optR = document.createElement('option');
                        optR.value = p.name;
                        optR.textContent = `${p.displayName || p.name} ${p.isDefault ? '(Par défaut)' : ''}`;
                        if (cfg.receiptPrinter === p.name) optR.selected = true;
                        receiptSelect.appendChild(optR);

                        const optT = document.createElement('option');
                        optT.value = p.name;
                        optT.textContent = `${p.displayName || p.name} ${p.isDefault ? '(Par défaut)' : ''}`;
                        if (cfg.tagPrinter === p.name) optT.selected = true;
                        tagSelect.appendChild(optT);
                    });
                } catch (err) {
                    console.error('Error fetching system printers:', err);
                }
            } else {
                if (banner) {
                    banner.style.backgroundColor = '#451a03';
                    banner.style.border = '1px solid #d97706';
                    banner.innerHTML = `<svg class="h-5 w-5 text-amber-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    <div class="leading-relaxed text-amber-100">
                        <span class="font-bold text-white block mb-0.5">Mode Navigateur Web :</span>
                        Pour bénéficier de l'impression thermique silencieuse directe (ESC/POS) et gérer deux imprimantes distinctes en simultané, lancez l'application <b>Paradou POS Desktop</b>.
                    </div>`;
                }
            }

            modal.style.display = 'flex';
        }

        function closePrinterConfigModal() {
            const modal = document.getElementById('modal-printers-config');
            if (modal) modal.style.display = 'none';
        }

        async function savePrinterConfig() {
            const receiptPrinter = document.getElementById('cfg-printer-receipt').value;
            const tagPrinter = document.getElementById('cfg-printer-tags').value;
            const tagFormat = document.getElementById('cfg-tag-format')?.value || 'standard';
            const autoPrintReceipt = document.getElementById('cfg-autoprint-receipt').checked;
            const autoPrintTags = document.getElementById('cfg-autoprint-tags').checked;
            const tagTopOffset = parseInt(document.getElementById('cfg-tag-top-offset')?.value || 2);
            const tagPrintMode = document.getElementById('cfg-tag-print-mode')?.value || 'prompt';

            const cfg = {
                receiptPrinter,
                tagPrinter,
                tagFormat,
                tagTopOffset,
                tagPrintMode,
                autoPrintReceipt,
                autoPrintTags
            };

            localStorage.setItem('pos_printers_cfg', JSON.stringify(cfg));

            if (window.posDesktop && typeof window.posDesktop.saveConfig === 'function') {
                try {
                    const current = await window.posDesktop.getConfig();
                    await window.posDesktop.saveConfig({ ...current, ...cfg });
                } catch(e) {
                    console.error('Erreur sauvegarde config Desktop:', e);
                }
            }

            closePrinterConfigModal();
            showAppAlert("Configuration des imprimantes enregistrée avec succès !", "success", "Imprimantes Configurées");
        }

        async function testPrinter(role) {
            const cfg = await getMergedPrinterConfig();
            const targetPrinter = role === 'receipt' 
                ? (document.getElementById('cfg-printer-receipt')?.value || cfg.receiptPrinter)
                : (document.getElementById('cfg-printer-tags')?.value || cfg.tagPrinter);

            const now = new Date().toLocaleTimeString('fr-FR');
            let testHtml = '';

            if (role === 'receipt') {
                testHtml = '<div style="font-family: monospace; width: 72mm; padding: 10px; font-size: 13px; text-align: center; color: #000;">'
                    + '<h2 style="margin: 5px 0; font-size: 16px; font-weight: 900;">PARADOU PRESSING</h2>'
                    + '<div>*** TEST IMPRIMANTE REÇU CLIENT ***</div>'
                    + '<div style="border-top: 1px dashed #000; margin: 8px 0;"></div>'
                    + '<p style="margin: 4px 0;">Périphérique : <b>' + (targetPrinter || 'Défaut Windows') + '</b></p>'
                    + '<p style="margin: 4px 0;">Heure du test : ' + now + '</p>'
                    + '<p style="color: green; font-weight: bold; margin: 6px 0;">STATUT : CONNEXION RÉUSSIE !</p>'
                    + '<div style="border-top: 1px dashed #000; margin: 8px 0;"></div>'
                    + '<p style="font-size: 11px; margin: 0;">Imprimante dédiée aux Factures & Reçus Clients 80mm.</p>'
                    + '</div>';
            } else {
                const format = document.getElementById('cfg-tag-format')?.value || cfg.tagFormat || 'standard';
                const isCompact = format === 'compact' || format === '45x20' || format === '40x20';
                const defaultOffset = isCompact ? 5 : 2;
                const offset = parseInt(document.getElementById('cfg-tag-top-offset')?.value || cfg.tagTopOffset || defaultOffset);
                const tagWidth = isCompact ? '40mm' : '45mm';
                const tagHeight = isCompact ? '20mm' : '34mm';
                const cardHeight = isCompact ? 'calc(20mm - ' + offset + 'mm - 0.5mm)' : 'calc(34mm - ' + offset + 'mm - 2mm)';
                const cardBorder = isCompact ? 'none' : '2px solid #000';
                const fontSize = isCompact ? '25px' : '26px';
                const wrapperWidth = isCompact ? '39mm' : '43mm';
                testHtml = '<style>@page { size: ' + tagWidth + ' ' + tagHeight + '; margin: 0; } html, body { width: ' + tagWidth + '; height: ' + tagHeight + '; margin: 0; overflow: hidden; }</style><div style="font-family: Arial, sans-serif; width: ' + wrapperWidth + '; margin: 0 auto; padding-top: ' + offset + 'mm; padding-left: 0.5mm; padding-right: 0.5mm; text-align: center; color: #000; background: #fff;">'
                    + '<div style="border: ' + cardBorder + '; padding: 1px; background: #fff; color: #000; height: ' + cardHeight + '; display: flex; flex-direction: column; justify-content: space-between;">'
                    + '<div style="font-size: ' + fontSize + '; font-weight: 900; letter-spacing: 2px; margin: auto 0;">#TEST</div>'
                    + '<div style="font-size: 7.5px; font-weight: bold; border-top: 1px dashed #000; padding-top: 1px;">OK (' + (targetPrinter || 'Défaut') + ')</div>'
                    + '</div></div>';
            }

            if (window.posDesktop && typeof window.posDesktop.silentPrint === 'function') {
                try {
                    const res = await window.posDesktop.silentPrint(testHtml, targetPrinter, { singlePage: role === 'tags' });
                    if (res && res.success === false) {
                        showAppAlert(`Échec du test : ${res.error || 'Erreur inconnue'}`, "error", "Erreur d'impression");
                    } else {
                        showAppAlert(`Ticket test envoyé avec succès à l'imprimante "${targetPrinter || 'Par défaut'}" !`, "success", "Test Réussi");
                    }
                } catch(e) {
                    showAppAlert(`Erreur lors du test : ${e.message}`, "error", "Erreur");
                }
            } else {
                // Browser popup fallback
                const win = window.open('', '_blank', 'width=400,height=500');
                if (win) {
                    win.document.write(testHtml);
                    win.document.close();
                    win.focus();
                    setTimeout(() => { win.print(); }, 300);
                }
            }
        }

        let pendingTagPrintInfo = null;

        function promptTagCountAndPrint(orderId, defaultCount = 1, onDoneCallback = null) {
            pendingTagPrintInfo = { orderId, onDoneCallback };
            const modal = document.getElementById('pos-tag-count-modal');
            const input = document.getElementById('modal-tag-count-input');
            if (input) {
                input.value = Math.max(1, parseInt(defaultCount || 1, 10));
            }
            updateTagCountBtnText();
            if (modal) {
                modal.style.display = 'flex';
                setTimeout(() => { 
                    if (input) { 
                        input.focus(); 
                        input.select(); 
                    } 
                }, 100);
            }
        }

        function closeTagCountModal(runCallback = true) {
            const modal = document.getElementById('pos-tag-count-modal');
            if (modal) modal.style.display = 'none';
            if (pendingTagPrintInfo && pendingTagPrintInfo.onDoneCallback && runCallback) {
                const cb = pendingTagPrintInfo.onDoneCallback;
                pendingTagPrintInfo = null;
                cb();
            } else {
                pendingTagPrintInfo = null;
            }
        }

        function setModalTagCount(val) {
            const input = document.getElementById('modal-tag-count-input');
            if (input) {
                input.value = Math.max(1, parseInt(val || 1, 10));
                updateTagCountBtnText();
            }
        }

        function adjustModalTagCount(delta) {
            const input = document.getElementById('modal-tag-count-input');
            if (input) {
                let current = parseInt(input.value || '1', 10);
                if (isNaN(current)) current = 1;
                let newVal = Math.max(1, current + delta);
                input.value = newVal;
                updateTagCountBtnText();
            }
        }

        function updateTagCountBtnText() {
            const input = document.getElementById('modal-tag-count-input');
            const label = document.getElementById('confirm-tag-count-label');
            if (input && label) {
                let val = parseInt(input.value || '1', 10);
                if (isNaN(val) || val < 1) val = 1;
                label.textContent = val;
            }
        }

        async function confirmTagCountAndPrint() {
            if (!pendingTagPrintInfo) return;
            const input = document.getElementById('modal-tag-count-input');
            let count = parseInt(input ? input.value : '1', 10);
            if (isNaN(count) || count < 1) count = 1;
            
            const targetOrderId = pendingTagPrintInfo.orderId;
            const cb = pendingTagPrintInfo.onDoneCallback;
            
            // Masquer le modal immédiatement
            const modal = document.getElementById('pos-tag-count-modal');
            if (modal) modal.style.display = 'none';
            pendingTagPrintInfo = null;

            // Exécuter l'impression avec le nombre sélectionné
            if (targetOrderId) {
                await printOrder(targetOrderId, 'tags', count, true);
            }

            // Exécuter la fonction de rappel (ex: message de succès & réinitialisation caisse)
            if (typeof cb === 'function') {
                cb();
            }
        }

        // Global function for printing without opening new windows (Multi-Printer Silent ESC/POS Routing)
        async function printOrder(orderId, type = 'all', tagCount = null, skipPrompt = false) {
            const cfg = await getMergedPrinterConfig();
            const tagFormat = cfg.tagFormat || 'standard';
            const isCompact = tagFormat === 'compact' || tagFormat === '40x20';
            const tagOffset = cfg.tagTopOffset !== undefined ? cfg.tagTopOffset : (isCompact ? 5 : 2);
            const tagPrintMode = cfg.tagPrintMode || 'prompt';

            // Si impression d'étiquettes seules et nombre non spécifié : afficher le sélecteur tactile rapide
            if (type === 'tags' && tagCount === null && !skipPrompt && tagPrintMode === 'prompt') {
                promptTagCountAndPrint(orderId);
                return;
            }

            const countQuery = (tagCount && tagCount > 0) ? `&count=${tagCount}` : '';

            // 1. Silent ESC/POS Printing via Electron Desktop
            if (window.posDesktop && typeof window.posDesktop.silentPrint === 'function') {
                try {
                    // Type: 'ticket' -> Ticket Reçu Client (Facture comptoir)
                    if (type === 'ticket') {
                        const r = await fetch(`/orders/${orderId}/print-ticket?silent=1`);
                        const html = await r.text();
                        await window.posDesktop.silentPrint(html, cfg.receiptPrinter || '');
                        return;
                    }

                    // Type: 'tags' -> Étiquettes Cintres (Nombre sélectionné ou automatique)
                    if (type === 'tags') {
                        const r = await fetch(`/orders/${orderId}/print-tags?offset=${tagOffset}&format=${tagFormat}${countQuery}`);
                        const html = await r.text();
                        await window.posDesktop.silentPrint(html, cfg.tagPrinter || '');
                        return;
                    }

                    // Type: 'all' -> Validation commande / Impression automatique
                    if (type === 'all') {
                        // Cas A: Deux imprimantes distinctes sont configurées (Reçu + Étiquettes)
                        if (cfg.receiptPrinter && cfg.tagPrinter && cfg.receiptPrinter !== cfg.tagPrinter) {
                            if (cfg.autoPrintReceipt !== false) {
                                fetch(`/orders/${orderId}/print-ticket?silent=1`)
                                    .then(r => r.text())
                                    .then(html => window.posDesktop.silentPrint(html, cfg.receiptPrinter))
                                    .catch(e => console.error('Erreur print ticket:', e));
                            }
                            if (cfg.autoPrintTags !== false) {
                                fetch(`/orders/${orderId}/print-tags?offset=${tagOffset}&format=${tagFormat}${countQuery}`)
                                    .then(r => r.text())
                                    .then(html => window.posDesktop.silentPrint(html, cfg.tagPrinter))
                                    .catch(e => console.error('Erreur print tags:', e));
                            }
                            return;
                        }

                        // Cas B: Seule l'imprimante d'étiquettes / cintres est configurée (ex: Xprinter XP-420B)
                        if ((!cfg.receiptPrinter && cfg.tagPrinter) || (cfg.receiptPrinter === cfg.tagPrinter && cfg.tagPrinter)) {
                            if (cfg.autoPrintTags !== false) {
                                const r = await fetch(`/orders/${orderId}/print-tags?offset=${tagOffset}&format=${tagFormat}${countQuery}`);
                                const html = await r.text();
                                await window.posDesktop.silentPrint(html, cfg.tagPrinter);
                            }
                            return;
                        }

                        // Cas C: Seule l'imprimante de reçu est configurée
                        if (cfg.receiptPrinter && !cfg.tagPrinter) {
                            if (cfg.autoPrintReceipt !== false) {
                                const r = await fetch(`/orders/${orderId}/print-ticket?silent=1`);
                                const html = await r.text();
                                await window.posDesktop.silentPrint(html, cfg.receiptPrinter);
                            }
                            return;
                        }

                        // Cas D: Imprimante par défaut Windows
                        if (cfg.autoPrintTags !== false) {
                            const r = await fetch(`/orders/${orderId}/print-tags?offset=${tagOffset}&format=${tagFormat}${countQuery}`);
                            const html = await r.text();
                            await window.posDesktop.silentPrint(html, cfg.tagPrinter || cfg.receiptPrinter || '');
                        }
                        return;
                    }
                } catch (err) {
                    console.error('Erreur silent print Electron:', err);
                }
            }

            // 2. Fallback Navigateur Standard (Offscreen iframe)
            const targetType = (type === 'all') ? 'tags' : type;
            const oldIframe = document.getElementById('global-print-iframe');
            if (oldIframe) {
                oldIframe.remove();
            }
            const iframe = document.createElement('iframe');
            iframe.id = 'global-print-iframe';
            iframe.style.position = 'fixed';
            iframe.style.top = '0';
            iframe.style.left = '0';
            iframe.style.width = targetType === 'tags' ? '45mm' : '80mm';
            iframe.style.height = targetType === 'tags' ? (tagFormat === 'compact' ? '20mm' : '34mm') : '300mm';
            iframe.style.border = 'none';
            iframe.style.visibility = 'hidden';
            iframe.style.zIndex = '-9999';
            const urlQuery = targetType === 'tags' ? `?offset=${tagOffset}&format=${tagFormat}${countQuery}` : `?silent=1`;
            iframe.src = `/orders/${orderId}/print-${targetType}${urlQuery}`;
            
            iframe.onload = function() {
                setTimeout(() => {
                    try {
                        iframe.contentWindow.focus();
                        iframe.contentWindow.print();
                    } catch (e) {
                        console.error('Erreur impression iframe, ouverture fenetre secours:', e);
                        window.open(`/orders/${orderId}/print-${targetType}${urlQuery}`, '_blank', 'width=320,height=600');
                    }
                }, 400);
            };
            document.body.appendChild(iframe);
        }

        // Custom Alert Logic
        let customAlertCallback = null;

        function showAppAlert(message, type = 'info', title = 'Notification', callback = null) {
            const modal = document.getElementById('custom-alert-modal');
            const msgEl = document.getElementById('custom-alert-message');
            const titleEl = document.getElementById('custom-alert-title');
            const container = document.getElementById('custom-alert-icon-container');
            
            const iconSuccess = document.getElementById('custom-alert-icon-success');
            const iconError = document.getElementById('custom-alert-icon-error');
            const iconInfo = document.getElementById('custom-alert-icon-info');
            
            msgEl.textContent = message;
            titleEl.textContent = title;
            customAlertCallback = callback;
            
            iconSuccess.classList.add('hidden');
            iconError.classList.add('hidden');
            iconInfo.classList.add('hidden');
            
            container.className = "h-12 w-12 rounded-full flex items-center justify-center mb-4";
            
            if (type === 'success') {
                iconSuccess.classList.remove('hidden');
                container.classList.add('bg-emerald-500/10');
            } else if (type === 'error') {
                iconError.classList.remove('hidden');
                container.classList.add('bg-rose-500/10');
            } else {
                iconInfo.classList.remove('hidden');
                container.classList.add('bg-indigo-500/10');
            }
            
            modal.classList.remove('hidden');
            modal.querySelector('.transform').classList.remove('scale-95');
            modal.querySelector('.transform').classList.add('scale-100');
            
            document.getElementById('custom-alert-ok-btn').focus();
        }

        function closeAppAlert() {
            const modal = document.getElementById('custom-alert-modal');
            modal.querySelector('.transform').classList.remove('scale-100');
            modal.querySelector('.transform').classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
                if (customAlertCallback) {
                    customAlertCallback();
                    customAlertCallback = null;
                }
            }, 100);
        }

        // ================= FULLSCREEN LOGIC =================
        function toggleAppFullscreen() {
            if (window.posDesktop && typeof window.posDesktop.toggleFullscreen === 'function') {
                window.posDesktop.toggleFullscreen().then(isFull => {
                    updateFullscreenIcons(isFull);
                }).catch(() => {
                    fallbackHtmlFullscreen();
                });
            } else {
                fallbackHtmlFullscreen();
            }
        }

        function fallbackHtmlFullscreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().then(() => updateFullscreenIcons(true)).catch(() => {});
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen().then(() => updateFullscreenIcons(false)).catch(() => {});
                }
            }
        }

        function updateFullscreenIcons(isFull) {
            const expand = document.getElementById('fullscreen-icon-expand');
            const compress = document.getElementById('fullscreen-icon-compress');
            if (expand && compress) {
                if (isFull) {
                    expand.classList.add('hidden');
                    compress.classList.remove('hidden');
                } else {
                    expand.classList.remove('hidden');
                    compress.classList.add('hidden');
                }
            }
        }

        document.addEventListener('fullscreenchange', () => {
            updateFullscreenIcons(!!document.fullscreenElement);
        });

        window.addEventListener('keydown', (e) => {
            if (e.key === 'F11') {
                e.preventDefault();
                toggleAppFullscreen();
            }
        });

        // ================= DUAL-MODE ONLINE / OFFLINE WATCHDOG =================
        window.isAppSyncing = false;

        function updateDualModeStatus() {
            const btn = document.getElementById('dual-mode-indicator');
            const dot = document.getElementById('dual-mode-dot');
            const queueBadge = document.getElementById('dual-mode-queue');
            if (!btn || !dot) return;

            const queue = JSON.parse(localStorage.getItem('pos_pending_offline_orders') || '[]');
            const isOnline = navigator.onLine;

            if (queue.length > 0 && queueBadge) {
                queueBadge.classList.remove('hidden');
                queueBadge.textContent = queue.length;
            } else if (queueBadge) {
                queueBadge.classList.add('hidden');
            }

            // Vert: En Ligne | Rouge: Offline | Orange: Synchronisation
            if (!isOnline) {
                dot.style.backgroundColor = '#ef4444';
                dot.style.boxShadow = '0 0 10px rgba(239, 68, 68, 0.9), 0 0 3px #ef4444';
                dot.style.borderColor = '#b91c1c';
                dot.className = "animate-pulse";
                btn.title = "Hors-Ligne (Mode Secours) - " + (queue.length ? queue.length + " commande(s) locale(s) en attente" : "Connexion coupée");
            } else if (window.isAppSyncing) {
                dot.style.backgroundColor = '#f97316';
                dot.style.boxShadow = '0 0 10px rgba(249, 115, 22, 0.9), 0 0 3px #f97316';
                dot.style.borderColor = '#c2410c';
                dot.className = "animate-ping";
                btn.title = "Synchronisation avec le Cloud en cours...";
            } else {
                dot.style.backgroundColor = '#22c55e';
                dot.style.boxShadow = '0 0 10px rgba(34, 197, 94, 0.9), 0 0 3px #22c55e';
                dot.style.borderColor = '#15803d';
                dot.className = "";
                btn.title = "En Ligne (Cloud) - Tout est synchronisé";
            }
        }

        function triggerManualSync() {
            if (!navigator.onLine) {
                showAppAlert("La caisse fonctionne actuellement en MODE SECOURS HORS-LIGNE.\n\nVos commandes et tickets sont sécurisés localement et seront synchronisés automatiquement dès le rétablissement de la connexion Internet.", "info", "Mode Secours Actif");
                return;
            }
            const queue = JSON.parse(localStorage.getItem('pos_pending_offline_orders') || '[]');
            if (queue.length === 0) {
                showAppAlert("Toutes les commandes sont à jour et synchronisées avec le Cloud !", "success", "En Ligne & Synchronisé");
                return;
            }
            window.isAppSyncing = true;
            updateDualModeStatus();
            
            if (typeof syncOfflineOrdersIfAny === 'function') {
                syncOfflineOrdersIfAny();
            }

            setTimeout(() => {
                window.isAppSyncing = false;
                updateDualModeStatus();
                showAppAlert(`${queue.length} commande(s) transmise(s) au Cloud avec succès !`, "success", "Synchronisation Réussie");
            }, 1500);
        }

        window.addEventListener('online', () => {
            updateDualModeStatus();
            if (typeof syncOfflineOrdersIfAny === 'function') syncOfflineOrdersIfAny();
        });
        window.addEventListener('offline', updateDualModeStatus);
        setInterval(updateDualModeStatus, 4000);
        document.addEventListener('DOMContentLoaded', updateDualModeStatus);

        // -------------------------------------------------------------
        // TICKET PREVIEW MODAL (RECEIPT & HANGER TAGS)
        // -------------------------------------------------------------
        let currentPreviewOrderId = null;
        let currentPreviewType = 'ticket';

        window.openTicketPreview = function(orderId, ticketNumber = '', defaultType = 'ticket') {
            if (!orderId) {
                console.warn('openTicketPreview appelé sans identifiant de commande.');
                return;
            }
            currentPreviewOrderId = orderId;
            currentPreviewType = defaultType || 'ticket';

            const modal = document.getElementById('ticket-preview-modal');
            const ticketNoElem = document.getElementById('preview-ticket-number');
            if (ticketNoElem) {
                ticketNoElem.textContent = ticketNumber ? `#${ticketNumber}` : `#${orderId}`;
            }

            if (modal) {
                modal.classList.remove('hidden');
                modal.style.setProperty('display', 'flex', 'important');
            }

            try {
                switchPreviewTab(defaultType || 'ticket');
            } catch (err) {
                console.error('Erreur switchPreviewTab:', err);
            }
        };

        window.closeTicketPreview = function() {
            const modal = document.getElementById('ticket-preview-modal');
            if (modal) {
                modal.classList.add('hidden');
                modal.style.setProperty('display', 'none', 'important');
            }
            const iframe = document.getElementById('ticket-preview-iframe');
            if (iframe) {
                iframe.src = 'about:blank';
            }
            currentPreviewOrderId = null;
        };

        // Close ticket preview modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' || e.key === 'Esc') {
                const settingsModal = document.getElementById('ticket-settings-modal');
                if (settingsModal && settingsModal.style.display !== 'none' && !settingsModal.classList.contains('hidden')) {
                    closeTicketSettingsModal();
                    e.stopPropagation();
                    return;
                }
                const modal = document.getElementById('ticket-preview-modal');
                if (modal && modal.style.display !== 'none' && !modal.classList.contains('hidden')) {
                    closeTicketPreview();
                }
            }
        });

        let defaultTicketConditionsText = @json(\App\Services\TicketSettingsService::getDefaultConditions());
        let defaultTicketFooterText = @json(\App\Services\TicketSettingsService::getDefaultFooterMessage());

        window.openTicketSettingsModal = function() {
            const modal = document.getElementById('ticket-settings-modal');
            if (!modal) return;

            // Fetch current settings via API
            fetch("{{ route('admin.ticket-settings.get') }}", {
                headers: { 'Accept': 'application/json' }
            })
            .then(r => r.json())
            .then(res => {
                if (res.success && res.data) {
                    const conditionsInput = document.getElementById('ticket-conditions-input');
                    const footerInput = document.getElementById('ticket-footer-message-input');
                    if (conditionsInput) conditionsInput.value = res.data.conditions || res.default_conditions;
                    if (footerInput) footerInput.value = res.data.footer_message || res.default_footer;
                    if (res.default_conditions) defaultTicketConditionsText = res.default_conditions;
                    if (res.default_footer) defaultTicketFooterText = res.default_footer;
                }
            })
            .catch(err => {
                console.error('Erreur chargement paramètres ticket:', err);
            });

            modal.style.setProperty('display', 'flex', 'important');
            modal.classList.remove('hidden');
            setTimeout(() => {
                document.getElementById('ticket-conditions-input')?.focus();
            }, 100);
        };

        window.closeTicketSettingsModal = function() {
            const modal = document.getElementById('ticket-settings-modal');
            if (modal) {
                modal.style.setProperty('display', 'none', 'important');
                modal.classList.add('hidden');
            }
        };

        window.resetTicketConditionsDefault = function() {
            if (confirm("Voulez-vous rétablir le texte des conditions par défaut ?")) {
                const conditionsInput = document.getElementById('ticket-conditions-input');
                const footerInput = document.getElementById('ticket-footer-message-input');
                if (conditionsInput) conditionsInput.value = defaultTicketConditionsText;
                if (footerInput) footerInput.value = defaultTicketFooterText;
            }
        };

        window.saveTicketSettings = function(event) {
            event.preventDefault();
            const btn = document.getElementById('btn-save-ticket-settings');
            const conditionsInput = document.getElementById('ticket-conditions-input');
            const footerInput = document.getElementById('ticket-footer-message-input');
            const conditions = conditionsInput ? conditionsInput.value : '';
            const footerMessage = footerInput ? footerInput.value : '';

            if (!conditions.trim()) {
                alert("Veuillez saisir un texte pour les conditions.");
                return;
            }

            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span>Enregistrement...</span>';
            }

            fetch("{{ route('admin.ticket-settings.update') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    conditions: conditions,
                    footer_message: footerMessage
                })
            })
            .then(r => r.json())
            .then(res => {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = `<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg><span>Enregistrer les Modifications</span>`;
                }

                if (res.success) {
                    closeTicketSettingsModal();
                    // Refresh preview iframe if open and showing receipt
                    const iframe = document.getElementById('ticket-preview-iframe');
                    if (iframe && iframe.src && iframe.src !== 'about:blank' && currentPreviewType === 'ticket' && currentPreviewOrderId) {
                        iframe.src = `/orders/${currentPreviewOrderId}/print-ticket?preview=1&_t=${Date.now()}`;
                    }
                    if (typeof showAppAlert === 'function') {
                        showAppAlert("Conditions Enregistrées", "Les conditions du ticket ont été mises à jour avec succès !", "success");
                    } else {
                        alert("Les conditions du ticket ont été mises à jour avec succès !");
                    }
                } else {
                    alert(res.message || "Une erreur est survenue lors de l'enregistrement.");
                }
            })
            .catch(err => {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = `<span>Enregistrer</span>`;
                }
                console.error('Erreur sauvegarde:', err);
                alert("Erreur réseau lors de l'enregistrement.");
            });
        };

        window.switchPreviewTab = function(type) {
            currentPreviewType = type;
            const tabTicket = document.getElementById('tab-preview-ticket');
            const tabTags = document.getElementById('tab-preview-tags');
            const iframe = document.getElementById('ticket-preview-iframe');
            const printLabel = document.getElementById('preview-print-btn-label');

            if (type === 'ticket') {
                if (tabTicket) {
                    tabTicket.className = 'px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center space-x-1.5 cursor-pointer bg-indigo-600 text-white shadow-sm shadow-indigo-600/30';
                }
                if (tabTags) {
                    tabTags.className = 'px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center space-x-1.5 cursor-pointer bg-slate-800 text-slate-300 hover:text-white hover:bg-slate-700';
                }
                if (iframe) {
                    iframe.src = `/orders/${currentPreviewOrderId}/print-ticket?preview=1`;
                }
                if (printLabel) printLabel.textContent = 'Imprimer le Reçu';
            } else {
                if (tabTags) {
                    tabTags.className = 'px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center space-x-1.5 cursor-pointer bg-amber-600 text-white shadow-sm shadow-amber-600/30';
                }
                if (tabTicket) {
                    tabTicket.className = 'px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center space-x-1.5 cursor-pointer bg-slate-800 text-slate-300 hover:text-white hover:bg-slate-700';
                }
                if (iframe) {
                    iframe.src = `/orders/${currentPreviewOrderId}/print-tags?preview=1`;
                }
                if (printLabel) printLabel.textContent = 'Imprimer le Cintre';
            }

            if (iframe) {
                iframe.onload = () => {
                    try {
                        const doc = iframe.contentDocument || iframe.contentWindow.document;
                        if (doc) {
                            // Forward Escape key pressed inside iframe to close modal
                            doc.addEventListener('keydown', (e) => {
                                if (e.key === 'Escape' || e.key === 'Esc') {
                                    closeTicketPreview();
                                }
                            });
                        }
                    } catch(e) {}
                };
            }
        };

        window.printFromPreview = function() {
            if (currentPreviewOrderId) {
                printOrder(currentPreviewOrderId, currentPreviewType);
            }
        };
    </script>

    <!-- Modal Configuration Imprimantes Multi-Rôles -->
    <div id="modal-printers-config" class="fixed inset-0 items-center justify-center p-4 overflow-y-auto" style="display: none; background: rgba(7, 11, 25, 0.94); backdrop-filter: blur(28px) saturate(180%); -webkit-backdrop-filter: blur(28px) saturate(180%); z-index: 999998;">
        <div class="rounded-2xl w-full max-w-lg p-6 flex flex-col space-y-5 text-left my-auto max-h-[85vh] overflow-y-auto" style="background-color: #0f172a; border: 1px solid rgba(99, 102, 241, 0.4); box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.95), 0 0 40px rgba(79, 70, 229, 0.25);">
            <!-- Modal Header -->
            <div class="flex items-center justify-between pb-3.5 border-b border-slate-700/90">
                <div class="flex items-center space-x-3">
                    <div class="h-10 w-10 rounded-xl bg-indigo-600/30 text-indigo-400 flex items-center justify-center border border-indigo-500/40 shadow-inner">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-white font-display tracking-wide">Configuration des Imprimantes</h3>
                        <p class="text-xs text-indigo-200 font-medium">Routage automatique des tickets de caisse et des étiquettes cintres</p>
                    </div>
                </div>
                <button type="button" onclick="closePrinterConfigModal()" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-slate-800 transition-colors cursor-pointer" title="Fermer">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <!-- Banner info for Desktop vs Browser -->
            <div id="printer-env-banner" class="rounded-xl p-3.5 flex items-start space-x-3 text-xs shadow-md" style="background-color: #1e1b4b; border: 1px solid #6366f1;">
                <svg class="h-5 w-5 text-indigo-300 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <div class="leading-relaxed">
                    <span class="font-bold text-white block mb-0.5">Impression Thermique Silencieuse (ESC/POS) :</span>
                    <span class="text-indigo-100 font-medium">Les impressions sont envoyées instantanément et directement aux imprimantes sélectionnées sans ouvrir de boîte de dialogue.</span>
                </div>
            </div>

            <div class="space-y-4">
                <!-- Imprimante 1 : Reçus Clients (Ticket Facture 80mm) -->
                <div class="p-4 rounded-xl space-y-3 shadow-md" style="background-color: #1e293b; border: 1px solid #334155;">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-black text-white uppercase tracking-wider flex items-center space-x-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-400 shadow-[0_0_8px_#34d399] inline-block"></span>
                            <span>1. Imprimante Reçu Client (Facture Comptoir)</span>
                        </label>
                        <span class="text-xs font-bold text-emerald-300 bg-emerald-950/90 border border-emerald-500/50 px-2.5 py-0.5 rounded-md">80mm</span>
                    </div>
                    <div class="flex space-x-2">
                        <select id="cfg-printer-receipt" class="flex-1 rounded-xl px-3.5 py-2.5 text-xs text-white font-medium focus:outline-none transition-colors shadow-inner" style="background-color: #0b0f19; border: 1px solid #475569;">
                            <option value="">-- Imprimante par défaut de Windows --</option>
                        </select>
                        <button type="button" onclick="testPrinter('receipt')" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-xl transition-all shadow-md shadow-indigo-600/30 active:scale-95 flex items-center space-x-1.5 shrink-0 cursor-pointer" title="Lancer un ticket test">
                            <span>Test Reçu</span>
                        </button>
                    </div>
                    <p class="text-xs text-slate-200 font-normal">Ticket remis au client au comptoir lors du dépôt et du retrait des vêtements.</p>
                </div>

                <!-- Imprimante 2 : Étiquettes Laverie / Cintres -->
                <div class="p-4 rounded-xl space-y-3 shadow-md" style="background-color: #1e293b; border: 1px solid #334155;">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-black text-white uppercase tracking-wider flex items-center space-x-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-indigo-400 shadow-[0_0_8px_#818cf8] inline-block"></span>
                            <span>2. Imprimante Étiquettes Laverie (Cintres / Vêtements)</span>
                        </label>
                        <span class="text-xs font-bold text-indigo-300 bg-indigo-950/90 border border-indigo-500/50 px-2.5 py-0.5 rounded-md">45 × 34 mm</span>
                    </div>
                    <div class="flex space-x-2">
                        <select id="cfg-printer-tags" class="flex-1 rounded-xl px-3.5 py-2.5 text-xs text-white font-medium focus:outline-none transition-colors shadow-inner" style="background-color: #0b0f19; border: 1px solid #475569;">
                            <option value="">-- Imprimante par défaut de Windows --</option>
                        </select>
                        <button type="button" onclick="testPrinter('tags')" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-xl transition-all shadow-md shadow-indigo-600/30 active:scale-95 flex items-center space-x-1.5 shrink-0 cursor-pointer" title="Lancer une étiquette test">
                            <span>Test Étiquette</span>
                        </button>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-slate-700/60 mt-2">
                        <div class="flex items-center justify-between">
                            <label for="cfg-tag-format" class="text-xs font-semibold text-slate-300 flex items-center space-x-1 cursor-pointer">
                                <span>📐 Format Étiquette :</span>
                            </label>
                            <select id="cfg-tag-format" class="rounded-lg px-2.5 py-1 text-xs text-white font-semibold focus:outline-none transition-colors"
                                     style="background-color: #0b0f19; border: 1px solid #475569;">
                                <option value="standard">Standard Avec Cadre (45 × 34 mm)</option>
                                <option value="compact">Compact Sans Cadre (40 × 20 mm)</option>
                            </select>
                        </div>
                        <div class="flex items-center justify-between">
                            <label for="cfg-tag-top-offset" class="text-xs font-semibold text-slate-300 flex items-center space-x-1 cursor-pointer">
                                <span>↕️ Marge haute :</span>
                            </label>
                            <div class="flex items-center space-x-1.5">
                                <input type="number" id="cfg-tag-top-offset" min="0" max="20" step="1" value="2"
                                       class="w-16 rounded-lg px-2.5 py-1 text-xs text-white font-mono text-center focus:outline-none"
                                       style="background-color: #0b0f19; border: 1px solid #475569;">
                                <span class="text-xs text-indigo-300 font-bold">mm</span>
                            </div>
                        </div>
                    </div>
                    <p class="text-xs text-slate-200 font-normal">Étiquettes agrafées sur les cintres avec le gros numéro de commande pour l'atelier.</p>
                </div>

                <!-- Options automatiques -->
                <div class="p-4 rounded-xl space-y-2.5 shadow-md" style="background-color: #1e293b; border: 1px solid #334155;">
                    <span class="text-xs font-bold text-white tracking-wide">Comportement lors de l'encaissement d'une commande :</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <label class="flex items-center space-x-2.5 cursor-pointer text-xs font-medium text-slate-100 hover:text-white transition-colors">
                            <input type="checkbox" id="cfg-autoprint-receipt" checked class="rounded border-slate-500 text-indigo-600 focus:ring-indigo-500 bg-slate-900 h-4 w-4">
                            <span>Imprimer automatiquement le Reçu</span>
                        </label>
                        <label class="flex items-center space-x-2.5 cursor-pointer text-xs font-medium text-slate-100 hover:text-white transition-colors">
                            <input type="checkbox" id="cfg-autoprint-tags" checked class="rounded border-slate-500 text-indigo-600 focus:ring-indigo-500 bg-slate-900 h-4 w-4">
                            <span>Imprimer automatiquement les Étiquettes</span>
                        </label>
                    </div>
                    <div class="pt-2.5 border-t border-slate-700/60 mt-2 flex items-center justify-between">
                        <label for="cfg-tag-print-mode" class="text-xs font-semibold text-slate-300 flex items-center space-x-1 cursor-pointer">
                            <span>🏷️ Sélection du nb d'étiquettes :</span>
                        </label>
                        <select id="cfg-tag-print-mode" class="rounded-lg px-2.5 py-1 text-xs text-white font-semibold focus:outline-none transition-colors" style="background-color: #0b0f19; border: 1px solid #475569;">
                            <option value="prompt">Demander avant d'imprimer (Comptoir tactile)</option>
                            <option value="auto">Automatique (Selon total de pièces)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Footer Buttons -->
            <div class="flex items-center justify-end space-x-3 pt-3 border-t border-slate-700/90">
                <button type="button" onclick="closePrinterConfigModal()" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold rounded-xl border border-slate-600 transition-colors cursor-pointer">
                    Annuler
                </button>
                <button type="button" onclick="savePrinterConfig()" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-extrabold font-display uppercase tracking-wider rounded-xl shadow-lg shadow-indigo-600/40 active:scale-95 transition-all cursor-pointer">
                    Enregistrer la Configuration
                </button>
            </div>
        </div>
    </div>

    <!-- ================= MODAL SELECTION NB ETIQUETTES CINTRES (PETIT POPUP COMPACT) ================= -->
    <div id="pos-tag-count-modal" class="fixed inset-0 items-center justify-center p-4" style="display: none; background: rgba(7, 11, 25, 0.88); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); z-index: 9999999;" onclick="closeTagCountModal(false)">
        <div class="bg-slate-900 rounded-2xl w-full max-w-xs p-5 border border-indigo-500/40 shadow-2xl space-y-4 transform transition-all text-center" onclick="event.stopPropagation()">
            <!-- Header -->
            <div class="flex items-center justify-between pb-2.5 border-b border-slate-800">
                <div class="flex items-center space-x-2 text-left">
                    <span class="text-xl">🏷️</span>
                    <div>
                        <h3 class="text-sm font-extrabold text-white font-display">Étiquettes Cintres</h3>
                        <p class="text-[11px] text-indigo-300 font-medium">Nombre de tickets à imprimer</p>
                    </div>
                </div>
                <button type="button" onclick="closeTagCountModal(false)" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800 transition-colors cursor-pointer">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <!-- Stepper Controls (Nombre au centre avec - et + et saisie directe) -->
            <div class="flex items-center justify-center space-x-3 py-2">
                <button type="button" onclick="adjustModalTagCount(-1)" class="h-12 w-12 rounded-xl bg-slate-800 hover:bg-slate-700 active:scale-95 text-white font-black text-2xl border border-slate-700 shadow flex items-center justify-center transition-all cursor-pointer">
                    -
                </button>
                <div class="relative">
                    <input type="number" id="modal-tag-count-input" min="1" max="99" value="1" oninput="updateTagCountBtnText()" onclick="this.select()" class="w-24 h-12 bg-slate-950 text-center font-extrabold text-2xl text-indigo-400 focus:outline-none font-mono rounded-xl border border-indigo-500/60 shadow-inner">
                </div>
                <button type="button" onclick="adjustModalTagCount(1)" class="h-12 w-12 rounded-xl bg-slate-800 hover:bg-slate-700 active:scale-95 text-white font-black text-2xl border border-slate-700 shadow flex items-center justify-center transition-all cursor-pointer">
                    +
                </button>
            </div>

            <!-- Footer Buttons -->
            <div class="flex items-center space-x-2 pt-2 border-t border-slate-800">
                <button type="button" onclick="closeTagCountModal(false)" class="flex-1 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold text-xs rounded-xl border border-slate-700 transition-all cursor-pointer">
                    Annuler
                </button>
                <button type="button" id="btn-confirm-tag-print" onclick="confirmTagCountAndPrint()" class="flex-1.5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-extrabold text-xs rounded-xl shadow-md shadow-indigo-600/30 active:scale-95 transition-all flex items-center justify-center space-x-1 cursor-pointer">
                    <span>🖨️ Imprimer (<span id="confirm-tag-count-label">1</span>)</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ================= TICKET PREVIEW MODAL ================= -->
    <div id="ticket-preview-modal" class="fixed inset-0 items-center justify-center p-3 sm:p-4" style="display: none; background-color: rgba(2, 6, 23, 0.88); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); z-index: 9999999;" onclick="closeTicketPreview()">
        <div class="bg-slate-900 border border-slate-700/80 rounded-2xl w-full max-w-[480px] max-h-[92vh] flex flex-col shadow-2xl overflow-hidden transform transition-all animate-in fade-in zoom-in-95 duration-200" onclick="event.stopPropagation()">
            <!-- Modal Header -->
            <div class="px-5 py-3.5 bg-slate-800/90 border-b border-slate-700/80 flex justify-between items-center shrink-0">
                <div class="flex items-center space-x-2.5">
                    <span class="p-1.5 rounded-lg bg-sky-500/10 text-sky-400 border border-sky-500/20">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-white font-display flex items-center space-x-2">
                            <span>Aperçu Impression</span>
                            <span id="preview-ticket-number" class="text-sky-400 font-mono text-xs px-2 py-0.5 rounded bg-sky-950/80 border border-sky-500/30">#...</span>
                        </h3>
                    </div>
                </div>
                <button type="button" onclick="closeTicketPreview()" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-700/60 transition-colors cursor-pointer" title="Fermer (Échap)">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Tab Switcher -->
            <div class="px-5 py-2.5 bg-slate-800/50 border-b border-slate-700/60 flex items-center justify-between shrink-0">
                <div class="flex space-x-2">
                    <button type="button" id="tab-preview-ticket" onclick="switchPreviewTab('ticket')" 
                            class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center space-x-1.5 cursor-pointer bg-indigo-600 text-white shadow-sm shadow-indigo-600/30">
                        <span>🧾 Reçu Client</span>
                    </button>
                    <button type="button" id="tab-preview-tags" onclick="switchPreviewTab('tags')" 
                            class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center space-x-1.5 cursor-pointer bg-slate-800 text-slate-300 hover:text-white hover:bg-slate-700">
                        <span>🏷️ Étiquette Cintre (80×50)</span>
                    </button>
                </div>
                <span class="text-[10px] text-slate-400 font-mono hidden sm:inline">Format 45 × 34 mm</span>
            </div>

            <!-- Iframe Container with native dedicated scrollbar -->
            <div class="p-3 sm:p-4 flex-1 flex justify-center items-center bg-slate-950/70 overflow-hidden">
                <div class="bg-white rounded-xl shadow-2xl border border-slate-700/80 overflow-hidden flex flex-col" style="width: 360px; max-width: 100%; height: 500px; max-height: calc(85vh - 140px);">
                    <iframe id="ticket-preview-iframe" class="w-full h-full border-0" style="display: block; width: 100%; height: 100%; background: #ffffff;" src="about:blank"></iframe>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-5 py-3 bg-slate-800/90 border-t border-slate-700/80 flex items-center justify-between shrink-0">
                <div class="flex items-center space-x-2">
                    <button type="button" onclick="closeTicketPreview()" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-xs font-bold rounded-xl border border-slate-600 transition-colors cursor-pointer">
                        Fermer
                    </button>
                    @if(Auth::check() && Auth::user()->role === 'admin')
                        <button type="button" onclick="openTicketSettingsModal()" 
                                id="btn-edit-ticket-conditions"
                                class="px-3.5 py-2 bg-amber-500/10 hover:bg-amber-500/20 text-amber-300 hover:text-amber-200 text-xs font-bold rounded-xl border border-amber-500/30 transition-all flex items-center space-x-1.5 cursor-pointer shadow-sm active:scale-95"
                                title="Modifier le texte des conditions sur le ticket">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                            <span>Modifier Conditions</span>
                        </button>
                    @endif
                </div>
                <div class="flex space-x-2">
                    <button type="button" onclick="printFromPreview()" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-extrabold rounded-xl shadow-md shadow-indigo-600/30 active:scale-95 transition-all flex items-center space-x-1.5 cursor-pointer">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        <span id="preview-print-btn-label">Imprimer ce ticket</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= TICKET SETTINGS MODAL (ADMIN ONLY) ================= -->
    <div id="ticket-settings-modal" class="fixed inset-0 items-center justify-center p-3 sm:p-4" style="display: none; background-color: rgba(2, 6, 23, 0.92); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); z-index: 99999999;" onclick="closeTicketSettingsModal()">
        <div class="bg-slate-900 border border-slate-700 rounded-2xl w-full max-w-[560px] shadow-2xl overflow-hidden transform transition-all animate-in fade-in zoom-in-95 duration-200" onclick="event.stopPropagation()">
            <!-- Header -->
            <div class="px-5 py-4 bg-slate-800/90 border-b border-slate-700 flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <span class="p-2 rounded-xl bg-amber-500/10 text-amber-400 border border-amber-500/20">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-white font-display">Personnalisation du Reçu Client</h3>
                        <p class="text-[11px] text-slate-400">Ce texte apparaîtra sur tous les tickets de caisse et reçus numériques.</p>
                    </div>
                </div>
                <button type="button" onclick="closeTicketSettingsModal()" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-700/60 transition-colors cursor-pointer" title="Fermer">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Body Form -->
            <form id="ticket-settings-form" onsubmit="saveTicketSettings(event)" class="p-5 space-y-4">
                <!-- Conditions Field -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="ticket-conditions-input" class="text-xs font-bold text-slate-200 uppercase tracking-wide flex items-center space-x-1.5">
                            <span class="h-2 w-2 rounded-full bg-amber-400 inline-block"></span>
                            <span>Conditions / Clauses du Ticket :</span>
                        </label>
                        <button type="button" onclick="resetTicketConditionsDefault()" class="text-[10px] text-indigo-400 hover:text-indigo-300 underline font-medium cursor-pointer">
                            Rétablir texte par défaut
                        </button>
                    </div>
                    <textarea id="ticket-conditions-input" name="conditions" rows="4" 
                              class="w-full bg-slate-950 border border-slate-700 rounded-xl p-3 text-xs text-white placeholder-slate-500 font-sans focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition shadow-inner leading-relaxed"
                              placeholder="Saisissez les conditions du ticket..."></textarea>
                    <p class="text-[10px] text-slate-400 mt-1">Exemple : délais de retrait, garantie, conditions sur boutons/fermetures, etc.</p>
                </div>

                <!-- Footer Message Field -->
                <div>
                    <label for="ticket-footer-message-input" class="block text-xs font-bold text-slate-200 uppercase tracking-wide mb-1.5 flex items-center space-x-1.5">
                        <span class="h-2 w-2 rounded-full bg-indigo-400 inline-block"></span>
                        <span>Message de Remerciement (Pied de Ticket) :</span>
                    </label>
                    <input type="text" id="ticket-footer-message-input" name="footer_message" 
                           class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition shadow-inner font-bold"
                           placeholder="*** MERCI DE VOTRE VISITE ***">
                </div>

                <!-- Actions -->
                <div class="pt-3 border-t border-slate-800 flex items-center justify-between">
                    <button type="button" onclick="closeTicketSettingsModal()" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-xs font-semibold rounded-xl border border-slate-700 transition cursor-pointer">
                        Annuler
                    </button>
                    <button type="submit" id="btn-save-ticket-settings" class="px-5 py-2.5 bg-gradient-to-r from-amber-500 to-indigo-600 hover:from-amber-400 hover:to-indigo-500 text-white text-xs font-bold rounded-xl shadow-lg shadow-indigo-950/40 active:scale-95 transition-all flex items-center space-x-1.5 cursor-pointer">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Enregistrer les Modifications</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Custom Alert Modal Overlay -->
    <div id="custom-alert-modal" class="hidden fixed inset-0 bg-slate-950/70 flex items-center justify-center p-4" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); z-index: 999999;">
        <div class="bg-slate-800 border border-slate-700/80 rounded-2xl w-[380px] p-6 flex flex-col items-center shadow-2xl overflow-hidden transform scale-100 transition-all text-center">
            <!-- Logo Header -->
            <div class="flex items-center space-x-2 mb-4">
                <svg class="h-6 w-6 stroke-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                    <rect x="4" y="3" width="16" height="18" rx="2" />
                    <line x1="4" y1="7" x2="20" y2="7" />
                    <circle cx="7" cy="5" r="0.75" fill="#4f46e5" />
                    <circle cx="10" cy="5" r="0.75" fill="#4f46e5" />
                    <circle cx="13" cy="5" r="0.75" fill="#4f46e5" />
                    <circle cx="12" cy="14" r="4" />
                    <circle cx="12" cy="14" r="2.5" stroke-dasharray="3 2" />
                </svg>
                <span class="text-sm font-black text-slate-100 uppercase tracking-wider font-display">PARADOU</span>
            </div>
            
            <!-- Alert Icon/Status -->
            <div id="custom-alert-icon-container" class="h-12 w-12 rounded-full flex items-center justify-center mb-4">
                <!-- Success Icon -->
                <svg id="custom-alert-icon-success" class="h-6 w-6 text-emerald-400 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <!-- Error Icon -->
                <svg id="custom-alert-icon-error" class="h-6 w-6 text-rose-400 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <!-- Info Icon -->
                <svg id="custom-alert-icon-info" class="h-6 w-6 text-indigo-400 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <!-- Alert Message -->
            <h4 id="custom-alert-title" class="text-sm font-bold text-slate-100 mb-2 font-display">Notification</h4>
            <p id="custom-alert-message" class="text-xs text-slate-400 leading-relaxed mb-6">Message...</p>

            <!-- Close button -->
            <button id="custom-alert-ok-btn" onclick="closeAppAlert()" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-display font-bold py-2.5 px-4 rounded-xl shadow-lg shadow-indigo-600/10 active:translate-y-0.5 transition-all cursor-pointer">
                D'accord
            </button>
        </div>
    </div>

    <!-- Admin Database Backup Modal -->
    @if(Auth::check() && Auth::user()->role === 'admin')
        @include('admin.backups.modal')
    @endif

    {{-- 
    <!-- Inactivity Auto-Logout Tracker (2 min Admin, 10 min Caissier) - DÉSACTIVÉ TEMPORAIREMENT JUSQU'À NOUVEL ORDRE -->
    @if(Auth::check())
    @php
        $isAdmin = (Auth::user()->role === 'admin');
        $idleLimitMs = $isAdmin ? (2 * 60 * 1000) : (10 * 60 * 1000);
        $warningMs = 20 * 1000;
        $roleLabel = $isAdmin ? 'Administrateur (2 min)' : 'Caissier (10 min)';
    @endphp
    <script>
    (function() {
        const IDLE_LIMIT_MS = {{ $idleLimitMs }};
        const WARNING_MS = {{ $warningMs }};
        const ROLE_LABEL = "{{ $roleLabel }}";
        const STORAGE_KEY = 'paradou_pos_last_activity';
        
        let localLastActivity = Date.now();
        try {
            localStorage.setItem(STORAGE_KEY, localLastActivity.toString());
        } catch(e) {}
        
        let warningElement = null;

        function recordActivity() {
            localLastActivity = Date.now();
            try {
                localStorage.setItem(STORAGE_KEY, localLastActivity.toString());
            } catch(e) {}
            hideWarning();
        }
        window.recordPosActivity = recordActivity;

        // Réinitialisation instantanée sur toute interaction utilisateur (écran tactile, clic, touche, saisie)
        const instantEvents = ['pointerdown', 'touchstart', 'touchend', 'mousedown', 'click', 'keydown', 'input', 'change', 'focus'];
        instantEvents.forEach(evt => {
            document.addEventListener(evt, recordActivity, { capture: true, passive: true });
        });

        // Réinitialisation avec très court throttling pour les mouvements continus
        const motionEvents = ['mousemove', 'touchmove', 'pointermove', 'scroll', 'wheel'];
        let lastMotionTime = 0;
        motionEvents.forEach(evt => {
            document.addEventListener(evt, () => {
                const now = Date.now();
                if (now - lastMotionTime > 250) {
                    lastMotionTime = now;
                    recordActivity();
                }
            }, { capture: true, passive: true });
        });

        // Synchronisation inter-onglets
        window.addEventListener('storage', (e) => {
            if (e.key === STORAGE_KEY && e.newValue) {
                const remoteTime = parseInt(e.newValue, 10);
                if (!isNaN(remoteTime) && remoteTime > localLastActivity) {
                    localLastActivity = remoteTime;
                    hideWarning();
                }
            }
        });

        function showWarning(secondsRemaining) {
            if (!warningElement) {
                warningElement = document.createElement('div');
                warningElement.id = 'pos-inactivity-banner';
                warningElement.className = 'fixed top-5 right-5 z-[9999999] bg-amber-500 text-slate-950 px-4 py-3 rounded-2xl shadow-2xl flex items-center space-x-3 border-2 border-amber-300 backdrop-blur-md transition-all cursor-pointer select-none';
                warningElement.setAttribute('onclick', 'window.recordPosActivity()');
                warningElement.setAttribute('ontouchstart', 'window.recordPosActivity()');
                warningElement.innerHTML = `
                    <div class="h-9 w-9 bg-amber-600/30 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="h-5 w-5 text-slate-950" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <div class="text-[11px] font-black uppercase tracking-wider text-slate-900">Inactivité détectée (${ROLE_LABEL})</div>
                        <div class="text-xs font-bold text-slate-950">Fermeture de session dans <span id="pos-countdown-val" class="font-black underline">${secondsRemaining}</span> s</div>
                    </div>
                    <button type="button" onclick="event.stopPropagation(); window.recordPosActivity();" class="px-2.5 py-1 bg-slate-950 text-amber-400 hover:bg-slate-900 text-[11px] font-bold rounded-lg transition-colors ml-2 cursor-pointer shrink-0">
                        Continuer
                    </button>
                `;
                document.body.appendChild(warningElement);
            } else {
                warningElement.style.display = 'flex';
                const countSpan = document.getElementById('pos-countdown-val');
                if (countSpan) countSpan.textContent = secondsRemaining;
            }
        }

        function hideWarning() {
            if (warningElement) {
                warningElement.style.display = 'none';
            }
        }

        function triggerLogout() {
            hideWarning();
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = "{{ route('logout') }}";
            
            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = "{{ csrf_token() }}";
            form.appendChild(csrf);

            const exp = document.createElement('input');
            exp.type = 'hidden';
            exp.name = 'expired';
            exp.value = '1';
            form.appendChild(exp);

            document.body.appendChild(form);
            form.submit();
        }

        // Vérification chaque seconde
        setInterval(() => {
            const stored = parseInt(localStorage.getItem(STORAGE_KEY) || '0', 10);
            const effectiveLast = Math.max(localLastActivity, isNaN(stored) ? 0 : stored);
            const idleTime = Date.now() - effectiveLast;
            const remaining = IDLE_LIMIT_MS - idleTime;

            if (remaining <= 0) {
                triggerLogout();
            } else if (remaining <= WARNING_MS) {
                showWarning(Math.ceil(remaining / 1000));
            } else {
                hideWarning();
            }
        }, 1000);
    })();
    </script>
    @endif
    --}}

    @yield('scripts')
</body>
</html>
