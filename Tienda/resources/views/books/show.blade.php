<x-app-layout>

<main class="max-w-7xl mx-auto px-6 py-14">

    <div class="grid md:grid-cols-2 gap-16 items-stretch">

        <div class="rounded-3xl shadow-2xl overflow-hidden h-[750px]">
            <img src="{{ asset('storage/books/' . (int)$book->image . '.png') }}"
                 alt="Portada de {{ $book->title }}"
                 class="w-full h-full object-cover transition duration-500 hover:scale-105">
        </div>

        <div class="bg-white rounded-3xl shadow-2xl p-12 flex flex-col justify-between">

            <div>

                <h1 class="text-4xl font-bold mb-4 leading-tight">
                    {{ $book->title }}
                </h1>

                <p class="text-lg text-gray-500 mb-8">
                    Escrito por
                    <span class="font-medium text-gray-700">
                        {{ $book->author }}
                    </span>
                </p>

                <div class="mb-8">
                    <span class="text-4xl font-bold text-teal-600">
                        {{ number_format($book->price, 2) }} €
                    </span>
                    <span class="text-sm text-gray-400 ml-2">
                        IVA incluido
                    </span>
                </div>

                <div class="border-t border-gray-200 pt-6 space-y-4 text-gray-700">

                    <div class="flex justify-between">
                        <span class="font-semibold">ISBN</span>
                        <span>{{ $book->isbn }}</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="font-semibold">Envío</span>
                        <span>24 - 48 horas</span>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="font-semibold">Stock</span>
                        @if($book->stock > 0)
                            <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-medium">
                                {{ $book->stock }} disponibles
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-red-100 text-red-600 text-sm font-medium">
                                Sin stock
                            </span>
                        @endif
                    </div>

                </div>

                <div class="border-t border-gray-200 mt-8 pt-6">
                    <h3 class="font-semibold mb-3 text-lg">Descripción</h3>
                    <p class="text-gray-600 leading-relaxed">
                        {{ $book->resume }}
                    </p>
                </div>

            </div>

            <div class="mt-12">
                <button class="w-full bg-slate-900 text-white py-5 rounded-2xl text-lg font-semibold
                               hover:bg-teal-600 transition duration-300 shadow-lg
                               active:scale-95 flex items-center justify-center gap-3">
                    <span class="material-symbols-outlined">shopping_cart</span>
                    Añadir al carrito
                </button>
            </div>

        </div>

    </div>

</main>
</x-app-layout>
