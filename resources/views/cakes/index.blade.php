<x-layout title="Catálogo - Pasteleria Luna">

    <h1 class="fw-light mb-4 title-luna">Nuestros pasteles</h1>

    <div class="row g-4">
        @forelse($cakes as $cake)
            <div class="col-12 col-md-6 col-lg-4">
                <x-cake-card :cake="$cake" />
            </div>
        @empty
            <p>Por ahora no hay pasteles disponibles.</p>
        @endforelse
    </div>

</x-layout>