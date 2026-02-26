<?php
/**
 * Account Dashboard View
 */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет - GIGA Shop</title>
    <link rel="stylesheet" href="/css/style.css">
    <style>
        .account-container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .tabs {
            display: flex;
            gap: 1rem;
            border-bottom: 2px solid var(--border-color);
            margin-bottom: 2rem;
        }
        .tab-button {
            padding: 1rem;
            border: none;
            background: none;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            color: #666;
            border-bottom: 3px solid transparent;
            transition: var(--transition);
        }
        .tab-button.active {
            color: var(--primary-color);
            border-bottom-color: var(--primary-color);
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
        .cart-item, .favorite-item {
            display: grid;
            grid-template-columns: 100px 1fr auto auto;
            gap: 1rem;
            padding: 1rem;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            margin-bottom: 1rem;
            align-items: center;
        }
        .item-image {
            width: 100px;
            height: 100px;
            background: var(--light-color);
            border-radius: var(--border-radius);
            overflow: hidden;
        }
        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .item-info h4 {
            margin-bottom: 0.5rem;
        }
        .item-price {
            font-weight: 600;
            color: var(--primary-color);
        }
        .profile-form {
            max-width: 500px;
        }
    </style>
</head>
<body>
    <div class="account-container">
        <h1>Личный кабинет</h1>

        <div class="tabs">
            <button class="tab-button active" data-tab="profile">Профиль</button>
            <button class="tab-button" data-tab="cart">Корзина (<?php echo isset($cart) ? $cart['item_count'] : 0; ?>)</button>
            <button class="tab-button" data-tab="favorites">Избранное (<?php echo count($favorites); ?>)</button>
        </div>

        <!-- PROFILE TAB -->
        <div class="tab-content active" id="tab-profile">
            <div class="profile-form">
                <h3>Обновить профиль</h3>
                <form id="profile-form">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                    
                    <div class="form-group">
                        <label>Имя</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Сохранить</button>
                </form>

                <h3 style="margin-top: 2rem;">Изменить пароль</h3>
                <form id="password-form">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                    
                    <div class="form-group">
                        <label>Текущий пароль</label>
                        <input type="password" name="current_password" required>
                    </div>

                    <div class="form-group">
                        <label>Новый пароль</label>
                        <input type="password" name="new_password" required>
                    </div>

                    <div class="form-group">
                        <label>Подтверждение пароля</label>
                        <input type="password" name="confirm_password" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Изменить пароль</button>
                </form>
            </div>
        </div>

        <!-- CART TAB -->
        <div class="tab-content" id="tab-cart">
            <h3>Моя корзина</h3>
            <?php if (isset($cart) && isset($cart['items']) && count($cart['items']) > 0): ?>
                <div id="cart-items">
                    <?php foreach ($cart['items'] as $item): ?>
                        <div class="cart-item">
                            <div class="item-image">
                                <img src="/images/<?php echo htmlspecialchars($item['image']); ?>" alt="">
                            </div>
                            <div class="item-info">
                                <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                <div class="item-price"><?php echo number_format($item['price'], 2); ?> ₽</div>
                            </div>
                            <div>
                                <input type="number" value="<?php echo $item['quantity']; ?>" min="1" 
                                       class="quantity-input" data-cart-item-id="<?php echo $item['id']; ?>">
                            </div>
                            <button class="btn btn-danger" data-remove-cart="<?php echo $item['id']; ?>">Удалить</button>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div style="margin-top: 2rem; font-size: 1.2rem; font-weight: bold;">
                    Итого: <span id="cart-total"><?php echo number_format($cart['total'], 2); ?></span> ₽
                </div>
                <button class="btn btn-primary" style="margin-top: 1rem;" id="checkout-btn">Оформить заказ</button>
            <?php else: ?>
                <p>Ваша корзина пуста</p>
                <a href="/" class="btn btn-primary">Продолжить покупки</a>
            <?php endif; ?>
        </div>

        <!-- FAVORITES TAB -->
        <div class="tab-content" id="tab-favorites">
            <h3>Мои сохранённые товары</h3>
            <?php if (count($favorites) > 0): ?>
                <div class="products-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem;">
                    <?php foreach ($favorites as $favorite): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <img src="/images/<?php echo htmlspecialchars($favorite['image']); ?>" alt="">
                            </div>
                            <div class="product-info">
                                <h4><?php echo htmlspecialchars($favorite['name']); ?></h4>
                                <div class="product-price"><?php echo number_format($favorite['price'], 2); ?> ₽</div>
                                <button class="btn btn-danger btn-remove-favorite" data-product-id="<?php echo $favorite['product_id']; ?>">
                                    Удалить
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>У вас нет сохранённых товаров</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Tabs
        document.querySelectorAll('.tab-button').forEach(button => {
            button.addEventListener('click', () => {
                document.querySelectorAll('.tab-button').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
                button.classList.add('active');
                document.getElementById(`tab-${button.dataset.tab}`).classList.add('active');
            });
        });

        // Update profile
        document.getElementById('profile-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            try {
                const response = await fetch('/account/update-profile', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                alert(data.message);
                if (data.success) location.reload();
            } catch (error) {
                alert('Ошибка: ' + error.message);
            }
        });

        // Change password
        document.getElementById('password-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            try {
                const response = await fetch('/account/change-password', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                alert(data.message);
                if (data.success) location.reload();
            } catch (error) {
                alert('Ошибка: ' + error.message);
            }
        });

        // Remove from favorites
        document.querySelectorAll('.btn-remove-favorite').forEach(btn => {
            btn.addEventListener('click', async () => {
                if (confirm('Удалить из избранного?')) {
                    try {
                        const response = await fetch('/api/favorite/remove', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({
                                product_id: btn.dataset.productId
                            })
                        });
                        const data = await response.json();
                        if (data.success) location.reload();
                    } catch (error) {
                        alert('Ошибка: ' + error.message);
                    }
                }
            });
        });
    </script>
</body>
</html>
