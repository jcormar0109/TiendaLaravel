<x-app-layout>

    <main class="max-w-7xl mx-auto px-6 py-12">

        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold mb-3">Descubre tu próxima lectura</h1>
            <p class="text-gray-500">Explora nuestra colección seleccionada</p>
        </div>

        <div class="mb-12 flex justify-center">
            <form method="GET" action="{{ route('book.search') }}"
                  class="w-full max-w-xl flex shadow-lg rounded-2xl overflow-hidden">

                <input type="text"
                       name="search"
                       value="{{ $search ?? '' }}"
                       placeholder="Buscar por título o autor..."
                       class="w-full px-5 py-3 outline-none text-sm">

                <button type="submit"
                        class="bg-slate-800 text-white px-5 hover:bg-teal-600 transition flex items-center justify-center">
                    <span class="material-symbols-outlined">search</span>
                </button>
            </form>
        </div>

        <h2 class="text-2xl font-semibold mb-6">Libros recomendados:</h2>

        <div class="relative">
            @if($books->count() > 5)
                <button id="prevBtn"
                        class="absolute left-0 top-1/2 -translate-y-1/2 bg-slate-800 text-white p-2 rounded-full shadow-lg z-10 hover:bg-teal-600 transition">
                    <span class="material-symbols-outlined">arrow_back_ios</span>
                </button>
            @endif

            <div id="carousel" class="flex gap-4 overflow-x-auto scroll-smooth scrollbar-hide px-4">
                @forelse ($books as $book)
                    <div class="flex-shrink-0 w-48 bg-white rounded-2xl shadow-md hover:shadow-lg transition flex flex-col">

                        <div class="relative overflow-hidden h-64 rounded-t-2xl">
                            <img src="{{ asset('storage/books/' . (int)$book->image . '.png') }}"
                                 alt="Portada de {{ $book->title }}"
                                 class="w-full h-full object-cover transition duration-500 hover:scale-105">
                            <div class="absolute top-2 right-2 bg-teal-600 text-white text-xs font-semibold px-2 py-1 rounded-full shadow">
                                {{ number_format($book->price, 2) }} €
                            </div>
                        </div>

                        <div class="p-3 flex flex-col flex-grow">
                            <h2 class="text-sm font-semibold truncate">{{ $book->title }}</h2>
                            <p class="text-xs text-gray-500 mt-1 truncate">{{ $book->author }}</p>

                            <div class="mt-1">
                                @if($book->stock > 10)
                                    <span class="inline-block bg-green-100 text-green-700 text-xs font-medium px-2 py-0.5 rounded-full">
                                    En stock
                                </span>
                                @elseif($book->stock > 0)
                                    <span class="inline-block bg-yellow-100 text-yellow-700 text-xs font-medium px-2 py-0.5 rounded-full">
                                    Últimas unidades
                                </span>
                                @else
                                    <span class="inline-block bg-red-100 text-red-600 text-xs font-medium px-2 py-0.5 rounded-full">
                                    Agotado
                                </span>
                                @endif
                            </div>

                            <a href="{{ route('book.show', $book) }}"
                               class="mt-auto text-center bg-slate-800 text-white py-2 rounded-xl hover:bg-teal-600 transition font-semibold shadow-md active:scale-95 mt-3 text-sm">
                                Ver detalles
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-gray-500 text-lg">No se encontraron libros.</div>
                @endforelse
            </div>

            @if($books->count() > 5)
                <button id="nextBtn"
                        class="absolute right-0 top-1/2 -translate-y-1/2 bg-slate-800 text-white p-2 rounded-full shadow-lg z-10 hover:bg-teal-600 transition">
                    <span class="material-symbols-outlined">arrow_forward_ios</span>
                </button>
            @endif
        </div>

        <div class="mt-8 flex justify-center">
            {{ $books->links() }}
        </div>

    </main>

    <script>
        const carousel = document.getElementById('carousel');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const scrollAmount = 300;

        if(prevBtn && nextBtn){
            prevBtn.addEventListener('click', () => {
                carousel.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
            });

            nextBtn.addEventListener('click', () => {
                carousel.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            });
        }
    </script>

    <style>
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>

</x-app-layout>
