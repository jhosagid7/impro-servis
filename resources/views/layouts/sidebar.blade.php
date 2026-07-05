<div x-data="{ hovered: false }"
    @mouseenter="if(!settings.disableHoverExpand) hovered = true"
    @mouseleave="hovered = false"
    @php
        $isLightSidebar = "settings.sidebarColor.includes('-50') || settings.sidebarColor === 'bg-white'";
    @endphp
    :class="[
        (settings.sidebarCollapsed && !hovered) ? (settings.sidebarMini ? 'w-20' : 'w-0') : 'w-64', 
        settings.sidebarColor,
        ({{ $isLightSidebar }}) ? 'text-slate-600 border-slate-200 shadow-slate-200' : 'text-slate-300 border-slate-800 shadow-black/50'
    ]" 
    class="relative flex flex-col min-h-screen transition-all duration-300 ease-in-out border-r shadow-xl overflow-hidden z-30">
    <!-- Brand / Logo -->
    <div class="flex items-center justify-between px-6 py-5 border-b transition-colors duration-300"
        :class="({{ $isLightSidebar }}) ? 'bg-slate-50/50 border-slate-200' : 'bg-slate-950/50 border-slate-800/50'">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
            <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center shadow-lg shadow-indigo-500/20 group-hover:scale-110 transition-transform">
                <i class="fas fa-rocket text-white text-sm"></i>
            </div>
            <span x-show="!settings.sidebarCollapsed || hovered" x-transition.opacity 
                :class="settings.smallTextBrand ? 'text-base' : 'text-xl'"
                class="font-bold tracking-tight text-white group-hover:text-indigo-400 transition-colors">NexusCenter</span>
        </a>
    </div>

    <!-- User Section -->
    <div class="px-6 py-6 border-b transition-colors duration-300"
        :class="({{ $isLightSidebar }}) ? 'border-slate-200' : 'border-slate-800/30'">
        <div class="flex items-center space-x-4">
            <div class="relative">
                <img class="w-10 h-10 rounded-xl border-2 border-slate-800 object-cover shadow-inner" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6366f1&color=fff" alt="User">
                <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-emerald-500 border-2 border-slate-900 rounded-full"></div>
            </div>
            <div x-show="!settings.sidebarCollapsed || hovered" x-transition.opacity class="flex-1 min-w-0">
                <p class="text-sm font-semibold truncate" :class="({{ $isLightSidebar }}) ? 'text-slate-800' : 'text-white'">{{ Auth::user()->name }}</p>
                <p class="text-xs text-slate-500 truncate flex items-center">
                    <span class="w-2 h-2 bg-indigo-500 rounded-full mr-1.5 animate-pulse"></span>
                    SaaS Admin
                </p>
            </div>
        </div>
    </div>

    <!-- Nav Menu -->
    <nav :class="{ 'space-y-0': settings.navCompact, 'space-y-2': !settings.navCompact, 'text-[11px]': settings.smallTextSidebar, 'text-sm': !settings.smallTextSidebar }" 
        class="flex-1 px-4 py-6 overflow-y-auto scrollbar-thin scrollbar-thumb-slate-800 transition-all duration-200">
        <p x-show="!settings.sidebarCollapsed || hovered" class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-4">Menú Principal</p>
        
        <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="fa-tachometer-alt">
            DASHBOARD
        </x-sidebar-link>

        <x-sidebar-link href="#" icon="fa-shopping-cart">
            VENTAS
        </x-sidebar-link>

        <x-sidebar-link href="#" icon="fa-file-invoice-dollar">
            LISTA DE PRECIOS
        </x-sidebar-link>

        <p x-show="!settings.sidebarCollapsed || hovered" class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest mt-8 mb-4">Administración</p>

        <x-sidebar-link href="#" icon="fa-users">
            PERSONAL
        </x-sidebar-link>

        <x-sidebar-link href="#" icon="fa-folder">
            CATALOGOS
        </x-sidebar-link>

        <x-sidebar-link href="#" icon="fa-chart-bar">
            REPORTES
        </x-sidebar-link>

        <x-sidebar-link href="#" icon="fa-cogs">
            SISTEMA
        </x-sidebar-link>
    </nav>

    <!-- Footer -->
    <div x-show="!settings.sidebarCollapsed || hovered" x-transition.opacity class="p-4 border-t transition-colors duration-300"
        :class="({{ $isLightSidebar }}) ? 'bg-slate-50/50 border-slate-200' : 'bg-slate-950/50 border-slate-800/50'">
        <div class="px-4 py-3 rounded-xl bg-gradient-to-br from-indigo-600 to-indigo-700 shadow-lg shadow-indigo-500/20">
            <p class="text-xs font-bold text-white mb-1 uppercase tracking-tighter">Plan Pro</p>
            <p class="text-[10px] text-indigo-100 opacity-80 leading-tight">Acceso total a todos los módulos Nexus.</p>
        </div>
    </div>
</div>
