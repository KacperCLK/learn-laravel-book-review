<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        /*Tworzymy 100 książek, które będą posiadzły od 5 do 30 recenzji.
            Na początku tworzymy 33 modele Book, potem dla każdej z nich tworzymy
            recenzje, randomową ilość razy, wylosowane wcześniej, i wywołujemy meteodę
            good() dla każdej książki, nadpisując wcześniej utworzone dane 
            (po co to jest, wytłumaczono w Factory Review), a na końcu tworzymy.*/
        Book::factory(33)->create()->each(function ($book) {
            $numReviews = random_int(5,30);

            Review::factory()->count($numReviews)
                ->good()
                ->for($book)
                ->create();
        });

        Book::factory(33)->create()->each(function ($book) {
            $numReviews = random_int(5,30);

            Review::factory()->count($numReviews)
                ->average()
                ->for($book)
                ->create();
        });

        Book::factory(34)->create()->each(function ($book) {
            $numReviews = random_int(5,30);

            Review::factory()->count($numReviews)
                ->bad()
                ->for($book)
                ->create();
        });
    }
}
