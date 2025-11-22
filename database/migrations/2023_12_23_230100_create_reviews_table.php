<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            $table->text('review');
            $table->unsignedBigInteger('rating');
            
            $table->timestamps();

            /* Kod tworzy relację klucza obcego między bieżącą tabelą a tabelą books.
               Klucz obcy ma nazwę book_id w bieżącej tabeli i odnosi się do kolumny id w tabeli books. 
               Jeśli książka zostanie usunięta z tabeli books, wszystkie powiązane wpisy w bieżącej tabeli z 
               odpowiednim book_id również zostaną usunięte, dzięki opcji onDelete('cascade'). */
            $table->unsignedBigInteger('book_id');
            $table->foreign('book_id')->references('id')->on('books')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reviews');
    }
};
