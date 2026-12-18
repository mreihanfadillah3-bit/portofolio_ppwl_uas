@props([
    'label',
    'value',
    'color' => 'text-blue-600'
])

<div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
        {{ $label }}
    </p>

    <p class="text-3xl font-bold mt-2 {{ $color }}">
        {{ $value }}
    </p>
</div>