<?php
/**
 * Admin Dashboard View
 */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ панель - GIGA Shop</title>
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
        .admin-sidebar h2 {
            margin-bottom: 1.5rem;
            color: var(--primary-color);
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
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        .stat-label {
            color: #666;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <aside class="admin-sidebar">
            <h2>ГИГА АДМИН</h2>
            <a href="/admin/dashboard">Панель управления</a>
            <a href="/admin/products">Товары</a>
            <a href="/admin/categories">Категории</a>
            <a href="/admin/ads">Реклама</a>
            <a href="/admin/users">Пользователи</a>
            <a href="/admin/logout" style="margin-top: 1rem; background: var(--danger-color);">Выход</a>
        </aside>

        <main class="admin-content">
            <h1>Панель управления</h1>
            <p>Добро пожаловать в админ-панель GIGA Shop!</p>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $totalProducts; ?></div>
                    <div class="stat-label">Товаров</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $totalCategories; ?></div>
                    <div class="stat-label">Категорий</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $totalUsers; ?></div>
                    <div class="stat-label">Пользователей</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $totalAds; ?></div>
                    <div class="stat-label">Объявлений</div>
                </div>
            </div>

            <div style="background: white; padding: 2rem; border-radius: var(--border-radius);">
                <h2>Быстрые действия</h2>
                <ul>
                    <li><a href="/admin/products/create" class="btn btn-primary">Добавить товар</a></li>
                    <li style="margin-top: 0.5rem;"><a href="/admin/categories" class="btn btn-secondary">Управление категориями</a></li>
                </ul>
            </div>
        </main>
    </div>
</body>
</html>
