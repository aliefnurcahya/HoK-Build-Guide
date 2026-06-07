@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-mono-gaming uppercase text-2xs tracking-wider text-slate-400 font-semibold mb-1']) }}>
    {{ $value ?? $slot }}
</label>
