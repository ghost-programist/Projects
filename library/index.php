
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


//проверка роли
$role = $_POST["role"] ?? $_GET["role"] ?? "customer";

if (!in_array($role, ["customer", "admin"], true)) {
    $role = "customer";
}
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

    <h2>Library Store</h2>

<form method="GET">
    <label for="role">Выбери режим:</label>

    <select name="role" id="role">
        <option value="customer"
            <?= $role === "customer" ? "selected" : "" ?>>
            Покупатель
        </option>

        <option value="admin"
            <?= $role === "admin" ? "selected" : "" ?>>
            Администратор
        </option>
    </select>

    <button type="submit">Переключить</button>
</form>

<hr>

<!-- форма пользователя -->
<?php if ($role === "customer"): ?>

    <h2>Панель покупателя</h2>

    <p>Пользователь: <?= htmlspecialchars($customer->name) ?></p>

    <form method="POST">

        <input type="hidden" name="role" value="customer">

        <label>Выбери книгу:</label><br>

        <select name="book">
            <?php foreach ($store->getBooks() as $book): ?>
                <option value="<?= htmlspecialchars($book->title) ?>">
                    <?= htmlspecialchars($book->title) ?>
                    (<?= $book->getQuantity() ?> шт.)
                </option>
            <?php endforeach; ?>
        </select>

        <br><br>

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

<?php endif; ?>


<!-- форма администратора -->
<?php if ($role === "admin"): ?>

    <h2>Панель администратора</h2>

    <p>Администратор: <?= htmlspecialchars($admin->name) ?></p>

    <h3>Добавить книгу</h3>

    <form method="POST">

        <input type="hidden" name="role" value="admin">

        <input type="text" name="title" placeholder="Название книги" required>
        <input type="text" name="author" placeholder="Автор" required>
        <input type="number" name="year" placeholder="Год" required>
        <input type="number" name="price" placeholder="Цена" min="0" required>
        <input type="number" name="quantity" placeholder="Количество" min="1" required>

        <button type="submit" name="action" value="add">
            Добавить книгу
        </button>

    </form>

    <h3>Удалить книгу</h3>

    <form method="POST">

        <input type="hidden" name="role" value="admin">

        <select name="book">
            <?php foreach ($store->getBooks() as $book): ?>
                <option value="<?= htmlspecialchars($book->title) ?>">
                    <?= htmlspecialchars($book->title) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" name="action" value="remove">
            Удалить книгу
        </button>

    </form>

<?php endif; ?>


<?php

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {

    $action = $_POST["action"];

    if ($role === "customer" && isset($_POST["book"])) {

        $title = $_POST["book"];
        $book = $store->findBook($title);

        if ($book === null) {
            echo "Книга не найдена!";
        } else {

            if ($action === "take") {

                $customer->buyBook($store, $title);

            } elseif ($action === "return") {

                if ($store->returnBook($book)) {
                    echo "Книга возвращена!";
                } else {
                    echo "Невозможно вернуть книгу.";
                }

            } elseif ($action === "description") {

                $book->opis();

            }
        }

    } elseif ($role === "admin") {

        if ($action === "add") {

            $newBook = new Book(
                trim($_POST["title"]),
                trim($_POST["author"]),
                (int) $_POST["year"],
                (int) $_POST["price"],
                (int) $_POST["quantity"]
            );

            $admin->addBook($store, $newBook);

        } elseif ($action === "remove" && isset($_POST["book"])) {

            $admin->removeBook($store, $_POST["book"]);

        }
    }

    // Сохраняем обновлённый каталог
    $_SESSION["books"] = $store->getBooks();
}

?>

</body>
</html>