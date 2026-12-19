
<?php
$orders = Eshop::getOrders();
?>

<h1>Поступившие заказы</h1>
<p><a href="/admin">Назад в админку</a></p>

<?php foreach ($orders as $order): ?>
    <?php
    $total = 0;
    $totalQuantity = 0;
    ?>

    <hr>

    <h2>Заказ номер: <?= $order->id ?></h2>

    <p>
        <b>Заказчик:</b>
        <?= htmlspecialchars($order->customer, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>
        <b>Email:</b>
        <?= htmlspecialchars($order->email, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>
        <b>Телефон:</b>
        <?= htmlspecialchars($order->phone, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>
        <b>Адрес доставки:</b>
        <?= htmlspecialchars($order->address, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>
        <b>Дата размещения заказа:</b>
        <?= htmlspecialchars($order->created, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <h3>Купленные товары:</h3>

    <table>
        <tr>
            <th>№ п/п</th>
            <th>Название</th>
            <th>Автор</th>
            <th>Год издания</th>
            <th>Цена, руб.</th>
            <th>Количество</th>
        </tr>

        <?php foreach ($order->items as $index => $item): ?>
            <?php
            $book = $item['book'];
            $quantity = $item['quantity'];
            $price = $item['price'];

            $total += $price * $quantity;
            $totalQuantity += $quantity;
            ?>

            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($book->title, ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($book->author, ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= $book->pubyear ?></td>
                <td><?= number_format($price, 2, ',', ' ') ?></td>
                <td><?= $quantity ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p>Количество товаров в заказе: <?= $totalQuantity ?></p>
    <p>Всего товаров в заказе на сумму: <?= number_format($total, 2, ',', ' ') ?> руб.</p>
<?php endforeach; ?>
