@props(['cake'])

<div class="card h-100">
    <div class="card-body">

        <div class="d-flex align-items-center gap-2 mb-2 justify-content-between">
            <h5 class="card-title mb-0">{{ $cake->name }}</h5>

            @if($cake->isAvailable())
                <span class="badge text-bg-success">Disponible</span>
            @else
                <span class="badge text-bg-secondary">No disponible</span>
            @endif
        </div>

        <p class="card-text">{{ $cake->description }}</p>
        <h5 class="fw-bold">${{ number_format($cake->price, 2) }}</h5>

    </div>

    <div class="card-footer bg-white border-0">
        <a href="{{ url('/cakes/' . $cake->id) }}" class="btn btn-outline-luna btn-sm w-100 fw-bold fs-6">Ver detalles</a>
    </div>

</div>