@props(['label', 'model'])

<label @click="toggleSetting('{{ $model }}')" class="flex items-center justify-between cursor-pointer group px-1">
    <span class="text-sm text-slate-600 dark:text-slate-400 group-hover:text-slate-900 dark:group-hover:text-slate-200 transition-colors">
        {{ $label }}
    </span>
    <input type="checkbox" 
        class="rounded border-slate-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-slate-800 dark:border-slate-700 pointer-events-none" 
        :checked="settings.{{ $model }}">
</label>
