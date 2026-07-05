<footer :class="[
    settings.footerFixed ? 'bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-t border-slate-200 dark:border-slate-800 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]' : 'bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800', 
    settings.smallTextFooter ? 'text-[10px] py-1' : 'text-xs py-2'
]" 
    class="px-6 transition-all duration-300 z-40 w-full">
    <div class="flex flex-col md:flex-row items-center justify-between gap-4">
        <p class="text-slate-500 dark:text-slate-400 text-center md:text-left">
            &copy; {{ date('Y') }} <span class="font-bold text-indigo-600 dark:text-indigo-400" :class="settings.smallTextBrand ? 'text-[10px]' : ''">NexusCenter CENTER</span>. 
            Todos los derechos reservados.
        </p>
        <div class="flex items-center space-x-4 text-slate-400 dark:text-slate-500" :class="settings.smallTextFooter ? 'text-[10px]' : 'text-xs'">
            <a href="#" class="hover:text-indigo-500 transition-colors">Soporte</a>
            <span class="w-1 h-1 bg-slate-300 dark:bg-slate-700 rounded-full"></span>
            <a href="#" class="hover:text-indigo-500 transition-colors">Términos</a>
            <span class="w-1 h-1 bg-slate-300 dark:bg-slate-700 rounded-full"></span>
            <span class="flex items-center">
                v5.2.0 <i class="fas fa-check-circle ml-1 text-emerald-500"></i>
            </span>
        </div>
    </div>
</footer>
