
<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Недопустимый метод запроса.');
}

$login = trim($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';

if ($login === '' || $password === '') {
    exit('Логин и пароль обязательны.');
}

if (strlen($password) < 8) {
    exit('Пароль должен содержать не менее 8 символов.');
}

try {
    $user = new User($login, $password);

    if (!Eshop::userAdd($user)) {
        exit('Пользователь с таким логином уже существует.');
    }

    header('Location: /admin');
    exit;
} catch (Throwable $e) {
    error_log(
        $e->getMessage() . PHP_EOL,
        3,
        ERROR_LOG
    );

    http_response_code(500);
    exit('Не удалось создать пользователя. ' . ERROR_MSG);
}
