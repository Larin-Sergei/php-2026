<?php
$items = Eshop::getItemsFromCatalog();
?>

<h1>Каталог товаров</h1>

<p class="admin"><a href="/admin">Админка</a></p>

<p>Товаров в <a href="/basket">корзине</a>: </p>

<table>
    <tr>
        <th>Название</th>
        <th>Автор</th>
        <th>Год издания</th>
        <th>Цена, руб.</th>
        <th>В корзину</th>
    </tr>

    <?php foreach ($items as $book): ?>
        <tr>
            <td><?= htmlspecialchars($book->title, ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($book->author, ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= $book->pubyear ?></td>
            <td><?= htmlspecialchars((string) $book->price, ENT_QUOTES, 'UTF-8') ?></td>
            <td>
                <form action="/add_item_to_basket" method="post">
                    <input type="hidden" name="id" value="<?= $book->id ?>">
                    <input type="submit" value="В корзину">
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
