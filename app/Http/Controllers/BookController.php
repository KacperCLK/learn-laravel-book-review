<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /* Wytłumaczenie Request $request:
        W Laravel, $request jest obiektem klasy Illuminate\Http\Request, 
        który reprezentuje żądanie HTTP przesłane do aplikacji. 
        Jest to często używany parametr w kontrolerach do dostępu do danych 
        przesłanych w żądaniu, takich jak dane formularza, dane z URL-a 
        (parametry ścieżki) czy nagłówki żądania.

        W kontekście funkcji index w kontrolerze, Request $request jest 
        żywane do odczytu i manipulacji danymi przesłanymi w żądaniu HTTP. 
        Na przykład, możesz użyć tego obiektu do pobrania danych z formularza, 
        parametrów URL, nagłówków, danych sesji itp.
    */
    public function index(Request $request)
    {
        $title = $request->input("title");
        $filter = $request->input("filter","");

        // when - jeżeli prześlemy $title to funkcja się odpali, jak nie to nie.
        $books = Book::when($title, fn ($query, $title) => $query->title($title));

        $books = match ($filter) {
            'popular_last_month' => $books->popularLastMonth(),
            'popular_last_6months' => $books->popularLast6Months(),
            'highest_rated_last_month' => $books->highestRatedLastMonth(),
            'highest_rated_last_6months' => $books->highestRatedLast6Months(),
            default => $books->latest()->withAvgRating()->withReviewsCount(),
        };

        $books = $books->paginate(10);
        //$books = $books->get();
        
        /* Wyjaśnienie cache:
            Poniższy kod wykorzystuje mechanizm pamięci podręcznej (cache) 
            w Laravel do przechowywania wyników zapytania do bazy danych 
            przez określony czas. Poniżej jest rozbicie kodu:

            $cacheKey: Jest to zmienna, która służy do utworzenia unikalnego klucza 
            dla pamięci podręcznej. Klucz ten jest zbudowany z trzech części:
                'books:': Jest to stały prefiks, który służy do oznaczenia, 
                że dane w pamięci podręcznej są związane z książkami.
                $filter: To zmienna, która jest przekazywana do funkcji i 
                identyfikuje, jakie zapytanie jest przechowywane w pamięci 
                podręcznej (np. 'popular_last_month', 'highest_rated_last_6months', 
                itp.).
                $title: To również zmienna przekazywana do funkcji i identyfikuje 
                tytuł, na podstawie którego jest filtrowane zapytanie.

            Te trzy elementy są konkatenowane, tworząc unikalny klucz pamięci podręcznej.

            cache()->remember($cacheKey, 3600, function () use ($books) { ... }): 
            Jest to metoda Laravel do zarządzania pamięcią podręczną. 
            W tym przypadku używa funkcji remember, która sprawdza, 
            czy dane są już w pamięci podręcznej pod określonym kluczem ($cacheKey). 
            Jeśli tak, zwraca dane z pamięci podręcznej. Jeśli nie, 
            wykonuje podaną funkcję anonimową (closure), aby uzyskać dane.
                $cacheKey: Jest to unikalny klucz identyfikujący dane w pamięci 
                podręcznej.
                3600: To czas w sekundach, przez jaki dane mają być przechowywane w 
                pamięci podręcznej. W tym przypadku 3600 sekund, co oznacza godzinę.
                function () use ($books) { return $books->get(); }: Jest to funkcja anonimowa, która jest wywoływana tylko wtedy, gdy dane nie są już w pamięci podręcznej. W tym przypadku zapytanie do bazy danych ($books->get()) jest wykonane, a jego wynik jest zapisywany w pamięci podręcznej pod podanym kluczem.

            Podsumowując, ten kod sprawdza, czy wyniki zapytania do bazy danych są 
            już w pamięci podręcznej. Jeśli tak, są one zwracane. Jeśli nie, 
            zapytanie do bazy danych jest wykonane, wyniki są zapisywane w 
            pamięci podręcznej i zwracane. To pomaga w zwiększeniu wydajności, 
            szczególnie jeśli dane niezmienne lub zmieniają się rzadko. 
        */
        //
        /* 
            $cacheKey = 'books:' . $filter . ':' . $title;
            $books = cache()->remember($cacheKey, 3600, function () use ($books) {
                return $books->get();
            });
        */

        //compact znajdzie zmienną o nazwie books i zmieni ją w array
        return view("books.index", compact("books"));
    }

    /**
     * Show the form for creating a new resource.
     *
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     */
    public function show(int $id)
    { 
        $cacheKey = "book:". $id;

        /* Wytłumaczenie:
            ['book' => $book->load([...])]: Jest to tablica asocjacyjna, 
            w której przekazujesz dane do widoku. Klucz 'book' będzie 
            dostępny w widoku i zawiera obiekt książki. $book->load([...]) 
            używa metody load do ładowania relacji (np. recenzji) wraz z 
            określonymi warunkami. W tym przypadku używasz funkcji anonimowej 
            (closure) do sortowania recenzji według daty wstecznej (latest()).           
            
            To oznacza, że relacja "reviews" w obiekcie książki ($book) zostanie 
            załadowana, a recenzje będą posortowane od najnowszej do najstarszej. */
        $book = 
        //cache()->remember(
        //    $cacheKey,
        //    3600, 
        //    fn() => 
            Book::with([
                'reviews' => fn ($query) => $query->latest()
            ])->withAvgRating()->withReviewsCount()->findOrFail($id)
        //)
        ;
                    
        $reviews = $book->reviews()->paginate(5);

        return view("books.show", compact('book', 'reviews'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
