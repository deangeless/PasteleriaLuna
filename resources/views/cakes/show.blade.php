<x-layout :title="$cake->name . ' - Pasteleria Luna'">


    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <h1 class="h3 fw-bold mb-0 text-break">{{ $cake->name }}</h1>

                        @if($cake->isAvailable())
                            <span class="badge text-bg-success">Disponible</span>
                        @else
                            <span class="badge text-bg-secondary">No disponible</span>
                        @endif
                    </div>

                    <p class="card-text">{{ $cake->description }}</p>

                    <p class="fw-bold fs-4 mb-4">
                        ${{ number_format($cake->price, 2) }}
                    </p>

                    <a href="{{ url('/') }}" class="btn btn-outline-luna fw-bold">
                        Volver al catálogo
                    </a>

                </div>
            </div>
        </div>
    </div>

</x-layout>