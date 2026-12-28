<h1>Pastelería Luna</h1>

@forelse($cakes as $cake)
    <article>
        <h2>
            <a href="{{ url('/cakes/' . $cake->id) }}">{{ $cake->name }}</a>
        </h2>
        <p>{{ $cake->description }}</p>
        <p>${{ number_format($cake->price, 2) }}</p>
    </article>
@empty
    <p>Por ahora no hay pasteles disponibles.</p>
@endforelse