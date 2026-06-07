@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'text-2xs text-rose-400 font-mono-gaming mt-1.5 space-y-1 list-none pl-0']) }}>
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
