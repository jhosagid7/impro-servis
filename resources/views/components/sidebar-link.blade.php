@props(['active' => false, 'icon' => 'fa-circle'])

@php
    $isLightSidebar = "settings.sidebarColor.includes('-50') || settings.sidebarColor === 'bg-white'";
@endphp

<a {{ $attributes->merge(['class' => 'flex items-center text-sm font-medium transition-all duration-200 group']) }}
    :class="[
        settings.navFlatStyle ? 'rounded-none' : 'rounded-xl',
        settings.navCompact ? 'px-3 py-1.5' : 'px-4 py-3',
        {{ $active ? 'true' : 'false' }} 
            ? 'bg-indigo-600/10 text-indigo-600 ring-1 ring-indigo-500/20 shadow-sm' 
            : (({{ $isLightSidebar }}) 
                ? 'text-slate-500 hover:bg-slate-100 hover:text-slate-900' 
                : 'text-slate-400 hover:bg-slate-800/50 hover:text-white')
    ]"
>
    <div class="flex items-center justify-center transition-all duration-200"
        :class="settings.navCompact ? 'w-6 h-6 mr-2' : 'w-8 h-8 mr-3'">
        <i class="fas {{ $icon }} text-lg transition-colors duration-200"
            :class="[
                {{ $active ? 'true' : 'false' }} 
                    ? 'text-indigo-600' 
                    : (({{ $isLightSidebar }}) 
                        ? 'text-slate-400 group-hover:text-slate-700' 
                        : 'text-slate-500 group-hover:text-white')
            ]"></i>
    </div>
    <span x-show="!settings.sidebarCollapsed || hovered" x-transition.opacity class="tracking-wide truncate">{{ $slot }}</span>
</a>
