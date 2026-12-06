
<?php

abstract class User {

    public function __construct(
        public string $name,
        public string $email,
        protected string $password
    ) {}

    public function showInfo(): void {
        echo "Имя: " . $this->name . "<br>";
        echo "Email: " . $this->email . "<br>";
    }
}

class Customer extends User {

    public function __construct(
        string $name,
        string $email,
        string $password,
        public string $address
    ) {
        parent::__construct($name, $email, $password);
    }

    public function buyBook(Store $store, string $title): void {

        $book = $store->findBook($title);

        if ($book === null) {
            echo "Книга не найдена!";
            return;
        }

        if ($book->takeCopy()) {
            echo "Покупатель {$this->name} купил книгу {$book->title}.<br>";
        } else {
            echo "Книги нет в наличии.";
        }
    }
}


class Admin extends User {

    // Добавление книги
    public function addBook(Store $store, Book $book): void {

        if ($store->addBook($book)) {
            echo "Администратор {$this->name} добавил книгу {$book->title}.<br>";
        } else {
            echo "Такая книга уже существует.<br>";
        }
    }

    // Удаление книги
    public function removeBook(Store $store, string $title): void {

        if ($store->removeBook($title)) {
            echo "Администратор {$this->name} удалил книгу {$title}.<br>";
        } else {
            echo "Книга не найдена.<br>";
        }
    }
}

