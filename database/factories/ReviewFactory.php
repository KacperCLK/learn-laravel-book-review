<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/*  Po wcześniejszym stworzeniu modelu, w cmd:
    php artisan make:factory ReviewFactory --model=Review
    */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'book_id' => null,
            'review' => fake()->paragraph,
            'rating' => fake()->numberBetween(1, 5),    
            'created_at'=> fake()->dateTimeBetween('-2 years','now'),
            //Updated_at - będzie to losowy czas od czasu created_at do teraz.
            'updated_at'=> function (array $attributes) {
                return fake()->dateTimeBetween($attributes['created_at'], 'now');
            },
        ];
    }

    /* O co chodzi w tych funkcjach:
            public function good() {: To jest metoda o nazwie good. 
            W kontekście fabryki modelu, metoda ta definiuje stan, 
            który można później użyć do utworzenia instancji modelu z 
            określonymi atrybutami.
            return $this->state(function (array $attributes) {: Ta linijka zwraca stan,
            który jest definiowany jako funkcja anonimowa (closure). 
            Closure przyjmuje jako argument tablicę atrybutów i zwraca tablicę 
            nowych atrybutów, które chcesz przypisać do modelu.
            return ['rating' => faker()->numberBetween(4, 5),];: 
            W tej części zwracanej tablicy jest zdefiniowany nowy atrybut dla modelu. 
            W tym przypadku, atrybut rating będzie losową liczbą całkowitą pomiędzy 4 a 5,
            generowaną przy użyciu funkcji faker()->numberBetween(4, 5).
    */
    public function good(){
        return $this->state(function (array $attributes) {
            return [
                'rating' => fake()->numberBetween(4,5),
            ];
        });
    }
    public function average(){
        return $this->state(function (array $attributes) {
            return [
                'rating' => fake()->numberBetween(2,4),
            ];
        });
    }
    public function bad(){
        return $this->state(function (array $attributes) {
            return [
                'rating' => fake()->numberBetween(1,2),
            ];
        });
    }
}
