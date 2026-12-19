
<h1>Добавить товар в каталог</h1>
<p><a href="/admin">Назад в админку</a></p>

<form action="/admin/save_item_to_catalog" method="post">
    <div>
        <label for="title">Название:</label>
        <input type="text" id="title" name="title" size="50" required>
    </div>
    <div>
        <label for="author">Автор:</label>
        <input type="text" id="author" name="author" size="50" required>
    </div>
    <div>
        <label for="pubyear">Год издания:</label>
        <input type="number" id="pubyear" name="pubyear"
               min="0" step="1" required>
    </div>
    <div>
        <label for="price">Цена (руб.):</label>
        <input type="number" id="price" name="price"
               min="0" step="0.01" required>
    </div>
    <div>
        <input type="submit" value="Добавить">
    </div>
</form>
