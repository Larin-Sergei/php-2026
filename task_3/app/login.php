
<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Недопустимый метод запроса.');
}

$login = trim($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';

if ($login === '' || $password === '') {
    exit('Введите логин и пароль.');
}

try {
    Eshop::logIn(new User($login, $password));

    header('Location: /admin');
    exit;
} catch (Throwable $e) {
    http_response_code(401);
    echo '<h2>Не удалось войти</h2>';
    echo '<p>Проверьте логин и пароль.</p>';
    echo '<p><a href="/enter">Вернуться ко входу</a></p>';
}
