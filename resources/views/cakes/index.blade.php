<x-layout title="Catálogo - Pasteleria Luna">

    <h1 class="fw-light mb-4 title-luna">Nuestros pasteles</h1>

    <form method="GET" action="{{ url('/') }}" class="row g-2 mb-4">
        <div class="col-12 col-md-8">
            <input type="text" name="q" class="form-control" placeholder="Buscar pastel..." value="{{ $search }}">
        </div>
        <div class="col-12 col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-dark">Buscar</button>
            @if($search !== '')
                <a href="{{ url('/') }}" class="btn btn-outline-dark">Limpiar</a>
            @endif
        </div>
    </form>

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