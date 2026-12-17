@php
    $classes = [
        'pending' => 'bg-neutral-200 text-neutral-800',
        'paid' => 'bg-neutral-950 text-white',
        'expired' => 'bg-white text-neutral-500 border border-neutral-950/20',
        'failed' => 'bg-white text-neutral-950 border border-neutral-950',
    ];
    $labels = [
        'pending' => 'Pending',
        'paid' => 'Dibayar',
        'expired' => 'Kadaluarsa',
        'failed' => 'Gagal',
    ];
@endphp
<span class="inline-block px-2.5 py-1 text-xs font-bold uppercase tracking-wider {{ $classes[$status] ?? 'bg-neutral-100 text-neutral-600' }}">
    {{ $labels[$status] ?? $status }}
</span>
