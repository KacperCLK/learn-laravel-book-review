@extends('layouts.app')

@section('content')
    <h1 class="mb-10 text-2xl">Books</h1>

    {{-- Wyjaśnienie formularza:
        method="GET": Określa, że dane formularza będą przesyłane metodą GET. 
        W przypadku formularza wyszukiwania, gdzie przekazujemy parametry w URL, 
        metoda GET jest najczęściej używana.

        action="{{ route('books.index') }}": Określa, do której ścieżki URL
        zostanie wysłane żądanie formularza. W tym przypadku używamy 
        route('books.index'), co oznacza, że dane formularza zostaną przesłane 
        do metody index kontrolera BooksController.

        <input type="text" name="title" placeholder="Search by title" 
        value="{{ request('title') }}" class="input" />: Jest to pole tekstowe, 
        w którym użytkownik może wpisać tytuł książki do wyszukania. 
        Atrybut name="title" oznacza, że dane wprowadzone w tym polu będą 
        dostępne jako parametr o nazwie "title" po stronie serwera. 
        Atrybut value="{{ request('title') }}" ustawia wartość pola na wartość 
        przekazaną w zapytaniu GET dla klucza "title". Dzięki temu pole 
        zawsze będzie zawierać ostatnią wartość wyszukiwania po odświeżeniu strony.

        <button type="submit" class="btn">Search</button>: Przycisk "Search", 
        który po naciśnięciu wysyła formularz.

        <a href="{{ route('books.index') }}" class="btn">Clear</a>: 
        Link "Clear", który przenosi użytkownika na s
        tronę indeksową (czyli wszystkie książki) bez żadnych filtrów. 
        Działa jak czyszczenie filtrów w formularzu. --}}

    <form method="GET" action=" {{ route('books.index') }} " class="mb-4 flex items-center space-x-2">
        <input type="text" name="title" placeholder="Search by title"
            value="{{ request('title') }}" class="input h-10" />
        <input type="hidden" name="filter" value="{{ request('filter') }}">
        <button type="submit" class="btn h-10">Search</button>
        <a href="{{ route('books.index') }}" class="btn h-10">Clear</a>
    </form>

    <div class="filter-container mb-4 flex">
        @php
            $filters = [
                '' => 'Latest',
                'popular_last_month' => 'Popular Last Month',
                'popular_last_6months' => 'Popular Last 6 Months',
                'highest_rated_last_month' => 'Higest Rated Last Month',
                'highest_rated_last_6months' => 'Highest Rated Last 6 Months',
            ];
        @endphp
        
        {{-- @foreach ($filters as $key => $label): Początek pętli foreach. 
            Iteruje przez każdy element w kolekcji $filters, przy czym zmienna 
            $key reprezentuje klucz (indeks) elementu, a $label reprezentuje 
            wartość elementu. --}}
        @foreach ($filters as $key => $label)
            <a href="{{ route('books.index', array_merge(request()->query(), ['filter' => $key])) }}" 
                class="{{ request('filter') === $key || 
                    (request('filter') === null && $key === "") 
                    ? 'filter-item-active' : 'filter-item' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <ul>
        @forelse ($books as $book)
            <li class="mb-4">
                <div class="book-item">
                    <div class="flex flex-wrap items-center justify-between">
                        <div class="w-full flex-grow sm:w-auto">
                            <a href="{{ route('books.show', $book) }}" class="book-title">
                                {{ $book->title }}
                            </a>
                            <span class="book-author">
                                by {{ $book->author }}
                            </span>
                        </div>
                        <div>
                            <div class="book-rating">
                                {{-- {{ number_format($book->reviews_avg_rating, 1) }} --}}
                                <x-star-rating :rating="$book->reviews_avg_rating"/>
                                {{-- Wytłumaczenie number_format:
                                        number_format: Jest to funkcja w PHP, która 
                                        służy do formatowania liczby zmiennoprzecinkowej.

                                        $book->reviews_avg_ratings: Jest to właściwość 
                                        obiektu $book reprezentującego średnią ocenę 
                                        recenzji dla danej książki.
                                        , 1: Drugi argument number_format oznacza, ile 
                                        miejsc po przecinku powinno być wyświetlanych. 
                                        W tym przypadku jest to 1, co oznacza, że 
                                        chcemy jedno miejsce dziesiętne.--}}
                            </div>
                            <div class="book-review-count">
                                out of {{ $book->reviews_count }}
                                {{ Str::plural('review', $book->reviews_count) }}
                            </div>
                        </div>
                    </div>
                </div>
            </li>
        @empty
            <li class="mb-4">
                <div class="empty-book-item">
                    <p class="empty-text">No book found</p>
                    <a href="{{ route('books.index') }}" class="reset-link">reset criteria</a>
                </div>
            </li>
        @endforelse
    </ul>
    @if ($books->count())
        <nav class="mt-4">
            {{$books->links()}}
        </nav>
    @endif

@endsection