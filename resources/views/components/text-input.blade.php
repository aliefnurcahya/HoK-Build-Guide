@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'glass-input rounded-lg px-4 py-2.5 font-mono-gaming text-sm block transition-all w-full']) !!}>
