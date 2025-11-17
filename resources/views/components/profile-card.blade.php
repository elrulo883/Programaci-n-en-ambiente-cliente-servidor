<div style="border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); overflow: hidden; max-width: 300px;">
    <img src="{{ $imageUrl }}" alt="Foto de {{ $name }}" style="width: 100%; height: auto;">
    <div style="padding: 1rem;">
        <h3 style="margin-top: 0;">{{ $name }}</h3>
        <div style="font-size: 0.9rem; color: #555;">
            {{ $slot }}
        </div>
    </div>
</div>
