<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexusCenter - Licencia requerida</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS (via Play CDN to keep it robust and independent of runtime build) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                }
            }
        }
    </script>
</head>
<body class="bg-[#0b0f19] text-slate-100 font-sans min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    
    <!-- Background lights -->
    <div class="absolute w-[500px] h-[500px] rounded-full bg-violet-600/10 blur-[120px] -top-40 -left-40 pointer-events-none"></div>
    <div class="absolute w-[500px] h-[500px] rounded-full bg-rose-600/10 blur-[120px] -bottom-40 -right-40 pointer-events-none"></div>

    <div class="w-full max-w-md bg-slate-900/60 border border-slate-800/80 backdrop-blur-xl p-8 rounded-3xl shadow-2xl relative z-10">
        
        <!-- Header -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-rose-500/10 border border-rose-500/20 text-rose-500 mb-4 animate-pulse">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold bg-gradient-to-r from-rose-400 to-indigo-400 bg-clip-text text-transparent">Sistema Inactivo</h2>
            <p class="text-slate-400 text-sm mt-2">La licencia de esta instalación ha expirado o aún no ha sido activada en este servidor.</p>
        </div>

        <!-- Client ID Copy Option -->
        <div class="bg-slate-950/80 border border-slate-800/60 rounded-2xl p-4 mb-6">
            <div class="flex items-center justify-between mb-1">
                <span class="text-xs text-slate-500 font-medium">ID DE CLIENTE</span>
                <button onclick="copyClientId()" class="text-xs text-indigo-400 hover:text-indigo-300 flex items-center gap-1 transition-colors duration-200">
                    <span id="copy-text">Copiar ID</span>
                    <svg id="copy-icon" xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M8 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z" />
                        <path d="M6 3a2 2 0 00-2 2v11a2 2 0 002 2h8a2 2 0 002-2V5a2 2 0 00-2-2 3 3 0 01-3 3H9a3 3 0 01-3-3z" />
                    </svg>
                </button>
            </div>
            <div class="font-mono text-sm tracking-wider text-slate-300 break-all select-all font-semibold" id="client-id">{{ $clientId }}</div>
        </div>

        @if(session('error'))
            <div class="mb-4 bg-rose-500/10 border border-rose-500/20 text-rose-400 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if(session('success'))
            <div class="mb-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('license.activate') }}" method="POST">
            @csrf
            <div class="mb-6">
                <label for="license_key" class="block text-xs font-semibold text-slate-400 mb-2 uppercase tracking-wide">Clave de Activación</label>
                <textarea 
                    id="license_key" 
                    name="license_key" 
                    rows="5" 
                    required 
                    class="w-full bg-slate-950/80 border border-slate-800 hover:border-slate-700 focus:border-indigo-500/50 focus:ring-1 focus:ring-indigo-500/50 rounded-2xl p-4 text-slate-300 text-sm font-mono placeholder:text-slate-600 transition-all duration-200 outline-none resize-none"
                    placeholder="Pegue aquí el código firmado provisto por Impro-Servis..."
                ></textarea>
            </div>
            
            <button 
                type="submit" 
                class="w-full py-3.5 px-4 bg-gradient-to-r from-indigo-500 to-violet-600 hover:from-indigo-600 hover:to-violet-700 text-white font-medium rounded-2xl shadow-lg hover:shadow-indigo-500/20 active:translate-y-[1px] transition-all duration-200 text-sm"
            >
                Activar Licencia
            </button>
        </form>
    </div>

    <!-- Copy Client ID JS Script -->
    <script>
        function copyClientId() {
            var clientIdText = document.getElementById('client-id').innerText;
            navigator.clipboard.writeText(clientIdText).then(function() {
                var copyText = document.getElementById('copy-text');
                
                copyText.innerText = 'Copiado!';
                copyText.classList.add('text-emerald-450');
                
                // Reset state after 2 seconds
                setTimeout(function() {
                    copyText.innerText = 'Copiar ID';
                    copyText.classList.remove('text-emerald-450');
                }, 2000);
            }).catch(function(err) {
                console.error('Error copying text: ', err);
            });
        }
    </script>
</body>
</html>
