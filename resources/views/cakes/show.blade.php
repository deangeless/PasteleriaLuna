<h1>{{ $cake->name }}</h1>
<p>{{ $cake->description }}</p>
<p>${{ number_format($cake->price, 2) }}</p>

<a href="{{ url('/') }}">Volver al catálogo</a>