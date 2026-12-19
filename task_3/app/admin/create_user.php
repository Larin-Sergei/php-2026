
<h1>Добавить пользователя</h1>

<p><a href="/admin">Назад в админку</a></p>

<form action="/admin/save_user" method="post">
    <div>
        <label for="login">Логин:</label>
        <input type="text" id="login" name="login" maxlength="100" required>
    </div>

    <div>
        <label for="password">Пароль:</label>
        <input type="password" id="password" name="password" minlength="8" required>
    </div>

    <div>
        <input type="submit" value="Создать пользователя">
    </div>
</form>
