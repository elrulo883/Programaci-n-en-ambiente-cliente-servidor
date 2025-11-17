<form method="POST" action="{{ $action }}">
    @csrf
    @if($method === 'PUT') @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $customer->first_name ?? '') }}">
        @error('first_name')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Apellido</label>
        <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $customer->last_name ?? '') }}">
        @error('last_name')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $customer->email ?? '') }}">
        @error('email')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Fecha de nacimiento</label>
        <input type="date" name="birthdate" class="form-control" value="{{ old('birthdate', optional($customer->birthdate)->format('Y-m-d') ?? '') }}">
        @error('birthdate')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Balance</label>
        <input type="number" step="0.01" name="balance" class="form-control" value="{{ old('balance', $customer->balance ?? 0) }}">
        @error('balance')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Meta (clave-valor JSON)</label>
        <textarea name="metadata" class="form-control" placeholder='{"source":"web"}'>{{ old('metadata', isset($customer) && $customer->metadata ? json_encode($customer->metadata) : '') }}</textarea>
        <small class="form-text text-muted">Ingresa JSON válido opcionalmente.</small>
        @error('metadata')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
            {{ old('is_active', $customer->is_active ?? true) ? 'checked' : '' }}>
        <label class="form-check-label" for="is_active">Activo</label>
    </div>

    <button class="btn btn-primary" type="submit">Guardar</button>
</form>
