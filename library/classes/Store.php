<?php

class Store{
    public function __construct(
        private array $books
    ){}

    public function findBook(string $title): ?Book {

    foreach ($this->books as $book) {
        if ($book->title === $title) {
            return $book;
        }
    }

    return null;
}

public function buyBook(Book $book): bool {
    return $book->takeCopy();
}

public function returnBook(Book $book): bool {
    return $book->returnCopy();
}

}

?>