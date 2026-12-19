
<?php

$items = Basket::getItems();
$books = [];

foreach ($items as $id => $quantity) {
    $books[$id] = [
        'quantity' => $quantity,
        'book' => null,
    ];
}

foreach (Eshop::getItemsFromCatalog() as $book) {
    if (isset($books[$book->id])) {
        $books[$book->id]['book'] = $book;
    }
}

$total = 0;
$totalQuantity = 0;
?>

<p>Вернуться в <a href="/catalog">каталог</a></p>

<h1>Ваша корзина</h1>

<table>
    <tr>
        <th>№ п/п</th>
        <th>Название</th>
        <th>Автор</th>
        <th>Год издания</th>
        <th>Цена, руб.</th>
        <th>Количество</th>
        <th>Удалить</th>
    </tr>

    <?php $number = 0; ?>

    <?php foreach ($books as $id => $item): ?>
        <?php
        $book = $item['book'];
        $quantity = $item['quantity'];

        if ($book === null) {
            continue;
        }

        $subtotal = $book->price * $quantity;
        $total += $subtotal;
        $totalQuantity += $quantity;
        ?>

        <tr>
            <td><?= ++$number ?></td>
            <td><?= htmlspecialchars($book->title, ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($book->author, ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= $book->pubyear ?></td>
            <td><?= number_format($book->price, 2, ',', ' ') ?></td>
            <td><?= $quantity ?></td>
            <td>
                <form action="/remove_item_from_basket" method="post">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <input type="submit" value="Удалить">
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<p>Товаров в корзине: <?= $totalQuantity ?></p>
<p>Всего товаров в корзине на сумму: <?= number_format($total, 2, ',', ' ') ?> руб.</p>

<div style="text-align:center">
    <input
        type="button"
        value="Оформить заказ!"
        onclick="location.href='/create_order'"
        <?= $totalQuantity === 0 ? 'disabled' : '' ?>
    >
</div>
