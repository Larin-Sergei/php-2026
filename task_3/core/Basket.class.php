
<?php

class Basket
{
    private static array $items = [];
    private const COOKIE_NAME = 'basket';

    public static function init(): void
    {
        if (isset($_COOKIE[self::COOKIE_NAME])) {
            self::read();
        } else {
            self::create();
        }
    }

    public static function create(): void
    {
        self::$items = [];
        self::save();
    }

    public static function read(): void
    {
        self::$items = [];

        $data = $_COOKIE[self::COOKIE_NAME] ?? null;

        if (!is_string($data)) {
            return;
        }

        $decoded = json_decode($data, true);

        if (!is_array($decoded)) {
            return;
        }

        foreach ($decoded as $id => $quantity) {
            $id = filter_var($id, FILTER_VALIDATE_INT);
            $quantity = filter_var($quantity, FILTER_VALIDATE_INT);

            if ($id !== false && $id > 0 && $quantity !== false && $quantity > 0) {
                self::$items[$id] = $quantity;
            }
        }
    }

    public static function add(int $id, int $quantity = 1): void
    {
        if ($id <= 0 || $quantity <= 0) {
            throw new InvalidArgumentException('Некорректный товар или количество.');
        }

        self::$items[$id] = (self::$items[$id] ?? 0) + $quantity;

        self::save();
    }

    public static function remove(int $id): void
    {
        unset(self::$items[$id]);

        self::save();
    }

    public static function save(): void
    {
        $value = json_encode(self::$items);

        if ($value === false) {
            throw new RuntimeException('Не удалось сохранить корзину.');
        }

        setcookie(self::COOKIE_NAME, $value, [
            'expires' => time() + 60 * 60 * 24 * 30,
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        $_COOKIE[self::COOKIE_NAME] = $value;
    }

    public static function getItems(): array
    {
        return self::$items;
    }
}
