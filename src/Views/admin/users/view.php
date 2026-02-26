<?php
/**
 * Admin User View Details
 */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Пользователь - GIGA Shop</title>
    <link rel="stylesheet" href="/css/style.css">
    <style>
        .user-detail {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .user-info {
            background: white;
            padding: 2rem;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            margin-bottom: 2rem;
        }
        .user-info h1 {
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        .info-row {
            display: grid;
            grid-template-columns: 150px 1fr;
            margin-bottom: 1rem;
        }
        .info-label {
            font-weight: 600;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="user-detail">
        <a href="/admin/users" class="btn btn-secondary" style="margin-bottom: 1rem;">← Назад</a>

        <div class="user-info">
            <h1><?php echo htmlspecialchars($user['name']); ?></h1>

            <div class="info-row">
                <div class="info-label">ID:</div>
                <div><?php echo $user['id']; ?></div>
            </div>

            <div class="info-row">
                <div class="info-label">Email:</div>
                <div><?php echo htmlspecialchars($user['email']); ?></div>
            </div>

            <div class="info-row">
                <div class="info-label">Дата регистрации:</div>
                <div><?php echo date('d.m.Y H:i', strtotime($user['created_at'])); ?></div>
            </div>
        </div>

        <?php if ($cart && isset($cart['items'])): ?>
            <div class="user-info">
                <h2>Корзина (<?php echo $cart['item_count']; ?> товаров)</h2>
                <?php if (count($cart['items']) > 0): ?>
                    <table style="width: 100%;">
                        <thead>
                            <tr>
                                <th>Товар</th>
                                <th>Количество</th>
                                <th>Цена</th>
                                <th>Сумма</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart['items'] as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td><?php echo number_format($item['price'], 2); ?> ₽</td>
                                    <td><?php echo number_format($item['price'] * $item['quantity'], 2); ?> ₽</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <p><strong>Итого: <?php echo number_format($cart['total'], 2); ?> ₽</strong></p>
                <?php else: ?>
                    <p>Корзина пуста</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (count($favorites) > 0): ?>
            <div class="user-info">
                <h2>Избранное (<?php echo count($favorites); ?> товаров)</h2>
                <table style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Товар</th>
                            <th>Цена</th>
                            <th>Категория</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($favorites as $fav): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($fav['name']); ?></td>
                                <td><?php echo number_format($fav['price'], 2); ?> ₽</td>
                                <td><?php echo htmlspecialchars($fav['category_name'] ?? '-'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
