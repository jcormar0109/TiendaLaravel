<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Librería Online</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
</head>

<body class="bg-gray-100 text-gray-800 min-h-screen">

<header class="bg-[#263238] text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <div class="flex items-center gap-6">
            <a href="{{ route('book.index') }}" class="flex items-center gap-2 px-3 py-2 rounded hover:bg-white/10 transition">
                <span class="material-symbols-outlined">menu_book</span>
                Librería Online
            </a>

            <a href="{{ route('cart.index') }}" class="flex items-center gap-2 px-3 py-2 rounded hover:bg-white/10 transition relative">
                <span class="material-symbols-outlined">shopping_cart</span>
                Carrito
                @php
                    $cart = session('cart');
                    $count = ($cart && method_exists($cart, 'count')) ? $cart->count() : 0;
                @endphp
                @if($count > 0)
                    <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                        {{ $count }}
                    </span>
                @endif
            </a>
        </div>

    </div>
</header>

<main class="max-w-7xl mx-auto px-6 py-10">
    {{$slot}}
</main>

</body>
</html>
