<?php
/**
 * Category Products View
 */
$title = htmlspecialchars($category['name']) . ' - GIGA Shop';
$viewContent = 'home/category.php';
?>
<div class="breadcrumb">
    <a href="/">Главная</a> / 
    <span><?php echo htmlspecialchars($category['name']); ?></span>
</div>

<h2><?php echo htmlspecialchars($category['name']); ?></h2>
<?php if (!empty($category['description'])): ?>
    <p><?php echo htmlspecialchars($category['description']); ?></p>
<?php endif; ?>

<div class="products-grid">
    <?php if (empty($products)): ?>
        <p>Товары не найдены в этой категории</p>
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
