<x-layout title="Administración - Pastelería Luna">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-light title-luna mb-0">Administrar pasteles</h1>
        <a href="{{ route('admin.cakes.create') }}" class="btn btn-dark">Nuevo pastel</a>
    </div>

    <form method="GET" action="{{ route('admin.cakes.index') }}" class="row g-2 mb-4">
        <div class="col-12 col-md-4">
            <select name="availability" class="form-select">
                <option value="all" @selected($availability === 'all')>Todos</option>
                <option value="available" @selected($availability === 'available')>Disponibles</option>
                <option value="unavailable" @selected($availability === 'unavailable')>No disponibles</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-dark">Filtrar</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Disponibilidad</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cakes as $cake)
                    <tr>
                        <td>{{ $cake->name }}</td>
                        <td>${{ number_format($cake->price, 2) }}</td>
                        <td>
                            @if($cake->isAvailable())
                                <span class="badge text-bg-success">Disponible</span>
                            @else
                                <span class="badge text-bg-secondary">No disponible</span>
                            @endif
                        </td>
                        <td class="text-end">

                            <form method="POST" action="{{ route('admin.cakes.toggle-availability', $cake) }}"
                                class="d-inline">
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn btn-outline-dark btn-sm">
                                    {{ $cake->isAvailable() ? 'Desactivar' : 'Activar' }}
                                </button>

                            </form>

                            <a href="{{ route('admin.cakes.edit', $cake) }}"
                                class="btn btn-outline-success btn-sm">Editar</a>

                            <form method="POST" action="{{ route('admin.cakes.destroy', $cake) }}" class="d-inline"
                                onsubmit="return confirm('¿Eliminar este pastel?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Aún no hay pasteles.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</x-layout>