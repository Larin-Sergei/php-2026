<?php

class Eshop
{
    private static ?PDO $db = null;

    public static function init(array $config): void
    {
        $host = $config['HOST'];
        $user = $config['USER'];
        $pass = $config['PASS'];
        $name = $config['NAME'];

        $dsn = "mysql:host=$host;dbname=$name;charset=utf8mb4";

        self::$db = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
    }

    public static function addItemToCatalog(Book $book): bool
    {
        if (self::$db === null) {
            throw new RuntimeException('Нет соединения с базой данных.');
        }

        $stmt = self::$db->prepare(
            'CALL spAddItemToCatalog(?, ?, ?, ?)'
        );

        $stmt->execute([
            $book->title,
            $book->author,
            $book->price,
            $book->pubyear
        ]);

        $stmt->closeCursor();

        return true;
    }

    public static function getItemsFromCatalog(): IteratorIterator
    {
        if (self::$db === null) {
            throw new RuntimeException('Нет соединения с базой данных.');
        }

        $stmt = self::$db->query(
            'SELECT id, title, author, price, pubyear FROM catalog ORDER BY id DESC'
        );

        $books = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $books[] = new Book(
                $row['title'],
                $row['author'],
                (float) $row['price'],
                (int) $row['pubyear'],
                (int) $row['id']
            );
        }

        return new IteratorIterator(
            new ArrayIterator($books)
        );
    }

    public static function saveOrder(Order $order): bool
    {
        if (self::$db === null) {
            throw new RuntimeException('Нет соединения с базой данных.');
        }

        if (empty($order->items)) {
            throw new RuntimeException('Нельзя оформить пустую корзину.');
        }

        $db = self::$db;
        $db->beginTransaction();

        try {
            $stmt = $db->prepare(
                'CALL spSaveOrder(?, ?, ?, ?, @new_order_id)'
            );

            $stmt->execute([
                $order->customer,
                $order->email,
                $order->phone,
                $order->address
            ]);

            $stmt->closeCursor();

            $stmt = $db->query('SELECT @new_order_id');
            $orderId = (int) $stmt->fetchColumn();
            $stmt->closeCursor();

            if ($orderId <= 0) {
                throw new RuntimeException('Не удалось получить номер заказа.');
            }

            $stmt = $db->prepare(
                'SELECT id, title, author, price, pubyear
                 FROM catalog
                 WHERE id = ?'
            );

            foreach ($order->items as $id => $quantity) {
                $id = (int) $id;
                $quantity = (int) $quantity;

                if ($id <= 0 || $quantity <= 0) {
                    throw new RuntimeException('Некорректный товар в корзине.');
                }

                $stmt->execute([$id]);
                $book = $stmt->fetch();
                $stmt->closeCursor();

                if (!$book) {
                    throw new RuntimeException(
                        'Товар с идентификатором ' . $id . ' не найден.'
                    );
                }

                $saveItem = $db->prepare(
                    'CALL spSaveOrderedItems(?, ?, ?, ?)'
                );

                $saveItem->execute([
                    $orderId,
                    $id,
                    $quantity,
                    $book['price']
                ]);

                $saveItem->closeCursor();
            }

            $db->commit();

            Basket::create();

            return true;
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            throw $e;
        }
    }

    public static function getOrders(): IteratorIterator
    {
        if (self::$db === null) {
            throw new RuntimeException('Нет соединения с базой данных.');
        }

        $sql = '
            SELECT
                o.id AS order_id,
                o.customer,
                o.email,
                o.phone,
                o.address,
                o.created,
                oi.catalog_id,
                oi.quantity,
                oi.price AS ordered_price,
                c.title,
                c.author,
                c.pubyear
            FROM shop_orders o
            LEFT JOIN ordered_items oi ON oi.order_id = o.id
            LEFT JOIN catalog c ON c.id = oi.catalog_id
            ORDER BY o.id DESC, oi.id
        ';

        $rows = self::$db->query($sql)->fetchAll();
        $orders = [];

        foreach ($rows as $row) {
            $id = (int) $row['order_id'];

            if (!isset($orders[$id])) {
                $orders[$id] = new Order(
                    $row['customer'],
                    $row['email'],
                    $row['phone'],
                    $row['address'],
                    [],
                    $id,
                    $row['created']
                );
            }

            if ($row['catalog_id'] !== null) {
                $book = new Book(
                    $row['title'],
                    $row['author'],
                    (float) $row['ordered_price'],
                    (int) $row['pubyear'],
                    (int) $row['catalog_id']
                );

                $orders[$id]->items[] = [
                    'book' => $book,
                    'quantity' => (int) $row['quantity'],
                    'price' => (float) $row['ordered_price']
                ];
            }
        }

        return new IteratorIterator(
            new ArrayIterator(array_values($orders))
        );
    }

    public static function createHash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function userCheck(User $user): bool
    {
        if (self::$db === null) {
            throw new RuntimeException('Нет соединения с базой данных.');
        }

        $stmt = self::$db->prepare(
            'SELECT id FROM shop_users WHERE login = ? LIMIT 1'
        );

        $stmt->execute([$user->login]);
        $exists = $stmt->fetchColumn() !== false;
        $stmt->closeCursor();

        return $exists;
    }

    public static function userAdd(User $user): bool
    {
        if (self::$db === null) {
            throw new RuntimeException('Нет соединения с базой данных.');
        }

        if (trim($user->login) === '' || $user->password === '') {
            throw new InvalidArgumentException('Логин и пароль обязательны.');
        }

        if (self::userCheck($user)) {
            return false;
        }

        $hash = self::createHash($user->password);

        $stmt = self::$db->prepare(
            'INSERT INTO shop_users (login, password_hash) VALUES (?, ?)'
        );

        $stmt->execute([$user->login, $hash]);

        return true;
    }

    public static function userGet(User $user): User
    {
        if (self::$db === null) {
            throw new RuntimeException('Нет соединения с базой данных.');
        }

        $stmt = self::$db->prepare(
            'SELECT id, login, password_hash
             FROM shop_users
             WHERE login = ?
             LIMIT 1'
        );

        $stmt->execute([$user->login]);
        $row = $stmt->fetch();
        $stmt->closeCursor();

        if (!$row || !password_verify($user->password, $row['password_hash'])) {
            throw new RuntimeException('Неверный логин или пароль.');
        }

        return new User(
            $row['login'],
            $row['password_hash'],
            (int) $row['id']
        );
    }

    public static function isAdmin(): bool
    {
        return isset($_SESSION['admin'])
            && is_array($_SESSION['admin'])
            && isset($_SESSION['admin']['id'], $_SESSION['admin']['login']);
    }

    public static function logIn(User $user): bool
    {
        $authenticatedUser = self::userGet($user);

        session_regenerate_id(true);

        $_SESSION['admin'] = [
            'id' => $authenticatedUser->id,
            'login' => $authenticatedUser->login,
        ];

        return true;
    }

    public static function logOut(): void
    {
        unset($_SESSION['admin']);
        session_regenerate_id(true);
    }

}

