
<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Недопустимый метод запроса.');
}

$customer = Cleaner::str($_POST['customer'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = Cleaner::str($_POST['phone'] ?? '');
$address = Cleaner::str($_POST['address'] ?? '');

if ($customer === '' || $email === '' || $phone === '' || $address === '') {
    exit('Заполните все поля заказа.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit('Укажите корректный email.');
}

$items = Basket::getItems();

if (empty($items)) {
    exit('Нельзя оформить заказ: корзина пуста.');
}

try {
    $order = new Order(
        $customer,
        $email,
        $phone,
        $address,
        $items
    );

    Eshop::saveOrder($order);

    header('Location: /catalog');
    exit;
} catch (Throwable $e) {
    errors_log(
        $e->getMessage(),
        $e->getFile(),
        $e->getLine()
    );

    http_response_code(500);
    exit('Не удалось сохранить заказ. ' . ERROR_MSG);
}
