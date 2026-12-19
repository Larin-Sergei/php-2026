<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Недопустимый метод запроса.');
}

$title = Cleaner::str($_POST['title'] ?? '');
$author = Cleaner::str($_POST['author'] ?? '');
$priceInput = trim($_POST['price'] ?? '');
$yearInput = trim($_POST['pubyear'] ?? '');

$price = filter_var($priceInput, FILTER_VALIDATE_FLOAT);
$year = filter_var($yearInput, FILTER_VALIDATE_INT);

if ($title === '' || $author === '') {
    exit('Название и автор обязательны.');
}

if ($priceInput === '' || $price === false || $price < 0) {
    exit('Укажите корректную неотрицательную цену.');
}

if ($yearInput === '' || $year === false || $year < 0) {
    exit('Укажите корректный год издания.');
}

try {
    $book = new Book($title, $author, $price, $year);

    Eshop::addItemToCatalog($book);

    header('Location: /admin/add_item_to_catalog');
    exit;
} catch (Throwable $e) {
    http_response_code(500);

    echo '<h2>Ошибка при добавлении товара</h2>';
    echo '<pre>';
    echo htmlspecialchars(
        $e->getMessage(),
        ENT_QUOTES,
        'UTF-8'
    );
    echo '</pre>';
}