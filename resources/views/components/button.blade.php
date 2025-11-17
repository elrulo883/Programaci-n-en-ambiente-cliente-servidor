@php
    // Lógica para cambiar el color basado en el tipo
    // Si el tipo es 'primary', usa azul. Si no (ej. 'secondary'), usa gris.
    $bgColor = $type === 'primary' ? '#0d6efd' : '#6c757d';
@endphp

<a href="{{ $href }}"
   style="display: inline-block; padding: 0.5rem 1rem; background-color: {{ $bgColor }}; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;">
    {{ $slot }}

</a>
