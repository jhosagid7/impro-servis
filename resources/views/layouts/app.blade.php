<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- FontAwesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <style>
            [x-cloak] { display: none !important; }
            
            /* Root Variables for Dynamic Theme */
            :root {
                --main-bg: #f8fafc;
                --side-bg: #1e293b;
                --card-bg: #ffffff;
                --text-main: #1e293b;
                --border-color: #e2e8f0;
            }

            /* Dark Mode Overrides (Force CSS) */
            .dark {
                --main-bg: #0f172a !important;
                --card-bg: #1e293b !important;
                --text-main: #f1f5f9 !important;
                --border-color: #334155 !important;
            }

            /* Immediate UI Reaction */
            .dark body, .dark .theme-wrapper, .dark [class*="bg-gray-100"], .dark [class*="bg-gray-50"] {
                background-color: var(--main-bg) !important;
                color: var(--text-main) !important;
            }

            .dark .bg-white, .dark [class*="bg-white"], .dark [class*="bg-slate-50"] {
                background-color: var(--card-bg) !important;
            }

            /* Forzar colores de texto en títulos y etiquetas */
            .dark h1, .dark h2, .dark h3, .dark span, .dark label, .dark p {
                color: var(--text-main) !important;
            }

            /* Fix para el título del panel en modo claro */
            h2.text-slate-800 {
                color: #1e293b !important;
            }
            .dark h2.text-slate-800 {
                color: #f1f5f9 !important;
            }

            /* Inputs y Forms en Modo Oscuro */
            .dark input, .dark select, .dark textarea {
                background-color: #0f172a !important;
                border-color: #334155 !important;
                color: #f1f5f9 !important;
            }
            
            .dark input::placeholder {
                color: #475569 !important;
            }

            .dark .border-gray-200, .dark .border-slate-200, .dark .border-slate-300 {
                border-color: var(--border-color) !important;
            }

            /* Forzar colores de Sidebar que no están en el CSS compilado */
            [class*="bg-indigo-950"] { background-color: #080a1a !important; }
            [class*="bg-emerald-950"] { background-color: #022c22 !important; }
            [class*="bg-rose-950"] { background-color: #450a0a !important; }
            [class*="bg-amber-950"] { background-color: #451a03 !important; }
            [class*="bg-blue-950"] { background-color: #082f49 !important; }
            [class*="bg-purple-950"] { background-color: #3b0764 !important; }
            [class*="bg-pink-950"] { background-color: #500724 !important; }
            [class*="bg-cyan-950"] { background-color: #083344 !important; }
            
            /* Colores Light (Fallback) */
            [class*="bg-indigo-50"] { background-color: #eef2ff !important; }
            [class*="bg-emerald-50"] { background-color: #ecfdf5 !important; }
            [class*="bg-rose-50"] { background-color: #fff1f2 !important; }
            [class*="bg-amber-50"] { background-color: #fffbeb !important; }
            [class*="bg-blue-50"] { background-color: #eff6ff !important; }
            [class*="bg-purple-50"] { background-color: #faf5ff !important; }
            [class*="bg-pink-50"] { background-color: #fdf2f8 !important; }
            [class*="bg-cyan-50"] { background-color: #ecfeff !important; }

            /* Gradients (Fallback) */
            [class*="from-slate-900"][class*="to-slate-800"] { background: linear-gradient(to bottom, #0f172a, #1e293b) !important; }
            [class*="from-indigo-900"][class*="to-purple-900"] { background: linear-gradient(to bottom, #1e1b4b, #4338ca) !important; }
            [class*="from-emerald-900"][class*="to-teal-900"] { background: linear-gradient(to bottom, #064e3b, #134e4a) !important; }
            [class*="from-rose-900"][class*="to-red-900"] { background: linear-gradient(to bottom, #4c0519, #7f1d1d) !important; }
            [class*="from-blue-900"][class*="to-indigo-900"] { background: linear-gradient(to bottom, #1e3a8a, #1e1b4b) !important; }

            /* Custom Scrollbar Premium */
            ::-webkit-scrollbar {
                width: 5px;
                height: 5px;
            }

            ::-webkit-scrollbar-track {
                background: transparent;
            }

            ::-webkit-scrollbar-thumb {
                background: rgba(100, 116, 139, 0.4); /* slate-500 with opacity */
                border-radius: 20px;
                border: 1px solid transparent;
                background-clip: content-box;
            }

            ::-webkit-scrollbar-thumb:hover {
                background: rgba(99, 102, 241, 0.8); /* indigo-500 */
                background-clip: content-box;
            }

            /* For Firefox */
            * {
                scrollbar-width: thin;
                scrollbar-color: rgba(100, 116, 139, 0.4) transparent;
            }
            /* Forzar Contraste en Modo Oscuro para contenido Laravel */
            .dark body { color: #cbd5e1 !important; }
            .dark .bg-white { background-color: #1e293b !important; color: #f1f5f9 !important; }
            .dark .text-gray-900 { color: #f8fafc !important; }
            .dark .text-gray-600, .dark .text-gray-500 { color: #94a3b8 !important; }
            .dark .shadow-sm { box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.5) !important; }
            
            /* Arreglo específico para dashboards/cartas */
            .dark .overflow-hidden.shadow-sm.sm\:rounded-lg {
                background-color: #0f172a !important;
                border: 1px solid #1e293b !important;
            }
        </style>
    </head>
    <body class="font-sans antialiased overflow-hidden" 
        x-data="{ 
            settings: {
                darkMode: {{ ((auth()->user()->settings ?? [])['darkMode'] ?? false) ? 'true' : 'false' }},
                headerColor: '{{ (auth()->user()->settings ?? [])['headerColor'] ?? 'bg-indigo-600' }}',
                headerFixed: {{ ((auth()->user()->settings ?? [])['headerFixed'] ?? true) ? 'true' : 'false' }},
                headerNoBorder: {{ ((auth()->user()->settings ?? [])['headerNoBorder'] ?? false) ? 'true' : 'false' }},
                sidebarCollapsed: {{ ((auth()->user()->settings ?? [])['sidebarCollapsed'] ?? false) ? 'true' : 'false' }},
                sidebarFixed: {{ ((auth()->user()->settings ?? [])['sidebarFixed'] ?? true) ? 'true' : 'false' }},
                sidebarDark: {{ ((auth()->user()->settings ?? [])['sidebarDark'] ?? true) ? 'true' : 'false' }},
                sidebarMini: {{ ((auth()->user()->settings ?? [])['sidebarMini'] ?? true) ? 'true' : 'false' }},
                sidebarColor: '{{ (auth()->user()->settings ?? [])['sidebarColor'] ?? 'bg-slate-900' }}',
                navFlatStyle: {{ ((auth()->user()->settings ?? [])['navFlatStyle'] ?? false) ? 'true' : 'false' }},
                navLegacyStyle: {{ ((auth()->user()->settings ?? [])['navLegacyStyle'] ?? false) ? 'true' : 'false' }},
                navCompact: {{ ((auth()->user()->settings ?? [])['navCompact'] ?? false) ? 'true' : 'false' }},
                navChildIndent: {{ ((auth()->user()->settings ?? [])['navChildIndent'] ?? false) ? 'true' : 'false' }},
                navChildHideOnCollapse: {{ ((auth()->user()->settings ?? [])['navChildHideOnCollapse'] ?? false) ? 'true' : 'false' }},
                disableHoverExpand: {{ ((auth()->user()->settings ?? [])['disableHoverExpand'] ?? false) ? 'true' : 'false' }},
                footerFixed: {{ ((auth()->user()->settings ?? [])['footerFixed'] ?? false) ? 'true' : 'false' }},
                smallTextBody: {{ ((auth()->user()->settings ?? [])['smallTextBody'] ?? false) ? 'true' : 'false' }},
                smallTextNavbar: {{ ((auth()->user()->settings ?? [])['smallTextNavbar'] ?? false) ? 'true' : 'false' }},
                smallTextBrand: {{ ((auth()->user()->settings ?? [])['smallTextBrand'] ?? false) ? 'true' : 'false' }},
                smallTextSidebar: {{ ((auth()->user()->settings ?? [])['smallTextSidebar'] ?? false) ? 'true' : 'false' }},
                smallTextFooter: {{ ((auth()->user()->settings ?? [])['smallTextFooter'] ?? false) ? 'true' : 'false' }}
            },
            init() {
                // Sincronizar clase dark al arrancar
                if (this.settings.darkMode) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
                
                // Watch settings and sync to DB
                this.$watch('settings', (value) => {
                    this.$dispatch('update-settings', value);
                    
                    // Keep localStorage as fallback/cache
                    Object.keys(value).forEach(key => {
                        const storageKey = 'nexus-' + key.replace(/([A-Z])/g, '-$1').toLowerCase();
                        localStorage.setItem(storageKey, value[key]);
                    });
                });
            },
            resetSettings() {
                if(confirm('¿Deseas restablecer el diseño a la configuración original de Nexus CENTER?')) {
                    this.settings = {
                        darkMode: false,
                        headerColor: 'bg-indigo-600',
                        headerFixed: true,
                        headerNoBorder: false,
                        sidebarCollapsed: false,
                        sidebarFixed: true,
                        sidebarDark: true,
                        sidebarMini: true,
                        sidebarColor: 'bg-slate-900',
                        navFlatStyle: false,
                        navLegacyStyle: false,
                        navCompact: false,
                        navChildIndent: false,
                        navChildHideOnCollapse: false,
                        disableHoverExpand: false,
                        footerFixed: false,
                        smallTextBody: false,
                        smallTextNavbar: false,
                        smallTextBrand: false,
                        smallTextSidebar: false,
                        smallTextFooter: false
                    };
                    
                    Object.keys(localStorage).forEach(key => {
                        if(key.startsWith('nexus-')) localStorage.removeItem(key);
                    });
                    
                    alert('Configuración restablecida localmente y sincronizando...');
                }
            },
            toggleDarkMode() {
                this.settings.darkMode = !this.settings.darkMode;
                
                if (this.settings.darkMode) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            },
            toggleSetting(key) {
                this.settings[key] = !this.settings[key];
            },
            setHeaderColor(color) {
                this.settings.headerColor = color;
            },
            setSidebarColor(color) {
                this.settings.sidebarColor = color;
            }
        }"
        x-init="init()"
        :class="{ 'dark': settings.darkMode, 'text-xs': settings.smallTextBody }"
    >
        <livewire:layout.settings-manager />

        <!-- Theme Wrapper -->
        <div class="h-screen w-full bg-gray-50 text-gray-900 dark:bg-slate-950 dark:text-slate-100 transition-colors duration-300 overflow-hidden">
            <div class="flex h-full transition-colors duration-300">
                <!-- Sidebar -->
                @include('layouts.sidebar')

                    <div class="flex-1 flex flex-col min-w-0 overflow-hidden" 
                        :class="settings.smallTextNavbar ? 'text-xs' : ''">
                        
                        <!-- Header (Si es Fixed) -->
                        <template x-if="settings.headerFixed">
                            <div class="z-50 bg-white dark:bg-slate-900 transition-colors shadow-sm">
                                <livewire:layout.navigation />
                            </div>
                        </template>

                        <!-- Contenedor Principal -->
                        <div class="flex-1 flex flex-col min-h-0 relative overflow-hidden">
                            <!-- Settings Sidebar (Flotante) -->
                            @include('layouts.control-sidebar')

                            <!-- Área de Scroll -->
                            <div class="flex-1 overflow-y-auto custom-scrollbar bg-gray-100 dark:bg-slate-900/50 transition-colors flex flex-col">
                                <!-- Header (Si NO es Fixed) -->
                                <template x-if="!settings.headerFixed">
                                    <livewire:layout.navigation />
                                </template>

                                <!-- Page Heading -->
                                @if (isset($header))
                                    <header class="bg-white dark:bg-slate-800 shadow-sm border-b border-gray-200 dark:border-slate-700 transition-colors">
                                        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                                            {{ $header }}
                                        </div>
                                    </header>
                                @endif

                                <!-- Page Content -->
                                <main class="p-6 flex-1">
                                    {{ $slot }}
                                </main>

                                <!-- Footer (Si NO es Fixed) -->
                                <template x-if="!settings.footerFixed">
                                    @include('layouts.footer-content')
                                </template>
                            </div>

                            <!-- Footer (Si SI es Fixed) -->
                            <template x-if="settings.footerFixed">
                                @include('layouts.footer-content')
                            </template>
                        </div>
                    </div>
            </div>
        </div>
    </body>
</html>
