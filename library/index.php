
<?php

require_once "classes/Book.php";
require_once "classes/User.php";
require_once "classes/payMethod.php";
require_once "classes/Store.php";

session_start();


//создание пользователей
$admin = new Admin(
    "Alex",
    "admin@mail.com",
    "12345"
);

$customer = new Customer(
    "Ivan",
    "ivan@mail.com",
    "12345",
    "Warsaw"
);

//создание книг


if(!isset(($_SESSION["books"]))){
    $_SESSION["books"] = [
        new Book("Rozdroże kruków", "Andrzej Sapkowski", 2024, 40, 3),
        new Book("Atomowe nawyki", "James Clear", 2019, 29, 4),
        new Book("Teoria. Pozwól im", "Mel Robbins", 2024, 33, 5),
        new Book("Schroniskowe łamigłówki", "Sławek Gortych", 2020, 37, 10),
        new Book("Bezprawie", "Remigiusz Mróz", 1974, 20, 8)
    ];

}
$books = $_SESSION["books"];

$store = new Store($books);



?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Store</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

<!-- форма выбора книги -->
    <form method="POST">

    <label for="selectBook">Выбери книгу</label><br>
    <select name="book" id="selectBook">
    <?php foreach ($books as $book): ?>
        <option value="<?= htmlspecialchars($book->title) ?>">
            <?= htmlspecialchars($book->title) ?>
            (<?= $book->getQuantity() ?> шт.)
        </option>
    <?php endforeach; ?>
</select><br>

 <button type="submit" name="action" value="take">
        Купить книгу
    </button>

    <button type="submit" name="action" value="return">
        Вернуть книгу
    </button>

    <button type="submit" name="action" value="description">
        Описание книги
    </button>


</form>
<?php if ( isset($_POST["book"], $_POST["action"]) && $_SERVER["REQUEST_METHOD"] === "POST"): ?>
        
        <?php
        $title_book = $_POST["book"];
        $action = $_POST["action"];
        $selectedBook = $store->findBook($title_book);;


// Проверяем, найдена ли книга
if ($selectedBook === null) {
    echo "Книга не найдена!";
} else {

    if ($action === "take") {

        if ($selectedBook->takeCopy()) {
            echo "Вы взяли книгу {$selectedBook->title}"  . "<br>";
             echo "Теперь экземпляров: " . $selectedBook->getQuantity();
        } else {
            echo "Нет свободных экземпляров";
        }

    } elseif ($action === "return") {

        if ($selectedBook->returnCopy()) {
            echo "Вы вернули книгу {$selectedBook->title}"  . "<br>";
             echo "Теперь экземпляров: " . $selectedBook->getQuantity();
        } else {
            echo "Невозможно вернуть книгу";
        }

    } elseif ($action === "description") {

        $selectedBook->opis();

    } else {
        echo "Неизвестное действие!";
    }
}
        ?>
        
        <?php endif; ?>
    

</body>
</html>