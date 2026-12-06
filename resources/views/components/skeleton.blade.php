@props([
    'lines' => 3,
])

<div {{ $attributes->merge(['class' => 'space-y-2.5 animate-pulse']) }} aria-busy="true" aria-label="Cargando contenido">
    @for ($i = 0; $i < $lines; $i++)
        <div class="h-4 rounded-md bg-upqua-subtle {{ $i === $lines - 1 ? 'w-2/3' : 'w-full' }}"></div>
    @endfor
</div>
