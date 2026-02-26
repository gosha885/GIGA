<?php
/**
 * Search Results View
 */
$title = 'Поиск: ' . htmlspecialchars($query) . ' - GIGA Shop';
$viewContent = 'home/search.php';
?>

<h2>Результаты поиска: "<?php echo htmlspecialchars($query); ?>"</h2>
<p>Найдено товаров: <?php echo count($products); ?></p>

<div class="products-grid">
    <?php if (empty($products)): ?>
        <p>Товары не найдены</p>
        <a href="/" class="btn btn-primary">Вернуться в каталог</a>
    <?php else: ?>
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <img src="/images/<?php echo htmlspecialchars($product['image'] ?? 'placeholder.jpg'); ?>" alt="">
                    <?php if ($isLoggedIn): ?>
                        <button class="product-like <?php echo in_array($product['id'], $userFavorites) ? 'liked' : ''; ?>" 
                                data-product-id="<?php echo $product['id']; ?>">❤️</button>
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p class="product-description">
                        <?php echo htmlspecialchars(substr($product['description'] ?? '', 0, 80)) . '...'; ?>
                    </p>
                    <div class="product-price"><?php echo number_format($product['price'], 2); ?> ₽</div>
                    <div class="product-actions">
                        <button class="btn-add-cart" data-product-id="<?php echo $product['id']; ?>">В корзину</button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
