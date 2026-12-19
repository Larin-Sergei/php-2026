
<h1>Оформление заказа</h1>
<p>Вернуться в <a href="/catalog">каталог</a></p>

<form action="/save_order" method="post">
    <div>
        <label for="customer">Заказчик:</label>
        <input type="text" id="customer" name="customer" size="50" required>
    </div>
    <div>
        <label for="email">Email заказчика:</label>
        <input type="email" id="email" name="email" size="50" required>
    </div>
    <div>
        <label for="phone">Телефон для связи:</label>
        <input type="tel" id="phone" name="phone" size="50" required>
    </div>
    <div>
        <label for="address">Адрес доставки:</label>
        <input type="text" id="address" name="address" size="50" required>
    </div>
    <div>
        <input type="submit" value="Заказать">
    </div>
</form>
