@extends('layouts.app')

@section('titulo', 'Productos')

@section('contenido')

    <section class="encabezado-pagina">
        <p>Nuestro menú</p>
        <h1>Todos nuestros postres</h1>
    </section>

    <section class="menu-completo contenedor">
        <h2>Productos</h2>

        <!-- La vista recibe $productos desde ProductoController y la recorre -->
        <div class="Postres">
            @foreach ($productos as $producto)
                <div class="cucha">
                    <img src="{{ asset('images/' . $producto['imagen']) }}" alt="{{ $producto['nombre'] }}">
                    <h3>{{ $producto['nombre'] }}</h3>
                    <p class="precio">${{ number_format($producto['precio'], 0, ',', '.') }}</p>
                    <a href="#contacto" class="cucha-boton">Pedir</a>
                </div>
            @endforeach
        </div>
    </section>

@endsection
