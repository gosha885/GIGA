<?php
/**
 * Home Page View
 */
$title = 'GIGA Shop - Магазин';
$viewContent = 'home/home.php';
?>
<div class="products-section">
    <h2>Все товары</h2>
    <div class="products-grid">
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <img src="/images/<?php echo htmlspecialchars($product['image'] ?? 'placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <?php if ($isLoggedIn): ?>
                        <button class="product-like <?php echo in_array($product['id'], $userFavorites) ? 'liked' : ''; ?>" 
                                data-product-id="<?php echo $product['id']; ?>">
                            ❤️
                        </button>
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <a href="/product?slug=<?php echo htmlspecialchars(str_replace(' ', '-', strtolower($product['name']))); ?>" style="text-decoration: none;">
                        <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                    </a>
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
    </div>
</div>
