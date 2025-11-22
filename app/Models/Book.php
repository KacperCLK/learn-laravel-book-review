<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;

class Book extends Model
{
    use HasFactory;

    /* Ta metoda w modelu wskazuje, że dany obiekt tego modelu może być powiązany z wieloma recenzjami 
    (klasa Review) poprzez relację jeden do wielu. Gdy obiekt tego modelu zostanie pobrany, 
    można łatwo uzyskać dostęp do powiązanych recenzji za pomocą tej metody.*/
    public function reviews(){
        return $this->hasMany(Review::class);
    }

    /* Poniższa funkcja:
        public function: Definiuje, że ta metoda jest dostępna publicznie.
        
        scopeTitle: Nazwa metody. W zakresach w Laravel, nazwa powinna zaczynać się
        od słowa kluczowego scope, po którym następuje nazwa zakresu.
        
        (Builder $query, string $title): Builder: Parametry i typy zwracane metody. 
        Metoda przyjmuje dwa parametry: $query (reprezentujący obiekt zapytania do 
        bazy danych) i $title (reprezentujący tytuł, który chcemy wyszukać). 
        Metoda zwraca obiekt Builder, co umożliwia łańcuchowanie dalszych metod zapytań.
        
        return $query->where("title", "like", "%".$title."%");: 
        Wewnątrz metody definiowane jest właściwe zapytanie. 
        Tutaj używane jest zapytanie where, aby wyszukać rekordy, 
        których kolumna "title" zawiera określony ciąg znaków 
        (podany w parametrze $title). Operator "like" jest używany do realizacji 
        wyszukiwania przy użyciu wzorca.
    */
    public function scopeTitle(Builder $query, string $title): Builder{
        // Builder wymaga: use Illuminate\Database\Eloquent\Builder;
        return $query->where("title", "like", "%".$title."%");
    }

    public function scopeWithReviewsCount(Builder $query, $from = null, $to = null): Builder{   
        return $query
            ->withCount([
                'reviews' => fn (Builder $q) => $this->dateRangeFilter($q, $from, $to)
            ]);
    }

    public function scopePopular(Builder $query, $from = null, $to = null): Builder{   
        return $query->withReviewsCount($from, $to)->orderByDesc('reviews_count'); 
    }

    public function scopeWithAvgRating(Builder $query, $from = null, $to = null): Builder{
        return $query
            ->withAvg([
                'reviews' => fn (Builder $q) => $this->dateRangeFilter($q, $from, $to)
            ], 'rating');
    }
    public function scopeTopRated(Builder $query, $from = null, $to = null): Builder{
        return $query->withAvgRating($from, $to)->orderByDesc('reviews_avg_rating');
    }

    public function scopeMinReviews(Builder $query, int $minReviews=0): Builder{
        return $query
            ->having('reviews_count','>=', $minReviews)
            ->orderByDesc('reviews_count');  
    }

    /* A poniżej wytłumaczenie funkcji prywatnej:
    ->withCount(['reviews' => function(Builder $q) use ($from, $to){ ... }]): 
    To jest część zapytania, która używa withCount do dołączenia liczby recenzji. 
    Parametr reviews to nazwa relacji w modelu Book, a funkcja anonimowa to 
    funkcja zamknięta (closure), w której definiujemy warunki dotyczące liczby 
    recenzji.

    if ($from && !$to) { ... } elseif (!$from && $to) { ... } elseif 
    ($from && $to) { ... }: Te warunki sprawdzają, czy podano datę 
    początkową ($from) i/lub datę końcową ($to). 
    W zależności od tego, jakie wartości są dostępne, stosowane 
    są różne warunki do zapytania dotyczącego recenzji.

    W przypadku $from i braku $to: Dodawane jest warunkowe zapytanie where, 
    które ogranicza wyniki do recenzji, które zostały stworzone po dacie 
    $from.

    W przypadku braku $from i $to: Dodawane jest warunkowe zapytanie where, 
    które ogranicza wyniki do recenzji, które zostały stworzone przed datą 
    $to.

    W przypadku obu $from i $to: Dodawane jest warunkowe zapytanie 
    whereBetween, które ogranicza wyniki do recenzji, 
    które zostały stworzone pomiędzy datą $from a $to.*/
    private function dateRangeFilter(Builder $query, $from = null, $to = null): Builder{
        if ($from && !$to){
            $query->where('created_at', '>=', $from);
        } elseif (!$from && $to){
            $query->where('created_at', '<=', $to);
        } elseif ($from && $to){
            $query->whereBetween('created_at', [$from, $to]);
        }
        return $query;
    }

    public function scopePopularLastMonth(Builder $query): Builder{
        return $query->popular(now()->subMonth(), now())
            ->topRated(now()->subMonth(), now())
            ->minReviews(2);
    }

    public function scopePopularLast6Months(Builder $query): Builder{
        return $query->popular(now()->subMonths(6), now())
            ->topRated(now()->subMonths(6), now())
            ->minReviews(5);
    }

    public function scopeHighestRatedLastMonth(Builder $query): Builder{
        return $query->topRated(now()->subMonth(), now())
            ->popular(now()->subMonth(), now())
            ->minReviews(2);
    }

    public function scopeHighestRatedLast6Months(Builder $query): Builder{
        return $query->topRated(now()->subMonths(6), now())
            ->popular(now()->subMonths(6), now())
            ->minReviews(5);
    }

    protected static function booted()
    {
        static::updated(fn (Book $book) => cache()->forget('book:' . $book->id));
        
        static::deleted(fn (Book $book) => cache()->forget('book:' . $book->id));
    }
}

