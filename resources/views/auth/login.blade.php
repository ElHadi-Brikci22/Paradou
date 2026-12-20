{{--
  ============================================================================
  PARADOU POS - Système de Caisse & Gestion Pressing
  ----------------------------------------------------------------------------
  Conçu, développé et maintenu par : Hadi Brikci
  Copyright (c) 2026 Hadi Brikci. Tous droits réservés.
  ============================================================================
--}}
<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-950 text-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - PARADOU</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect x=%2210%22 y=%225%22 width=%2280%22 height=%2290%22 rx=%2210%22 fill=%22%234f46e5%22/><line x1=%2210%22 y1=%2225%22 x2=%2290%22 y2=%2225%22 stroke=%22white%22 stroke-width=%225%22/><circle cx=%2225%22 cy=%2215%22 r=%224%22 fill=%22white%22/><circle cx=%2240%22 cy=%2215%22 r=%224%22 fill=%22white%22/><circle cx=%2255%22 cy=%2215%22 r=%224%22 fill=%22white%22/><circle cx=%2250%22 cy=%2260%22 r=%2220%22 fill=%22none%22 stroke=%22white%22 stroke-width=%228%22/><circle cx=%2250%22 cy=%2260%22 r=%2212%22 fill=%22none%22 stroke=%22white%22 stroke-width=%224%22 stroke-dasharray=%2210 5%22/></svg>">

    <!-- Tailwind & Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-image: radial-gradient(circle at top right, rgba(99, 102, 241, 0.08), transparent 40%),
                              radial-gradient(circle at bottom left, rgba(79, 70, 229, 0.05), transparent 45%);
        }
        .font-display {
            font-family: 'Outfit', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
    </style>
</head>
<body class="min-h-screen antialiased flex flex-col justify-between items-center p-4 sm:p-6 bg-slate-950">

    <div class="w-full flex-1 flex items-center justify-center">
        <div class="w-full max-w-sm">
        <!-- Carte de Connexion Compacte Centrée -->
        <div class="bg-slate-900/90 border border-slate-800/90 rounded-3xl p-6 sm:p-8 shadow-2xl relative overflow-hidden backdrop-blur-xl">

            <!-- En-tête avec Logo -->
            <div class="text-center mb-6">
                <div class="inline-flex h-12 w-12 rounded-2xl bg-indigo-600 items-center justify-center shadow-lg shadow-indigo-600/30 mb-3">
                    <span class="text-white font-extrabold font-display text-2xl">P</span>
                </div>
                
                <h2 class="text-2xl font-black font-display tracking-wider text-white flex items-center justify-center">
                    PARAD<svg class="h-6 w-6 inline-block text-indigo-400 align-middle -mt-1 mx-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><rect x="4" y="3" width="16" height="18" rx="2" /><line x1="4" y1="7" x2="20" y2="7" /><circle cx="7" cy="5" r="0.75" fill="currentColor" /><circle cx="10" cy="5" r="0.75" fill="currentColor" /><circle cx="13" cy="5" r="0.75" fill="currentColor" /><circle cx="12" cy="14" r="4" /><circle cx="12" cy="14" r="2.5" stroke-dasharray="3 2" /></svg>U
                </h2>
                <p class="mt-1 text-xs text-slate-400 font-medium">
                    Système de Caisse & Gestion
                </p>
            </div>

            @if(session('success'))
                <div class="mb-4 p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/30 flex items-start space-x-2.5 text-emerald-300">
                    <svg class="h-4 w-4 text-emerald-400 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <div class="text-xs leading-snug font-medium">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if(session('warning') || request()->has('expired'))
                <div class="mb-4 p-3 rounded-xl bg-amber-500/10 border border-amber-500/30 flex items-start space-x-2.5 text-amber-300">
                    <svg class="h-4 w-4 text-amber-400 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div class="text-xs leading-snug font-medium">
                        {{ session('warning') ?? "Session fermée automatiquement après inactivité." }}
                    </div>
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Mot de passe unique -->
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 flex items-center">
                        <span class="flex items-center">
                            <svg class="h-3.5 w-3.5 mr-1.5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            Mot de Passe
                        </span>
                    </label>

                    <div class="relative">
                        <input id="password" name="password" type="password" autocomplete="current-password" required autofocus
                               placeholder="Saisissez votre mot de passe"
                               class="w-full bg-slate-950 border @error('password') border-rose-500 @else border-slate-800 @enderror rounded-xl px-4 py-3 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all pr-11 text-center font-mono tracking-wider">
                        
                        <!-- Toggle Afficher/Masquer -->
                        <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-500 hover:text-slate-300 transition-colors cursor-pointer" title="Afficher/Masquer">
                            <svg id="eye-icon-open" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg id="eye-icon-closed" class="h-4 w-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>

                    @error('password')
                        <p class="mt-2 text-xs text-rose-400 font-medium text-center flex items-center justify-center space-x-1">
                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- Bouton de validation -->
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-display font-bold py-3 px-4 rounded-xl shadow-lg shadow-indigo-600/25 active:translate-y-0.5 transition-all text-sm flex items-center justify-center space-x-2 cursor-pointer mt-3">
                    <span>Connexion</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>
        </div>
        </div>
    </div>

    <!-- Footer / Copyright Hadi Brikci -->
    <footer class="w-full max-w-xl text-center py-3 text-[11px] text-slate-500 shrink-0 select-none space-y-1">
        <p>© {{ date('Y') }} <span class="font-bold text-slate-400">PARADOU POS</span> <span class="px-1.5 py-0.5 rounded bg-slate-800/90 border border-slate-700/80 text-indigo-400 font-mono text-[10px] font-bold">{{ config('paradou.version', 'v1.0') }}</span> • Conçu & développé par <strong class="text-indigo-400 font-bold">Hadi Brikci</strong></p>
        <p class="flex flex-wrap items-center justify-center gap-x-2 text-[10px] text-slate-400">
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
        </p>
    </footer>

    <script>
        function togglePasswordVisibility() {
            const pwd = document.getElementById('password');
            const openIcon = document.getElementById('eye-icon-open');
            const closedIcon = document.getElementById('eye-icon-closed');

            if (pwd.type === 'password') {
                pwd.type = 'text';
                openIcon.classList.add('hidden');
                closedIcon.classList.remove('hidden');
            } else {
                pwd.type = 'password';
                openIcon.classList.remove('hidden');
                closedIcon.classList.add('hidden');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const pwdInput = document.getElementById('password');
            if (pwdInput) {
                pwdInput.focus();
            }
        });
    </script>
</body>
</html>
