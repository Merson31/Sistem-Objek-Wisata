@props(['disabled' => false])

<input @disabled($disabled)
    {{ $attributes->merge(['class' => 'bg-zinc-500 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm placeholder-slate-300 text-white']) }}>
