
<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Недопустимый метод запроса.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    exit('Некорректный идентификатор товара.');
}

Basket::remove($id);

header('Location: /basket');
exit;
