<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = ['rating', 'review'];

    /*ta metoda w modelu wskazuje, że dany obiekt tego modelu "należy do" konkretnej książki 
    (klasa Book) poprzez relację wiele do jednego. Gdy obiekt tego modelu zostanie pobrany, 
    można łatwo uzyskać dostęp do powiązanej książki za pomocą tej metody.*/
    public function book(){
        return $this->belongsTo(Book::class);
    }


    protected static function booted()
    {
        static::updated(fn (Review $review) 
            => cache()->forget('book:' . $review->book_id));
        
        static::deleted(fn (Review $review) 
            => cache()->forget('book:' . $review->book_id));

        static::created(fn (Review $review) 
            => cache()->forget('book:' . $review->book_id));
    }
}
