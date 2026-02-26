<?php
/**
 * Admin Products List View
 */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление товарами - GIGA Shop</title>
    <link rel="stylesheet" href="/css/style.css">
    <style>
        .admin-container {
            display: grid;
            grid-template-columns: 200px 1fr;
            min-height: 100vh;
        }
        .admin-sidebar {
            background: var(--dark-color);
            color: white;
            padding: 1rem;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .admin-sidebar a {
            display: block;
            padding: 0.75rem;
            color: white;
            text-decoration: none;
            border-radius: var(--border-radius);
            margin-bottom: 0.5rem;
            transition: var(--transition);
        }
        .admin-sidebar a:hover {
            background: var(--primary-color);
        }
        .admin-content {
            padding: 2rem;
            background: #f5f5f5;
        }
        .products-table {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        th {
            background: var(--light-color);
            font-weight: 600;
        }
        tr:hover {
            background: #f9f9f9;
        }
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        .action-buttons a, .action-buttons button {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <aside class="admin-sidebar">
            <h2 style="margin-bottom: 1.5rem; color: var(--primary-color);">ГИГА АДМИН</h2>
            <a href="/admin/dashboard">Панель управления</a>
            <a href="/admin/products" style="background: var(--primary-color);">Товары</a>
            <a href="/admin/categories">Категории</a>
            <a href="/admin/ads">Реклама</a>
            <a href="/admin/users">Пользователи</a>
            <a href="/admin/logout" style="margin-top: 1rem; background: var(--danger-color);">Выход</a>
        </aside>

        <main class="admin-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h1>Управление товарами</h1>
                <a href="/admin/products/create" class="btn btn-primary">+ Добавить товар</a>
            </div>

            <div class="products-table">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Название</th>
                            <th>Цена</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?php echo $product['id']; ?></td>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td><?php echo number_format($product['price'], 2); ?> ₽</td>
                                <td><?php echo htmlspecialchars($product['status']); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="/admin/products/<?php echo $product['id']; ?>/edit" class="btn btn-secondary">Редактировать</a>
                                        <button class="btn btn-danger" onclick="deleteProduct(<?php echo $product['id']; ?>)">Удалить</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 2rem; text-align: center;">
                <small>Всего товаров: <?php echo $total; ?></small>
            </div>
        </main>
    </div>

    <script>
        function deleteProduct(id) {
            if (confirm('Вы уверены, что хотите удалить этот товар?')) {
                fetch('/admin/products/delete', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id })
                }).then(r => r.json()).then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message);
                    }
                });
            }
        }
    </script>
</body>
</html>
