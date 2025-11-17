<div {{ $attributes->merge(['class' => 'alert alert-' . $type, 'role' => 'alert']) }}>
    <strong>Mensaje:</strong> {{ $message }}
</div>

@php
    $bgColor = $type === 'success' ? '#d4edda' : '#f8d7da'; // Verde para éxito, Rojo para otros
    $borderColor = $type === 'success' ? '#c3e6cb' : '#f5c6cb';
@endphp

<div style="padding: 1rem; border: 1px solid {{ $borderColor }}; background-color: {{ $bgColor }}; border-radius: 5px; margin-bottom: 1rem;">
    {{ $message }}
</div>
