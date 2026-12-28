<x-layout title="Editar pastel - Pastelería Luna">

    <h1 class="fw-light title-luna mb-4">Editar pastel</h1>

    <form method="POST" action="{{ route('admin.cakes.update', $cake) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Nombre</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $cake->name) }}">
            @error('name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Descripción</label>
            <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $cake->description) }}</textarea>
            @error('description')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Precio</label>
            <input type="number" name="price" id="price" class="form-control"
                   step="0.01" min="0" value="{{ old('price', $cake->price) }}">
            @error('price')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input type="checkbox" name="is_available" id="is_available" class="form-check-input" value="1"
                   @checked(old('is_available', $cake->is_available))>
            <label for="is_available" class="form-check-label">Disponible</label>
        </div>

        <button type="submit" class="btn btn-dark">Guardar cambios</button>
        <a href="{{ route('admin.cakes.index') }}" class="btn btn-link">Cancelar</a>
    </form>

</x-layout>