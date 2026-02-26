<?php
/**
 * Product Details View
 */
$title = htmlspecialchars($product['name']) . ' - GIGA Shop';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - GIGA Shop</title>
    <link rel="stylesheet" href="/css/style.css">
    <style>
        .product-detail {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .product-detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        .product-detail-image {
            width: 100%;
            height: 500px;
            background: var(--light-color);
            border-radius: var(--border-radius);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .product-detail-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .product-detail-info h1 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        .product-detail-price {
            font-size: 2rem;
            color: var(--primary-color);
            font-weight: bold;
            margin: 1rem 0;
        }
        .product-detail-description {
            line-height: 1.8;
            margin: 1.5rem 0;
            color: #666;
        }
        .product-actions {
            display: flex;
            gap: 1rem;
            margin: 2rem 0;
        }
        .btn-add-cart, .btn-buy {
            padding: 1rem 2rem;
            font-size: 1.1rem;
            flex: 1;
        }
        .like-button {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: none;
            background: var(--light-color);
            cursor: pointer;
            font-size: 1.5rem;
            transition: var(--transition);
        }
        .like-button.liked {
            background: var(--danger-color);
            color: white;
        }
        @media (max-width: 768px) {
            .product-detail-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header style="background: var(--dark-color); color: white; padding: 1rem; margin-bottom: 0;">
        <div style="max-width: 1000px; margin: 0 auto; padding: 0 1rem;">
            <a href="/" style="color: var(--primary-color); text-decoration: none; font-size: 1.5rem; font-weight: bold;">GIGA</a>
        </div>
    </header>

    <div class="product-detail">
        <div class="breadcrumb">
            <a href="/">Главная</a> / 
            <a href="/?slug=<?php echo htmlspecialchars($product['category_id']); ?>">Категория</a> / 
            <span><?php echo htmlspecialchars($product['name']); ?></span>
        </div>

        <div class="product-detail-grid">
            <div class="product-detail-image">
                <img src="/images/<?php echo htmlspecialchars($product['image'] ?? 'placeholder.jpg'); ?>" alt="">
            </div>
            <div class="product-detail-info">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>

                <div class="product-detail-price">
                    <?php echo number_format($product['price'], 2); ?> ₽
                </div>

                <div class="product-detail-description">
                    <?php echo htmlspecialchars($product['description']); ?>
                </div>

                <div class="product-actions">
                    <button class="btn-add-cart btn btn-primary" data-product-id="<?php echo $product['id']; ?>">
                        Добавить в корзину
                    </button>
                    <?php if ($isLoggedIn): ?>
                        <button class="like-button <?php echo $isFavorite ? 'liked' : ''; ?>" 
                                data-product-id="<?php echo $product['id']; ?>">
                            ❤️
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <footer style="background: var(--dark-color); color: white; padding: 2rem; text-align: center;">
        <p>&copy; 2024 GIGA Shop</p>
    </footer>

    <script src="/js/app.js"></script>
</body>
</html>
