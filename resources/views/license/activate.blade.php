<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-950 text-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Activation Licence - PARADOU POS</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect x=%2210%22 y=%225%22 width=%2280%22 height=%2290%22 rx=%2210%22 fill=%22%234f46e5%22/><line x1=%2210%22 y1=%2225%22 x2=%2290%22 y2=%2225%22 stroke=%22white%22 stroke-width=%225%22/><circle cx=%2225%22 cy=%2215%22 r=%224%22 fill=%22white%22/><circle cx=%2240%22 cy=%2215%22 r=%224%22 fill=%22white%22/><circle cx=%2255%22 cy=%2215%22 r=%224%22 fill=%22white%22/><circle cx=%2250%22 cy=%2260%22 r=%2220%22 fill=%22none%22 stroke=%22white%22 stroke-width=%228%22/><circle cx=%2250%22 cy=%2260%22 r=%2212%22 fill=%22none%22 stroke=%22white%22 stroke-width=%224%22 stroke-dasharray=%2210 5%22/></svg>">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased flex flex-col justify-between items-center p-4 sm:p-6 bg-slate-950">
    <div class="w-full flex-1 flex items-center justify-center">
        <div class="w-full max-w-lg">
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl space-y-5 backdrop-blur-xl">

                <div class="text-center">
                    <div class="inline-flex h-12 w-12 rounded-2xl bg-indigo-600 items-center justify-center shadow-lg shadow-indigo-600/30 mb-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                        </svg>
                    </div>
                    <h1 class="text-xl font-black font-display text-white tracking-wide">Activation de Licence PARADOU POS</h1>
                    <p class="text-xs text-slate-400 mt-1">Protection matérielle hors-ligne liée à cet ordinateur</p>
                </div>

                <!-- Code Machine du PC -->
                <div class="p-4 rounded-2xl bg-slate-950/90 border border-indigo-500/30 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-300">Code Machine de ce PC</span>
                        <button type="button" onclick="copyMachineId()" id="copy-machine-btn"
                                class="px-2.5 py-1 rounded-lg bg-indigo-600/20 hover:bg-indigo-600/40 border border-indigo-500/40 text-indigo-300 text-[11px] font-bold transition-colors cursor-pointer">
                            Copier
                        </button>
                    </div>
                    <div id="machine-id-value" class="text-lg sm:text-xl font-mono font-black tracking-widest text-white text-center select-all py-1">
                        {{ $machineId }}
                    </div>
                    <p class="text-[11px] text-slate-400 text-center">
                        Communiquez ce Code Machine au développeur pour obtenir votre clé d'activation unique pour ce poste.
                    </p>
                </div>

                @if($status['valid'] ?? false)
                    <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-xs text-emerald-300 space-y-1.5">
                        <div class="font-bold text-emerald-400 text-sm">Licence active sur ce poste</div>
                        <div>Titulaire : <strong class="text-white">{{ $status['client_name'] ?? 'Client' }}</strong></div>
                        <div>Validité : <strong class="text-white">{{ !empty($status['expires_at']) ? 'Jusqu\'au ' . $status['expires_at'] : 'Illimitée' }}</strong></div>
                        <div class="pt-2">
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs transition-colors">
                                Accéder à l'application
                            </a>
                        </div>
                    </div>
                @elseif(!empty($status['message']) && ($status['reason'] ?? 'missing') !== 'missing')
                    <div class="p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/30 text-xs text-rose-300 font-medium">
                        {{ $status['message'] }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/30 text-xs text-rose-300 font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('license.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label for="license_key" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">
                            Clé de licence (PARADOU1....)
                        </label>
                        <textarea id="license_key" name="license_key" rows="3"
                                  placeholder="Collez ici votre clé de licence PARADOU1...."
                                  class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs font-mono text-slate-100 placeholder-slate-600 focus:outline-none focus:border-indigo-500">{{ old('license_key') }}</textarea>
                    </div>

                    <div>
                        <label for="license_file" class="block text-[11px] font-semibold text-slate-400 mb-1">
                            Ou importer un fichier <span class="font-mono text-slate-300">.key</span>
                        </label>
                        <input id="license_file" name="license_file" type="file" accept=".key,.txt"
                               class="w-full text-xs text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-slate-700 file:bg-slate-800 file:text-slate-200 file:font-semibold hover:file:bg-slate-700 cursor-pointer">
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-display font-bold py-3 px-4 rounded-xl shadow-lg shadow-indigo-600/25 active:translate-y-0.5 transition-all text-sm cursor-pointer">
                        Activer la Licence
                    </button>
                </form>
            </div>
        </div>
    </div>

    <footer class="w-full max-w-xl text-center py-3 text-[11px] text-slate-500 shrink-0 select-none space-y-1">
        <p>© {{ date('Y') }} <span class="font-bold text-slate-400">PARADOU POS</span> <span class="px-1.5 py-0.5 rounded bg-slate-800/90 border border-slate-700/80 text-indigo-400 font-mono text-[10px] font-bold">{{ config('paradou.version', 'v1.0') }}</span> • Conçu & développé par <strong class="text-indigo-400 font-bold">Hadi Brikci</strong></p>
        <p class="flex flex-wrap items-center justify-center gap-x-2 text-[10px] text-slate-400">
            <a href="tel:0659219309" class="hover:text-emerald-400 transition-colors font-mono">0659219309</a>
            <span class="text-slate-600">/</span>
            <a href="tel:0775794463" class="hover:text-emerald-400 transition-colors font-mono">0775794463</a>
            <span class="text-slate-600">•</span>
            <a href="mailto:hadibrikci@yahoo.com" class="hover:text-indigo-400 transition-colors">hadibrikci@yahoo.com</a>
        </p>
    </footer>

    <script>
        function copyMachineId() {
            const val = document.getElementById('machine-id-value').textContent.trim();
            const btn = document.getElementById('copy-machine-btn');
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(val).then(() => {
                    btn.textContent = 'Copié !';
                    setTimeout(() => btn.textContent = 'Copier', 2000);
                });
            }
        }
    </script>
</body>
</html>
