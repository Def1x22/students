<?php require dirname($_SERVER['DOCUMENT_ROOT']) . '/include/header.php'; ?>
<?php if ($product): ?>
    <article class="product-card">
        <h1 class="page__title">Карточка товара</h1>
        <dl class="product-card__details">
            <div class="product-card__row">
                <dt class="product-card__label">ID</dt>
                <dd class="product-card__value"><?= (int)$product['id'] ?></dd>
            </div>
            <div class="product-card__row">
                <dt class="product-card__label">Наименование</dt>
                <dd class="product-card__value"><?= e($product['title']) ?></dd>
            </div>
            <div class="product-card__row">
                <dt class="product-card__label">Стоимость</dt>
                <dd class="product-card__value"><?= e(number_format((float)$product['price'], 2, '.', ' ')) ?> руб.</dd>
            </div>
        </dl>
    </article>
<?php else: ?>
    <div class="alert alert--warning">
        <h1 class="page__title">Товар не найден</h1>
        <p>Проверьте ссылку или вернитесь в каталог.</p>
    </div>
<?php endif; ?>
<p><a class="button button--secondary" href="index.php?action=products">Назад в каталог</a></p>
<?php require dirname($_SERVER['DOCUMENT_ROOT']) . '/include/footer.php'; ?>