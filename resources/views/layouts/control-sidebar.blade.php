<div x-data="{ open: false }" 
    x-on:toggle-settings.window="open = !open"
    x-cloak
    class="relative z-50">
    
    <!-- Backdrop -->
    <div x-show="open" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="open = false"
        class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm"></div>

    <!-- Panel -->
    <div x-show="open" 
        x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200 transform"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed right-0 top-0 h-full w-80 bg-white dark:bg-slate-900 shadow-[-10px_0_30px_rgba(0,0,0,0.2)] dark:shadow-[-20px_0_50px_rgba(0,0,0,0.6)] border-l border-slate-200 dark:border-slate-700 p-6 overflow-y-auto">
        
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-xl font-bold text-slate-800 dark:text-white">Customize Nexus</h2>
            <button @click="open = false" class="text-slate-500 hover:text-slate-800 dark:hover:text-white">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Theme Mode -->
        <div class="mb-8">
            <button @click="toggleDarkMode()" 
                class="w-full p-4 bg-slate-50 dark:bg-slate-800/30 rounded-2xl border border-slate-200 dark:border-slate-700 cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-all group">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 rounded-lg bg-white dark:bg-slate-700 flex items-center justify-center text-slate-600 dark:text-slate-300 shadow-sm transition-colors"
                            :class="settings.darkMode ? 'text-yellow-500 bg-yellow-500/10' : 'text-indigo-500 bg-indigo-500/10'">
                            <i class="fas" :class="settings.darkMode ? 'fa-sun' : 'fa-moon'"></i>
                        </div>
                        <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">Modo de Color</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400" x-text="settings.darkMode ? 'Dark' : 'Light'"></span>
                        <div class="relative">
                            <div class="block bg-slate-200 dark:bg-slate-700 w-10 h-6 rounded-full transition"></div>
                            <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform shadow-md" 
                                :class="settings.darkMode ? 'translate-x-4 bg-indigo-500 shadow-indigo-500/50' : ''"></div>
                        </div>
                    </div>
                </div>
            </button>
        </div>

        <!-- Header Options -->
        <div class="mb-8 space-y-4">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest pl-1">Header Options</p>
            <div class="space-y-2">
                <x-settings-checkbox label="Fixed" model="headerFixed" />
                <x-settings-checkbox label="No Border" model="headerNoBorder" />
            </div>
        </div>

        <!-- Sidebar Options -->
        <div class="mb-8 space-y-4">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest pl-1">Sidebar Options</p>
            <div class="space-y-2">
                <x-settings-checkbox label="Collapsed" model="sidebarCollapsed" />
                <x-settings-checkbox label="Fixed" model="sidebarFixed" />
                <x-settings-checkbox label="Sidebar Mini" model="sidebarMini" />
                <x-settings-checkbox label="Nav Flat Style" model="navFlatStyle" />
                <x-settings-checkbox label="Nav Legacy Style" model="navLegacyStyle" />
                <x-settings-checkbox label="Nav Compact" model="navCompact" />
                <x-settings-checkbox label="Nav Child Indent" model="navChildIndent" />
                <x-settings-checkbox label="Nav Child Hide on Collapse" model="navChildHideOnCollapse" />
                <x-settings-checkbox label="Disable Hover Expand" model="disableHoverExpand" />
            </div>
        </div>

        <!-- Footer Options -->
        <div class="mb-8 space-y-4">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest pl-1">Footer Options</p>
            <div class="space-y-2">
                <x-settings-checkbox label="Fixed" model="footerFixed" />
            </div>
        </div>

        <!-- Small Text Options -->
        <div class="mb-8 space-y-4">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest pl-1">Small Text Options</p>
            <div class="space-y-2">
                <x-settings-checkbox label="Body" model="smallTextBody" />
                <x-settings-checkbox label="Navbar" model="smallTextNavbar" />
                <x-settings-checkbox label="Brand" model="smallTextBrand" />
                <x-settings-checkbox label="Sidebar Nav" model="smallTextSidebar" />
                <x-settings-checkbox label="Footer" model="smallTextFooter" />
            </div>
        </div>

        <!-- Header Colors -->
        <div class="mb-6">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest pl-1 mb-2">Navbar Variants</p>
            <div style="display: flex; flex-wrap: wrap; gap: 8px; padding-left: 4px;">
                @php
                    $navColors = [
                        'bg-indigo-600' => ['#4f46e5', 'Indigo'], 'bg-slate-900' => ['#0f172a', 'Dark'], 
                        'bg-emerald-600' => ['#059669', 'Emerald'], 'bg-rose-600' => ['#e11d48', 'Rose'], 
                        'bg-amber-500' => ['#f59e0b', 'Amber'], 'bg-blue-600' => ['#2563eb', 'Blue'],
                        'bg-purple-600' => ['#9333ea', 'Purple'], 'bg-pink-600' => ['#db2777', 'Pink'], 
                        'bg-cyan-600' => ['#0891b2', 'Cyan'], 'bg-white' => ['#ffffff', 'White'],
                        'bg-black' => ['#000000', 'Black'], 'bg-indigo-950' => ['#080a1a', 'Indigo Night']
                    ];
                @endphp
                @foreach($navColors as $class => $data)
                    <button @click="setHeaderColor('{{ $class }}')"
                        title="{{ $data[1] }}"
                        style="background-color: {{ $data[0] }}; width: 24px; height: 24px; flex: none;"
                        class="rounded shadow-sm border border-slate-200 dark:border-slate-700 transition-transform hover:scale-110"
                        :class="settings.headerColor === '{{ $class }}' ? 'ring-2 ring-sky-400 ring-offset-1 dark:ring-offset-slate-900 scale-110' : ''"></button>
                @endforeach
            </div>
        </div>

        <!-- Sidebar Colors (Dark) -->
        <div class="mb-6">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest pl-1 mb-2">Sidebar Dark Variants</p>
            <div style="display: flex; flex-wrap: wrap; gap: 8px; padding-left: 4px;">
                @php
                    $sidebarDarkColors = [
                        'bg-slate-900' => ['#0f172a', 'Slate'], 'bg-indigo-950' => ['#080a1a', 'Indigo Night'], 
                        'bg-emerald-950' => ['#022c22', 'Emerald Dark'], 'bg-rose-950' => ['#450a0a', 'Deep Rose'], 
                        'bg-amber-950' => ['#451a03', 'Deep Amber'], 'bg-blue-950' => ['#082f49', 'Deep Blue'],
                        'bg-purple-950' => ['#3b0764', 'Deep Purple'], 'bg-pink-950' => ['#500724', 'Deep Pink'], 
                        'bg-cyan-950' => ['#083344', 'Deep Cyan'], 'bg-black' => ['#000000', 'Pure Black']
                    ];
                @endphp
                @foreach($sidebarDarkColors as $class => $data)
                    <button @click="setSidebarColor('{{ $class }}')"
                        title="{{ $data[1] }}"
                        style="background-color: {{ $data[0] }}; width: 24px; height: 24px; flex: none;"
                        class="rounded shadow-sm border border-transparent transition-transform hover:scale-110"
                        :class="settings.sidebarColor === '{{ $class }}' ? 'ring-2 ring-sky-400 ring-offset-1 dark:ring-offset-slate-900 scale-110' : ''"></button>
                @endforeach
            </div>
        </div>

        <!-- Sidebar Colors (Light) -->
        <div class="mb-6">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest pl-1 mb-2">Sidebar Light Variants</p>
            <div style="display: flex; flex-wrap: wrap; gap: 8px; padding-left: 4px;">
                @php
                    $sidebarLightColors = [
                        'bg-white' => ['#ffffff', 'White'], 'bg-slate-50' => ['#f8fafc', 'Light Gray'], 
                        'bg-indigo-50' => ['#eef2ff', 'Light Indigo'], 'bg-emerald-50' => ['#ecfdf5', 'Light Emerald'], 
                        'bg-rose-50' => ['#fff1f2', 'Light Rose'], 'bg-amber-50' => ['#fffbeb', 'Light Amber'],
                        'bg-blue-50' => ['#eff6ff', 'Light Blue'], 'bg-purple-50' => ['#faf5ff', 'Light Purple'], 
                        'bg-pink-50' => ['#fdf2f8', 'Light Pink'], 'bg-cyan-50' => ['#ecfeff', 'Light Cyan']
                    ];
                @endphp
                @foreach($sidebarLightColors as $class => $data)
                    <button @click="setSidebarColor('{{ $class }}')"
                        title="{{ $data[1] }}"
                        style="background-color: {{ $data[0] }}; width: 24px; height: 24px; flex: none;"
                        class="rounded shadow-sm border border-slate-200 dark:border-slate-700 transition-transform hover:scale-110"
                        :class="settings.sidebarColor === '{{ $class }}' ? 'ring-2 ring-sky-400 ring-offset-1 dark:ring-offset-slate-900 scale-110' : ''"></button>
                @endforeach
            </div>
        </div>

        <!-- Sidebar Colors (Gradients) -->
        <div class="mb-8">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest pl-1 mb-2">Sidebar Gradient Variants</p>
            <div style="display: flex; flex-wrap: wrap; gap: 8px; padding-left: 4px;">
                @php
                    $sidebarGradients = [
                        'bg-gradient-to-b from-slate-900 to-slate-800' => ['linear-gradient(to bottom, #0f172a, #1e293b)', 'Slate Gradient'],
                        'bg-gradient-to-b from-indigo-900 to-purple-900' => ['linear-gradient(to bottom, #1e1b4b, #4338ca)', 'Cosmic Gradient'],
                        'bg-gradient-to-b from-emerald-900 to-teal-900' => ['linear-gradient(to bottom, #064e3b, #134e4a)', 'Forest Gradient'],
                        'bg-gradient-to-b from-rose-900 to-red-900' => ['linear-gradient(to bottom, #4c0519, #7f1d1d)', 'Sunset Gradient'],
                        'bg-gradient-to-b from-blue-900 to-indigo-900' => ['linear-gradient(to bottom, #1e3a8a, #1e1b4b)', 'Ocean Gradient']
                    ];
                @endphp
                @foreach($sidebarGradients as $class => $data)
                    <button @click="setSidebarColor('{{ $class }}')"
                        title="{{ $data[1] }}"
                        style="background: {{ $data[0] }}; width: 24px; height: 24px; flex: none;"
                        class="rounded shadow-sm border border-transparent transition-transform hover:scale-110"
                        :class="settings.sidebarColor === '{{ $class }}' ? 'ring-2 ring-sky-400 ring-offset-1 dark:ring-offset-slate-900 scale-110' : ''"></button>
                @endforeach
            </div>
        </div>

        <!-- Reset Button -->
        <div class="pt-4 border-t border-slate-200 dark:border-slate-800 mt-6 pb-2">
            <button @click="resetSettings()" 
                class="w-full py-3 px-4 bg-rose-600 hover:bg-rose-700 text-white !text-white rounded-xl font-bold text-xs uppercase tracking-widest transition-all shadow-lg shadow-rose-500/20 flex items-center justify-center space-x-2 border-none ring-offset-2 focus:ring-2 focus:ring-rose-500">
                <i class="fas fa-undo-alt text-white"></i>
                <span class="text-white">Restablecer Diseño</span>
            </button>
        </div>

        <div class="mt-4 p-4 bg-slate-50 dark:bg-slate-800/50 rounded-xl border border-slate-200 dark:border-slate-800">
            <p class="text-[10px] text-slate-500 dark:text-slate-400">
                <i class="fas fa-info-circle mr-1"></i>
                NexusCenter UI Modernized
            </p>
        </div>
    </div>
</div>
