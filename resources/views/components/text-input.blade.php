@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none transition shadow-sm disabled:bg-slate-100 disabled:text-slate-500']) }}>
