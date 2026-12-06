<?php

class Store {

    public function __construct(
        private array $books
    ) {}

    // Поиск книги
    public function findBook(string $title): ?Book {

        foreach ($this->books as $book) {
            if ($book->title === $title) {
                return $book;
            }
        }

        return null;
    }

    // Покупка книги
    public function buyBook(Book $book): bool {
        return $book->takeCopy();
    }

    // Возврат книги
    public function returnBook(Book $book): bool {
        return $book->returnCopy();
    }

    // Добавление книги
    public function addBook(Book $book): bool {

        if ($this->findBook($book->title) !== null) {
            return false;
        }

        $this->books[] = $book;

        return true;
    }

    // Удаление книги
    public function removeBook(string $title): bool {

        foreach ($this->books as $key => $book) {

            if ($book->title === $title) {
                unset($this->books[$key]);

                return true;
            }
        }

        return false;
    }

    // Получение каталога
    public function getBooks(): array {
        return $this->books;
    }
}

?>