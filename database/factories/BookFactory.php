<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/*  Po wcześniejszym stworzeniu modelu, w cmd:
    php artisan make:factory BookFactory --model=Book
    */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'title' => fake()->sentence(3),
            'author' => fake()->name,
            'created_at'=> fake()->dateTimeBetween('-2 years','now'),
            //Updated_at - będzie to losowy czas od czasu created_at do teraz.
            'updated_at'=> function (array $attributes) {
                return fake()->dateTimeBetween($attributes['created_at'], 'now');
            },
        ];
    }
}
