<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        // Por ahora los productos están en un arreglo temporal.
        // Más adelante se reemplazará por: $productos = Producto::all();
        $productos = [
            ['nombre' => 'Postre de tres leches', 'precio' => 30000, 'imagen' => 'tres-leches.jpg'],
            ['nombre' => 'Postre de granola',     'precio' => 35000, 'imagen' => 'granola.jpg'],
            ['nombre' => 'Pudín de chocolate',    'precio' => 25000, 'imagen' => 'pudin.jpg'],
            ['nombre' => 'Fresas con crema',      'precio' => 20000, 'imagen' => 'fresas-con-crema.jpg'],
            ['nombre' => 'Especial de chocolate', 'precio' => 32000, 'imagen' => 'banner.jpg'],
        ];

        return view('productos', compact('productos'));
    }
}
