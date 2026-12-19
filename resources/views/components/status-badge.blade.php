@props(['status'])

<span {{ $attributes->merge(['class' => 'px-3 py-1 rounded-full text-xs font-semibold tracking-wide '
    . ($status === 'Kosong' ? 'bg-teal-100 text-teal-800' : 'bg-slate-200 text-slate-700')]) }}>
    {{ strtoupper($status) }}
</span>