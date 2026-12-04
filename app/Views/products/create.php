<?php require dirname($_SERVER['DOCUMENT_ROOT']) . '/include/header.php'; ?>
<section class="product-form">
    <h1 class="page__title">Добавить товар</h1>
    <?php foreach ($errors as $error): ?>
        <p class="alert alert--error"><?= e($error) ?></p>
    <?php endforeach; ?>
    <form class="product-form__form" action="index.php?action=product-create" method="post">
        <label class="product-form__field">
            <span class="product-form__label">Наименование товара</span>
            <input class="product-form__input" type="text" name="title" value="<?= e($title) ?>" maxlength="100" required>
        </label>
        <label class="product-form__field">
            <span class="product-form__label">Цена (руб.)</span>
            <input class="product-form__input" type="number" step="0.01" min="0" name="price" value="<?= e($price) ?>" required>
        </label>
        <button class="button button--primary" type="submit">Сохранить товар</button>
    </form>
</section>
<?php require dirname($_SERVER['DOCUMENT_ROOT']) . '/include/footer.php'; ?>