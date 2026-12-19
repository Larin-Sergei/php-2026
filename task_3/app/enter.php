<h1>Вход в админку</h1>

<p>Вернуться в <a href="/catalog">каталог</a></p>

<form action="/login" method="post">
    <div>
        <label for="login">Логин:</label>
        <input type="text" id="login" name="login" maxlength="100" required>
    </div>

    <div>
        <label for="password">Пароль:</label>
        <input type="password" id="password" name="password" required>
    </div>

    <div>
        <input type="submit" value="Войти">
    </div>
</form>